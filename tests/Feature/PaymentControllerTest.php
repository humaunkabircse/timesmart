<?php

namespace Tests\Feature;

use App\Models\Course;
use App\Models\Enrollment;
use App\Models\EnrollmentSubject;
use App\Models\Purchase;
use App\Models\SiteSetting;
use App\Models\User;
use App\Services\SSLCommerzService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class PaymentControllerTest extends TestCase
{
    use RefreshDatabase;

    private User $user;
    private Purchase $purchase;

    protected function setUp(): void
    {
        parent::setUp();
        
        // Create a test user
        $this->user = User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
            'phone' => '01700000000',
        ]);

        // Set up payment gateway settings
        SiteSetting::setValue('sslcommerz_is_enabled', '1');
        SiteSetting::setValue('sslcommerz_store_id', 'test_store');
        SiteSetting::setValue('sslcommerz_store_password', 'test_password');
        SiteSetting::setValue('sslcommerz_sandbox_mode', '1');
        SiteSetting::setValue('sslcommerz_currency', 'BDT');
    }

    protected function tearDown(): void
    {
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
    public function it_initializes_payment_successfully(): void
    {
        $purchase = Purchase::create([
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

        Http::fake([
            'sandbox.sslcommerz.com/*' => Http::response([
                'status' => 'SUCCESS',
                'GatewayPageURL' => 'https://sandbox.sslcommerz.com/payment-gateway',
            ], 200),
        ]);

        $response = $this->actingAs($this->user)
            ->postJson('/api/payment/initialize', [
                'purchase_id' => $purchase->id,
            ]);

        $response->assertStatus(200)
            ->assertJson([
                'success' => true,
            ])
            ->assertJsonStructure([
                'success',
                'payment_url',
            ]);
    }

    #[Test]
    public function it_prevents_unauthorized_payment_initialization(): void
    {
        $otherUser = User::factory()->create();
        
        $purchase = Purchase::create([
            'user_id' => $otherUser->id,
            'invoice_number' => 'INV-TEST123',
            'item_type' => 'course',
            'item_id' => 1,
            'item_title' => 'Test Course',
            'items' => [],
            'subtotal' => 1000.00,
            'discount' => 0.00,
            'tax' => 0.00,
            'total' => 1000.00,
            'payment_status' => 'pending',
            'status' => 'pending',
            'purchased_at' => now(),
        ]);

        $response = $this->actingAs($this->user)
            ->postJson('/api/payment/initialize', [
                'purchase_id' => $purchase->id,
            ]);

        $response->assertStatus(403)
            ->assertJson([
                'success' => false,
                'message' => 'Unauthorized access',
            ]);
    }

    #[Test]
    public function it_prevents_re_initialization_of_completed_purchase(): void
    {
        $purchase = Purchase::create([
            'user_id' => $this->user->id,
            'invoice_number' => 'INV-TEST123',
            'item_type' => 'course',
            'item_id' => 1,
            'item_title' => 'Test Course',
            'items' => [],
            'subtotal' => 1000.00,
            'discount' => 0.00,
            'tax' => 0.00,
            'total' => 1000.00,
            'payment_status' => 'completed',
            'status' => 'completed',
            'purchased_at' => now(),
        ]);

        $response = $this->actingAs($this->user)
            ->postJson('/api/payment/initialize', [
                'purchase_id' => $purchase->id,
            ]);

        $response->assertStatus(400)
            ->assertJson([
                'success' => false,
                'message' => 'This purchase has already been paid.',
            ]);
    }

    #[Test]
    public function it_handles_free_courses_without_payment(): void
    {
        $purchase = Purchase::create([
            'user_id' => $this->user->id,
            'invoice_number' => 'INV-FREE123',
            'item_type' => 'course',
            'item_id' => 1,
            'item_title' => 'Free Course',
            'items' => [],
            'subtotal' => 0.00,
            'discount' => 0.00,
            'tax' => 0.00,
            'total' => 0.00,
            'payment_status' => 'pending',
            'status' => 'pending',
            'purchased_at' => now(),
        ]);

        $response = $this->actingAs($this->user)
            ->postJson('/api/payment/initialize', [
                'purchase_id' => $purchase->id,
            ]);

        $response->assertStatus(200)
            ->assertJson([
                'success' => true,
                'is_free' => true,
            ]);

        $purchase->refresh();
        $this->assertEquals('completed', $purchase->payment_status);
        $this->assertEquals('other', $purchase->payment_method);
    }

    #[Test]
    public function it_handles_payment_success_callback(): void
    {
        $purchase = Purchase::create([
            'user_id' => $this->user->id,
            'invoice_number' => 'INV-SUCCESS123',
            'item_type' => 'course',
            'item_id' => 1,
            'item_title' => 'Test Course',
            'items' => [],
            'subtotal' => 1000.00,
            'discount' => 0.00,
            'tax' => 0.00,
            'total' => 1000.00,
            'payment_status' => 'pending',
            'status' => 'pending',
            'purchased_at' => now(),
        ]);

        Http::fake([
            'sandbox.sslcommerz.com/validator/*' => Http::response([
                'status' => 'VALID',
                'tran_id' => 'INV-SUCCESS123',
                'amount' => '1000.00',
            ], 200),
        ]);

        $response = $this->get('/payment/success', [
            'tran_id' => 'INV-SUCCESS123',
            'status' => 'VALID',
            'val_id' => 'test_val_id',
        ]);

        $response->assertRedirect(route('payment.success-page'));

        $purchase->refresh();
        $this->assertEquals('completed', $purchase->payment_status);
    }

    #[Test]
    public function it_handles_payment_success_with_enrollment_subjects(): void
    {
        $course = Course::create([
            'title' => 'Test Course',
            'slug' => 'test-course',
            'description' => 'Test Description',
            'type' => 'with_subjects',
            'is_active' => true,
        ]);
        
        $batch = $course->batches()->create([
            'name' => 'Test Batch',
            'class_start_date' => now()->addDays(7),
            'class_end_date' => now()->addDays(90),
            'is_active' => true,
        ]);

        $purchase = Purchase::create([
            'user_id' => $this->user->id,
            'invoice_number' => 'INV-ENROLL123',
            'item_type' => 'course',
            'item_id' => $course->id,
            'item_title' => 'Test Course',
            'items' => [
                [
                    'item_type' => 'course_subject',
                    'item_id' => 1,
                    'metadata' => [
                        '_enrollment_data' => [
                            'course_id' => $course->id,
                            'batch_id' => $batch->id,
                            'selected_subjects' => [
                                [
                                    'subject_id' => 1,
                                    'book_version' => 'bangla_book',
                                    'subject_price' => 500.00,
                                    'book_price' => 100.00,
                                ],
                            ],
                        ],
                    ],
                ],
            ],
            'subtotal' => 600.00,
            'discount' => 0.00,
            'tax' => 0.00,
            'total' => 600.00,
            'payment_status' => 'pending',
            'status' => 'pending',
            'purchased_at' => now(),
        ]);

        Http::fake([
            'sandbox.sslcommerz.com/validator/*' => Http::response([
                'status' => 'VALID',
                'tran_id' => 'INV-ENROLL123',
                'amount' => '600.00',
            ], 200),
        ]);

        $response = $this->get('/payment/success', [
            'tran_id' => 'INV-ENROLL123',
            'status' => 'VALID',
            'val_id' => 'test_val_id',
        ]);

        $response->assertRedirect(route('payment.success-page'));

        $purchase->refresh();
        $this->assertEquals('completed', $purchase->payment_status);

        $enrollment = Enrollment::where('user_id', $this->user->id)
            ->where('batch_id', $batch->id)
            ->first();

        $this->assertNotNull($enrollment);
        $this->assertEquals('active', $enrollment->status);

        $enrollmentSubject = EnrollmentSubject::where('enrollment_id', $enrollment->id)
            ->where('subject_id', 1)
            ->first();

        $this->assertNotNull($enrollmentSubject);
        $this->assertEquals('bangla_book', $enrollmentSubject->selected_book_version);
        $this->assertEquals(600.00, $enrollmentSubject->price_paid);
    }

    #[Test]
    public function it_normalizes_book_version_correctly(): void
    {
        $course = Course::create([
            'title' => 'Test Course',
            'slug' => 'test-course',
            'description' => 'Test Description',
            'type' => 'with_subjects',
            'is_active' => true,
        ]);
        
        $batch = $course->batches()->create([
            'name' => 'Test Batch',
            'class_start_date' => now()->addDays(7),
            'class_end_date' => now()->addDays(90),
            'is_active' => true,
        ]);

        // Test with "Bangla book" (with space and capital)
        $purchase = Purchase::create([
            'user_id' => $this->user->id,
            'invoice_number' => 'INV-BOOK123',
            'item_type' => 'course',
            'item_id' => $course->id,
            'item_title' => 'Test Course',
            'items' => [
                [
                    'item_type' => 'course_subject',
                    'item_id' => 1,
                    'metadata' => [
                        '_enrollment_data' => [
                            'course_id' => $course->id,
                            'batch_id' => $batch->id,
                            'selected_subjects' => [
                                [
                                    'subject_id' => 1,
                                    'book_version' => 'Bangla book', // Incorrect format
                                    'subject_price' => 500.00,
                                    'book_price' => 100.00,
                                ],
                            ],
                        ],
                    ],
                ],
            ],
            'subtotal' => 600.00,
            'discount' => 0.00,
            'tax' => 0.00,
            'total' => 600.00,
            'payment_status' => 'pending',
            'status' => 'pending',
            'purchased_at' => now(),
        ]);

        Http::fake([
            'sandbox.sslcommerz.com/validator/*' => Http::response([
                'status' => 'VALID',
                'tran_id' => 'INV-BOOK123',
                'amount' => '600.00',
            ], 200),
        ]);

        $response = $this->get('/payment/success', [
            'tran_id' => 'INV-BOOK123',
            'status' => 'VALID',
            'val_id' => 'test_val_id',
        ]);

        $response->assertRedirect(route('payment.success-page'));

        $enrollment = Enrollment::where('user_id', $this->user->id)
            ->where('batch_id', $batch->id)
            ->first();

        $enrollmentSubject = EnrollmentSubject::where('enrollment_id', $enrollment->id)
            ->where('subject_id', 1)
            ->first();

        // Should be normalized to 'bangla_book'
        $this->assertEquals('bangla_book', $enrollmentSubject->selected_book_version);
    }

    #[Test]
    public function it_handles_payment_fail_callback(): void
    {
        $purchase = Purchase::create([
            'user_id' => $this->user->id,
            'invoice_number' => 'INV-FAIL123',
            'item_type' => 'course',
            'item_id' => 1,
            'item_title' => 'Test Course',
            'items' => [],
            'subtotal' => 1000.00,
            'discount' => 0.00,
            'tax' => 0.00,
            'total' => 1000.00,
            'payment_status' => 'pending',
            'status' => 'pending',
            'purchased_at' => now(),
        ]);

        $response = $this->get('/payment/fail', [
            'tran_id' => 'INV-FAIL123',
        ]);

        $response->assertRedirect(route('payment.fail-page'));

        $purchase->refresh();
        $this->assertEquals('failed', $purchase->payment_status);
    }

    #[Test]
    public function it_handles_payment_cancel_callback(): void
    {
        $purchase = Purchase::create([
            'user_id' => $this->user->id,
            'invoice_number' => 'INV-CANCEL123',
            'item_type' => 'course',
            'item_id' => 1,
            'item_title' => 'Test Course',
            'items' => [],
            'subtotal' => 1000.00,
            'discount' => 0.00,
            'tax' => 0.00,
            'total' => 1000.00,
            'payment_status' => 'pending',
            'status' => 'pending',
            'purchased_at' => now(),
        ]);

        $response = $this->get('/payment/cancel', [
            'tran_id' => 'INV-CANCEL123',
        ]);

        $response->assertRedirect(route('payment.cancel-page'));

        $purchase->refresh();
        $this->assertEquals('failed', $purchase->payment_status);
        $this->assertEquals('cancelled', $purchase->status);
    }

    #[Test]
    public function it_handles_payment_success_when_already_completed(): void
    {
        $purchase = Purchase::create([
            'user_id' => $this->user->id,
            'invoice_number' => 'INV-ALREADY123',
            'item_type' => 'course',
            'item_id' => 1,
            'item_title' => 'Test Course',
            'items' => [],
            'subtotal' => 1000.00,
            'discount' => 0.00,
            'tax' => 0.00,
            'total' => 1000.00,
            'payment_status' => 'completed',
            'status' => 'completed',
            'purchased_at' => now(),
        ]);

        $response = $this->get('/payment/success', [
            'tran_id' => 'INV-ALREADY123',
            'status' => 'VALID',
            'val_id' => 'test_val_id',
        ]);

        $response->assertRedirect(route('payment.success-page'))
            ->assertSessionHas('success', 'Payment already processed');
    }

    #[Test]
    public function it_handles_payment_success_with_invalid_verification(): void
    {
        $purchase = Purchase::create([
            'user_id' => $this->user->id,
            'invoice_number' => 'INV-INVALID123',
            'item_type' => 'course',
            'item_id' => 1,
            'item_title' => 'Test Course',
            'items' => [],
            'subtotal' => 1000.00,
            'discount' => 0.00,
            'tax' => 0.00,
            'total' => 1000.00,
            'payment_status' => 'pending',
            'status' => 'pending',
            'purchased_at' => now(),
        ]);

        Http::fake([
            'sandbox.sslcommerz.com/validator/*' => Http::response([
                'status' => 'INVALID',
                'tran_id' => 'INV-INVALID123',
                'amount' => '1000.00',
            ], 200),
        ]);

        $response = $this->get('/payment/success', [
            'tran_id' => 'INV-INVALID123',
            'status' => 'VALID',
            'val_id' => 'test_val_id',
        ]);

        $response->assertRedirect(route('payment.fail-page'))
            ->assertSessionHas('error', 'Payment verification failed');

        $purchase->refresh();
        $this->assertEquals('pending', $purchase->payment_status);
    }

    #[Test]
    public function it_handles_ipn_callback_successfully(): void
    {
        $purchase = Purchase::create([
            'user_id' => $this->user->id,
            'invoice_number' => 'INV-IPN123',
            'item_type' => 'course',
            'item_id' => 1,
            'item_title' => 'Test Course',
            'items' => [],
            'subtotal' => 1000.00,
            'discount' => 0.00,
            'tax' => 0.00,
            'total' => 1000.00,
            'payment_status' => 'pending',
            'status' => 'pending',
            'purchased_at' => now(),
        ]);

        Http::fake([
            'sandbox.sslcommerz.com/validator/*' => Http::response([
                'status' => 'VALID',
                'tran_id' => 'INV-IPN123',
                'amount' => '1000.00',
            ], 200),
        ]);

        $response = $this->post('/payment/ipn', [
            'tran_id' => 'INV-IPN123',
            'status' => 'VALID',
            'amount' => 1000.00,
            'val_id' => 'test_val_id',
        ]);

        $response->assertStatus(200)
            ->assertSee('SUCCESS');

        $purchase->refresh();
        $this->assertEquals('completed', $purchase->payment_status);
    }

    #[Test]
    public function it_handles_missing_purchase_in_success_callback(): void
    {
        $response = $this->get('/payment/success', [
            'tran_id' => 'INV-NOTFOUND123',
            'status' => 'VALID',
            'val_id' => 'test_val_id',
        ]);

        $response->assertRedirect(route('payment.fail-page'))
            ->assertSessionHas('error', 'Purchase not found');
    }
}

