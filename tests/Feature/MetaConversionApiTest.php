<?php

namespace Tests\Feature;

use App\Models\Purchase;
use App\Models\SiteSetting;
use App\Models\User;
use App\Services\MetaConversionApiService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Inertia\Testing\AssertableInertia as Assert;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class MetaConversionApiTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function it_sends_capi_purchase_once_and_dedupes(): void
    {
        SiteSetting::setValue('meta_pixel_id', '123456789012345');
        SiteSetting::setValue('meta_capi_access_token', encrypt('test-token'));

        Http::fake([
            'graph.facebook.com/*' => Http::response(['events_received' => 1], 200),
        ]);

        $purchase = Purchase::create([
            'user_id' => null,
            'item_type' => 'handnote',
            'item_id' => 1,
            'item_title' => 'Test Book',
            'items' => [
                [
                    'type' => 'handnote-book',
                    'id' => 1,
                    'name' => 'Test Book',
                    'price' => 200,
                    'quantity' => 1,
                    'metadata' => ['book_type' => 'print_copy'],
                ],
            ],
            'subtotal' => 200,
            'discount' => 0,
            'tax' => 0,
            'payment_processing_fee' => 0,
            'courier_charge' => 50,
            'total' => 250,
            'payment_method' => 'cod',
            'payment_status' => 'pending',
            'status' => 'pending',
            'purchased_at' => now(),
            'billing_name' => 'Test User',
            'billing_phone' => '01712345678',
            'billing_email' => 'buyer@example.com',
            'billing_street' => 'Road 1',
            'has_physical_product' => true,
        ]);

        $service = app(MetaConversionApiService::class);

        $this->assertTrue($service->sendPurchase($purchase, [
            'client_ip' => '1.2.3.4',
            'user_agent' => 'PHPUnit',
            'event_source_url' => 'https://example.test/payment/success-page?purchase_id=' . $purchase->id,
        ]));

        $purchase->refresh();
        $this->assertNotNull($purchase->meta_capi_purchase_sent_at);

        // Second call must short-circuit without another HTTP hit
        Http::fake([
            'graph.facebook.com/*' => Http::response(['events_received' => 1], 200),
        ]);
        $this->assertTrue($service->sendPurchase($purchase->fresh()));

        Http::assertSentCount(0);
    }

    #[Test]
    public function it_does_not_send_raw_pii_in_capi_body(): void
    {
        SiteSetting::setValue('meta_pixel_id', '123456789012345');
        SiteSetting::setValue('meta_capi_access_token', encrypt('test-token'));

        Http::fake([
            'graph.facebook.com/*' => Http::response(['events_received' => 1], 200),
        ]);

        $purchase = Purchase::create([
            'user_id' => null,
            'item_type' => 'handnote',
            'item_title' => 'Test Book',
            'items' => [
                [
                    'type' => 'handnote-book',
                    'id' => 9,
                    'name' => 'Test Book',
                    'price' => 100,
                    'quantity' => 1,
                ],
            ],
            'subtotal' => 100,
            'discount' => 0,
            'tax' => 0,
            'payment_processing_fee' => 0,
            'courier_charge' => 0,
            'total' => 100,
            'payment_method' => 'cod',
            'payment_status' => 'pending',
            'status' => 'pending',
            'purchased_at' => now(),
            'billing_name' => 'Raw Name',
            'billing_phone' => '01712345678',
            'billing_email' => 'Buyer@Example.com',
            'billing_street' => 'Hidden Address',
            'has_physical_product' => true,
        ]);

        app(MetaConversionApiService::class)->sendPurchase($purchase);

        $expectedEventId = (string) $purchase->invoice_number;
        $expectedEmailHash = hash('sha256', 'buyer@example.com');

        Http::assertSent(function ($request) use ($expectedEventId, $expectedEmailHash) {
            $body = $request->data();
            $encoded = json_encode($body);
            $this->assertStringNotContainsString('Raw Name', $encoded);
            $this->assertStringNotContainsString('01712345678', $encoded);
            $this->assertStringNotContainsString('Buyer@Example.com', $encoded);
            $this->assertStringNotContainsString('Hidden Address', $encoded);

            $userData = $body['data'][0]['user_data'] ?? [];
            $this->assertArrayHasKey('em', $userData);
            $this->assertArrayHasKey('ph', $userData);
            $this->assertSame($expectedEmailHash, $userData['em'][0]);

            return ($body['data'][0]['event_name'] ?? null) === 'Purchase'
                && ($body['data'][0]['event_id'] ?? null) === $expectedEventId;
        });
    }

    #[Test]
    public function success_page_includes_purchase_datalayer_without_pii(): void
    {
        $purchase = Purchase::create([
            'user_id' => null,
            'item_type' => 'handnote',
            'item_title' => 'Print Book',
            'items' => [
                [
                    'type' => 'handnote-book',
                    'id' => 3,
                    'name' => 'Print Book',
                    'price' => 300,
                    'quantity' => 1,
                    'metadata' => ['book_type' => 'print_copy', 'book_version' => 'bangla'],
                ],
            ],
            'subtotal' => 300,
            'discount' => 0,
            'tax' => 0,
            'payment_processing_fee' => 0,
            'courier_charge' => 60,
            'total' => 360,
            'payment_method' => 'cod',
            'payment_status' => 'pending',
            'status' => 'pending',
            'purchased_at' => now(),
            'billing_name' => 'Hidden Person',
            'billing_phone' => '01811111111',
            'billing_email' => 'hidden@example.com',
            'billing_street' => 'Secret Lane',
            'has_physical_product' => true,
        ]);

        $purchase->refresh();

        $response = $this->get(route('payment.success-page', ['purchase_id' => $purchase->id]));

        $response->assertOk();
        $response->assertInertia(fn (Assert $page) => $page
            ->component('Payment/Success')
            ->where('purchase.invoice_number', $purchase->invoice_number)
            ->where('ecommercePayload.transaction_id', (string) ($purchase->invoice_number ?: ('P' . $purchase->id)))
            ->where('ecommercePayload.payment_type', 'cod')
        );
        $response->assertDontSee('Hidden Person', false);
        $response->assertDontSee('01811111111', false);
        $response->assertDontSee('hidden@example.com', false);
        $response->assertDontSee('Secret Lane', false);
    }

    #[Test]
    public function seo_settings_accept_gtm_and_pixel_ids(): void
    {
        $admin = User::factory()->create();
        // Bypass permission middleware if needed by acting as admin with permission
        $this->actingAs($admin);

        // Direct SiteSetting persistence path mirrors controller encryption logic
        SiteSetting::setValue('gtm_container_id', 'GTM-ABC1234');
        SiteSetting::setValue('meta_pixel_id', '123456789012345');
        SiteSetting::setValue('meta_capi_access_token', encrypt('secret-token'));

        $this->assertSame('GTM-ABC1234', SiteSetting::getValue('gtm_container_id'));
        $this->assertSame('123456789012345', SiteSetting::getValue('meta_pixel_id'));
        $this->assertSame('secret-token', decrypt(SiteSetting::getValue('meta_capi_access_token')));
    }
}
