<?php

namespace Tests\Unit;

use App\Models\Purchase;
use App\Services\EcommercePurchasePayload;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Log;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class EcommercePurchasePayloadTest extends TestCase
{
    use RefreshDatabase;

    private EcommercePurchasePayload $builder;

    protected function setUp(): void
    {
        parent::setUp();
        $this->builder = new EcommercePurchasePayload();
    }

    #[Test]
    public function it_builds_pii_free_purchase_payload_for_cod(): void
    {
        $purchase = new Purchase([
            'id' => 42,
            'invoice_number' => '1042',
            'item_type' => 'handnote',
            'items' => [
                [
                    'item_type' => 'handnote-book',
                    'item_id' => 7,
                    'item_title' => 'English Print Book',
                    'type' => 'handnote-book',
                    'id' => 7,
                    'name' => 'English Print Book',
                    'price' => 500,
                    'quantity' => 2,
                    'metadata' => [
                        'book_type' => 'print_copy',
                        'book_version' => 'english',
                    ],
                ],
            ],
            'subtotal' => 1000,
            'discount' => 0,
            'tax' => 0,
            'payment_processing_fee' => 0,
            'courier_charge' => 80,
            'total' => 1080,
            'payment_method' => 'cod',
            'payment_status' => 'pending',
            'billing_name' => 'Secret Name',
            'billing_phone' => '01700000000',
            'billing_email' => 'secret@example.com',
            'billing_street' => 'Secret Street',
        ]);
        $purchase->id = 42;

        $payload = $this->builder->build($purchase);

        $this->assertNotNull($payload);
        $this->assertSame('1042', $payload['transaction_id']);
        $this->assertSame(1080.0, $payload['value']);
        $this->assertSame('BDT', $payload['currency']);
        $this->assertSame(80.0, $payload['shipping']);
        $this->assertSame('cod', $payload['payment_type']);
        $this->assertCount(1, $payload['items']);
        $this->assertSame('7', $payload['items'][0]['item_id']);
        $this->assertSame(2, $payload['items'][0]['quantity']);
        $this->assertSame(500.0, $payload['items'][0]['price']);

        $json = json_encode($payload);
        foreach (['billing_name', 'billing_phone', 'billing_email', 'billing_street', 'email', 'phone', 'address', 'customer'] as $key) {
            $this->assertStringNotContainsString('"' . $key . '"', $json);
        }
        $this->assertStringNotContainsString('Secret Name', $json);
        $this->assertStringNotContainsString('01700000000', $json);
        $this->assertStringNotContainsString('secret@example.com', $json);
        $this->assertStringNotContainsString('Secret Street', $json);
    }

    #[Test]
    public function it_does_not_track_pending_ssl_purchase(): void
    {
        $purchase = new Purchase([
            'invoice_number' => '2001',
            'items' => [
                [
                    'id' => 1,
                    'name' => 'Video',
                    'type' => 'video-lecture-version',
                    'price' => 100,
                    'quantity' => 1,
                ],
            ],
            'total' => 100,
            'payment_method' => 'sslcommerz',
            'payment_status' => 'pending',
            'courier_charge' => 0,
            'tax' => 0,
            'discount' => 0,
        ]);

        $this->assertFalse($this->builder->shouldTrackPurchase($purchase));
        $this->assertNull($this->builder->build($purchase));
    }

    #[Test]
    public function it_tracks_completed_ssl_purchase(): void
    {
        $purchase = new Purchase([
            'invoice_number' => '2002',
            'items' => [
                [
                    'id' => 1,
                    'name' => 'Video',
                    'type' => 'video-lecture-version',
                    'price' => 100,
                    'quantity' => 1,
                ],
            ],
            'total' => 100,
            'payment_method' => 'sslcommerz',
            'payment_status' => 'completed',
            'courier_charge' => 0,
            'tax' => 0,
            'discount' => 0,
            'payment_processing_fee' => 5,
        ]);

        $payload = $this->builder->build($purchase);
        $this->assertNotNull($payload);
        $this->assertSame('2002', $payload['transaction_id']);
        $this->assertSame('sslcommerz', $payload['payment_type']);
    }

    #[Test]
    public function it_keeps_items_that_are_missing_a_title_or_id_using_fallbacks(): void
    {
        $purchase = new Purchase([
            'invoice_number' => '3001',
            'item_title' => 'Combined Order',
            'items' => [
                ['id' => 5, 'price' => 200, 'quantity' => 1],
                ['name' => 'No Id Item', 'price' => 100, 'quantity' => 2],
            ],
            'total' => 400,
            'payment_method' => 'cod',
            'payment_status' => 'pending',
            'courier_charge' => 0,
            'tax' => 0,
            'discount' => 0,
        ]);

        $payload = $this->builder->build($purchase);

        $this->assertNotNull($payload);
        $this->assertCount(2, $payload['items']);
        $this->assertSame('5', $payload['items'][0]['item_id']);
        $this->assertSame('Combined Order', $payload['items'][0]['item_name']);
        $this->assertSame('3001-2', $payload['items'][1]['item_id']);
        $this->assertSame('No Id Item', $payload['items'][1]['item_name']);
    }

    #[Test]
    public function it_uses_an_aggregate_item_when_no_items_exist(): void
    {
        Log::spy();

        $purchase = new Purchase([
            'invoice_number' => '3002',
            'item_type' => 'course',
            'item_title' => 'Banking Course',
            'items' => [],
            'subtotal' => 900,
            'total' => 950,
            'payment_method' => 'cod',
            'payment_status' => 'pending',
            'courier_charge' => 50,
            'tax' => 0,
            'discount' => 0,
        ]);

        $payload = $this->builder->build($purchase);

        $this->assertNotNull($payload);
        $this->assertSame(950.0, $payload['value']);
        $this->assertCount(1, $payload['items']);
        $this->assertSame('3002-1', $payload['items'][0]['item_id']);
        $this->assertSame('Banking Course', $payload['items'][0]['item_name']);
        $this->assertSame('course', $payload['items'][0]['item_category']);
        $this->assertSame(900.0, $payload['items'][0]['price']);

        Log::shouldHaveReceived('warning')->once();
    }

    #[Test]
    public function it_logs_why_a_purchase_payload_was_not_built(): void
    {
        Log::spy();

        $purchase = new Purchase([
            'invoice_number' => '3003',
            'items' => [['id' => 1, 'name' => 'Video', 'price' => 100, 'quantity' => 1]],
            'total' => 100,
            'payment_method' => 'sslcommerz',
            'payment_status' => 'pending',
        ]);

        $this->assertNull($this->builder->build($purchase));

        Log::shouldHaveReceived('warning')
            ->once()
            ->withArgs(fn (string $message, array $context = []) => str_contains($message, 'purchase_not_eligible')
                && ($context['invoice_number'] ?? null) === '3003');
    }
}
