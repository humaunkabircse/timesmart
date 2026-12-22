<?php

namespace Tests\Unit;

use App\Models\Purchase;
use App\Models\SiteSetting;
use App\Models\User;
use App\Services\SSLCommerzService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class SSLCommerzServiceTest extends TestCase
{
    use RefreshDatabase;

    private SSLCommerzService $service;
    private User $user;
    private Purchase $purchase;

    protected function setUp(): void
    {
        parent::setUp();
        
        $this->service = new SSLCommerzService();
        
        // Create a test user
        $this->user = User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
            'phone' => '01700000000',
        ]);
        
        // Create a test purchase
        $this->purchase = new Purchase([
            'user_id' => $this->user->id,
            'invoice_number' => 'INV-TEST123',
            'item_type' => 'course',
            'item_id' => 1,
            'item_title' => 'Test Course',
            'items' => [['id' => 1, 'name' => 'Test Course']],
            'subtotal' => 1000.00,
            'discount' => 0.00,
            'tax' => 0.00,
            'total' => 1000.00,
            'payment_status' => 'pending',
            'status' => 'pending',
            'purchased_at' => now(),
        ]);
        $this->purchase->save();
    }

    protected function tearDown(): void
    {
        // Clean up site settings
        SiteSetting::whereIn('key', [
            'sslcommerz_is_enabled',
            'sslcommerz_store_id',
            'sslcommerz_store_password',
            'sslcommerz_sandbox_mode',
            'sslcommerz_currency',
        ])->delete();
        
        parent::tearDown();
    }

    #[Test]
    public function it_returns_error_when_payment_gateway_is_disabled(): void
    {
        SiteSetting::setValue('sslcommerz_is_enabled', '0');
        SiteSetting::setValue('sslcommerz_store_id', 'test_store');
        SiteSetting::setValue('sslcommerz_store_password', 'test_password');

        $result = $this->service->initializePayment($this->purchase, $this->user);

        $this->assertFalse($result['success']);
        $this->assertEquals('Payment gateway is currently disabled. Please contact administrator.', $result['message']);
    }

    #[Test]
    public function it_returns_error_when_store_id_is_missing(): void
    {
        SiteSetting::setValue('sslcommerz_is_enabled', '1');
        SiteSetting::setValue('sslcommerz_store_id', '');
        SiteSetting::setValue('sslcommerz_store_password', 'test_password');

        $result = $this->service->initializePayment($this->purchase, $this->user);

        $this->assertFalse($result['success']);
        $this->assertEquals('Payment gateway configuration is incomplete. Please contact administrator.', $result['message']);
    }

    #[Test]
    public function it_returns_error_when_store_password_is_missing(): void
    {
        SiteSetting::setValue('sslcommerz_is_enabled', '1');
        SiteSetting::setValue('sslcommerz_store_id', 'test_store');
        SiteSetting::setValue('sslcommerz_store_password', '');

        $result = $this->service->initializePayment($this->purchase, $this->user);

        $this->assertFalse($result['success']);
        $this->assertEquals('Payment gateway configuration is incomplete. Please contact administrator.', $result['message']);
    }

    #[Test]
    public function it_initializes_payment_successfully_with_json_response(): void
    {
        SiteSetting::setValue('sslcommerz_is_enabled', '1');
        SiteSetting::setValue('sslcommerz_store_id', 'test_store');
        SiteSetting::setValue('sslcommerz_store_password', 'test_password');
        SiteSetting::setValue('sslcommerz_sandbox_mode', '1');
        SiteSetting::setValue('sslcommerz_currency', 'BDT');

        $gatewayUrl = 'https://sandbox.sslcommerz.com/payment-gateway';
        
        Http::fake([
            'sandbox.sslcommerz.com/*' => Http::response([
                'status' => 'SUCCESS',
                'GatewayPageURL' => $gatewayUrl,
            ], 200),
        ]);

        $result = $this->service->initializePayment($this->purchase, $this->user);

        $this->assertTrue($result['success']);
        $this->assertEquals($gatewayUrl, $result['payment_url']);
    }

    #[Test]
    public function it_handles_failed_payment_response(): void
    {
        SiteSetting::setValue('sslcommerz_is_enabled', '1');
        SiteSetting::setValue('sslcommerz_store_id', 'test_store');
        SiteSetting::setValue('sslcommerz_store_password', 'test_password');
        SiteSetting::setValue('sslcommerz_sandbox_mode', '1');
        SiteSetting::setValue('sslcommerz_currency', 'BDT');

        Http::fake([
            'sandbox.sslcommerz.com/*' => Http::response([
                'status' => 'FAILED',
                'failedreason' => 'Invalid credentials',
            ], 200),
        ]);

        $result = $this->service->initializePayment($this->purchase, $this->user);

        $this->assertFalse($result['success']);
        $this->assertEquals('Invalid credentials', $result['message']);
    }

    #[Test]
    public function it_handles_connection_timeout_error(): void
    {
        SiteSetting::setValue('sslcommerz_is_enabled', '1');
        SiteSetting::setValue('sslcommerz_store_id', 'test_store');
        SiteSetting::setValue('sslcommerz_store_password', 'test_password');
        SiteSetting::setValue('sslcommerz_sandbox_mode', '1');
        SiteSetting::setValue('sslcommerz_currency', 'BDT');

        Http::fake(function () {
            throw new ConnectionException('cURL error 28: Resolving timed out after 10005 milliseconds');
        });

        $result = $this->service->initializePayment($this->purchase, $this->user);

        $this->assertFalse($result['success']);
        $this->assertStringContainsString('DNS resolution failed', $result['message']);
    }

    #[Test]
    public function it_handles_generic_timeout_error(): void
    {
        SiteSetting::setValue('sslcommerz_is_enabled', '1');
        SiteSetting::setValue('sslcommerz_store_id', 'test_store');
        SiteSetting::setValue('sslcommerz_store_password', 'test_password');
        SiteSetting::setValue('sslcommerz_sandbox_mode', '1');
        SiteSetting::setValue('sslcommerz_currency', 'BDT');

        Http::fake(function () {
            throw new \Exception('cURL error 28: timeout');
        });

        $result = $this->service->initializePayment($this->purchase, $this->user);

        $this->assertFalse($result['success']);
        $this->assertStringContainsString('timeout', $result['message']);
    }

    #[Test]
    public function it_uses_live_url_when_sandbox_mode_is_disabled(): void
    {
        SiteSetting::setValue('sslcommerz_is_enabled', '1');
        SiteSetting::setValue('sslcommerz_store_id', 'test_store');
        SiteSetting::setValue('sslcommerz_store_password', 'test_password');
        SiteSetting::setValue('sslcommerz_sandbox_mode', '0');
        SiteSetting::setValue('sslcommerz_currency', 'BDT');

        $gatewayUrl = 'https://securepay.sslcommerz.com/payment-gateway';
        
        Http::fake([
            'securepay.sslcommerz.com/*' => Http::response([
                'status' => 'SUCCESS',
                'GatewayPageURL' => $gatewayUrl,
            ], 200),
        ]);

        $result = $this->service->initializePayment($this->purchase, $this->user);

        $this->assertTrue($result['success']);
        Http::assertSent(function ($request) {
            return str_contains($request->url(), 'securepay.sslcommerz.com');
        });
    }

    #[Test]
    public function it_handles_invalid_response_format(): void
    {
        SiteSetting::setValue('sslcommerz_is_enabled', '1');
        SiteSetting::setValue('sslcommerz_store_id', 'test_store');
        SiteSetting::setValue('sslcommerz_store_password', 'test_password');
        SiteSetting::setValue('sslcommerz_sandbox_mode', '1');
        SiteSetting::setValue('sslcommerz_currency', 'BDT');

        Http::fake([
            'sandbox.sslcommerz.com/*' => Http::response('Invalid response format', 200),
        ]);

        $result = $this->service->initializePayment($this->purchase, $this->user);

        $this->assertFalse($result['success']);
        $this->assertEquals('Invalid response from payment gateway.', $result['message']);
    }

    #[Test]
    public function it_verifies_payment_successfully(): void
    {
        SiteSetting::setValue('sslcommerz_store_id', 'test_store');
        SiteSetting::setValue('sslcommerz_store_password', 'test_password');
        SiteSetting::setValue('sslcommerz_sandbox_mode', '1');

        $tranId = 'INV-TEST123';
        $amount = 1000.00;
        $valId = 'test_val_id';

        Http::fake([
            'sandbox.sslcommerz.com/validator/*' => Http::response([
                'status' => 'VALID',
                'tran_id' => $tranId,
                'amount' => (string) $amount,
            ], 200),
        ]);

        // Mock the request to include val_id
        request()->merge(['val_id' => $valId]);

        $result = $this->service->verifyPayment($tranId, $amount);

        $this->assertTrue($result);
    }

    #[Test]
    public function it_fails_verification_when_status_is_invalid(): void
    {
        SiteSetting::setValue('sslcommerz_store_id', 'test_store');
        SiteSetting::setValue('sslcommerz_store_password', 'test_password');
        SiteSetting::setValue('sslcommerz_sandbox_mode', '1');

        $tranId = 'INV-TEST123';
        $amount = 1000.00;
        $valId = 'test_val_id';

        Http::fake([
            'sandbox.sslcommerz.com/validator/*' => Http::response([
                'status' => 'INVALID',
                'tran_id' => $tranId,
                'amount' => (string) $amount,
            ], 200),
        ]);

        request()->merge(['val_id' => $valId]);

        $result = $this->service->verifyPayment($tranId, $amount);

        $this->assertFalse($result);
    }

    #[Test]
    public function it_fails_verification_when_transaction_id_mismatches(): void
    {
        SiteSetting::setValue('sslcommerz_store_id', 'test_store');
        SiteSetting::setValue('sslcommerz_store_password', 'test_password');
        SiteSetting::setValue('sslcommerz_sandbox_mode', '1');

        $tranId = 'INV-TEST123';
        $amount = 1000.00;
        $valId = 'test_val_id';

        Http::fake([
            'sandbox.sslcommerz.com/validator/*' => Http::response([
                'status' => 'VALID',
                'tran_id' => 'DIFFERENT-ID',
                'amount' => (string) $amount,
            ], 200),
        ]);

        request()->merge(['val_id' => $valId]);

        $result = $this->service->verifyPayment($tranId, $amount);

        $this->assertFalse($result);
    }

    #[Test]
    public function it_fails_verification_when_amount_mismatches(): void
    {
        SiteSetting::setValue('sslcommerz_store_id', 'test_store');
        SiteSetting::setValue('sslcommerz_store_password', 'test_password');
        SiteSetting::setValue('sslcommerz_sandbox_mode', '1');

        $tranId = 'INV-TEST123';
        $amount = 1000.00;
        $valId = 'test_val_id';

        Http::fake([
            'sandbox.sslcommerz.com/validator/*' => Http::response([
                'status' => 'VALID',
                'tran_id' => $tranId,
                'amount' => '500.00',
            ], 200),
        ]);

        request()->merge(['val_id' => $valId]);

        $result = $this->service->verifyPayment($tranId, $amount);

        $this->assertFalse($result);
    }

    #[Test]
    public function it_fails_verification_when_val_id_is_missing(): void
    {
        SiteSetting::setValue('sslcommerz_store_id', 'test_store');
        SiteSetting::setValue('sslcommerz_store_password', 'test_password');
        SiteSetting::setValue('sslcommerz_sandbox_mode', '1');

        $tranId = 'INV-TEST123';
        $amount = 1000.00;

        request()->merge(['val_id' => '']);

        $result = $this->service->verifyPayment($tranId, $amount);

        $this->assertFalse($result);
    }

    #[Test]
    public function it_handles_verification_connection_error(): void
    {
        SiteSetting::setValue('sslcommerz_store_id', 'test_store');
        SiteSetting::setValue('sslcommerz_store_password', 'test_password');
        SiteSetting::setValue('sslcommerz_sandbox_mode', '1');

        $tranId = 'INV-TEST123';
        $amount = 1000.00;
        $valId = 'test_val_id';

        Http::fake(function () {
            throw new ConnectionException('Connection failed');
        });

        request()->merge(['val_id' => $valId]);

        $result = $this->service->verifyPayment($tranId, $amount);

        $this->assertFalse($result);
    }

    #[Test]
    public function it_uses_correct_currency_from_settings(): void
    {
        SiteSetting::setValue('sslcommerz_is_enabled', '1');
        SiteSetting::setValue('sslcommerz_store_id', 'test_store');
        SiteSetting::setValue('sslcommerz_store_password', 'test_password');
        SiteSetting::setValue('sslcommerz_sandbox_mode', '1');
        SiteSetting::setValue('sslcommerz_currency', 'USD');

        Http::fake([
            'sandbox.sslcommerz.com/*' => Http::response([
                'status' => 'SUCCESS',
                'GatewayPageURL' => 'https://sandbox.sslcommerz.com/payment-gateway',
            ], 200),
        ]);

        $result = $this->service->initializePayment($this->purchase, $this->user);

        Http::assertSent(function ($request) {
            $data = $request->data();
            return isset($data['currency']) && $data['currency'] === 'USD';
        });
    }

    #[Test]
    public function it_includes_all_required_payment_data(): void
    {
        SiteSetting::setValue('sslcommerz_is_enabled', '1');
        SiteSetting::setValue('sslcommerz_store_id', 'test_store');
        SiteSetting::setValue('sslcommerz_store_password', 'test_password');
        SiteSetting::setValue('sslcommerz_sandbox_mode', '1');
        SiteSetting::setValue('sslcommerz_currency', 'BDT');

        Http::fake([
            'sandbox.sslcommerz.com/*' => Http::response([
                'status' => 'SUCCESS',
                'GatewayPageURL' => 'https://sandbox.sslcommerz.com/payment-gateway',
            ], 200),
        ]);

        $this->service->initializePayment($this->purchase, $this->user);

        Http::assertSent(function ($request) {
            $data = $request->data();
            return isset($data['store_id'])
                && isset($data['store_passwd'])
                && isset($data['total_amount'])
                && isset($data['currency'])
                && isset($data['tran_id'])
                && isset($data['cus_name'])
                && isset($data['cus_email'])
                && isset($data['cus_phone'])
                && $data['store_id'] === 'test_store'
                && $data['tran_id'] === $this->purchase->invoice_number
                && $data['cus_name'] === $this->user->name
                && $data['cus_email'] === $this->user->email;
        });
    }
}

