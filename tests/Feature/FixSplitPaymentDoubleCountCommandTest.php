<?php

namespace Tests\Feature;

use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Purchase;
use App\Models\PurchaseItemBook;
use App\Models\SiteSetting;
use App\Models\SslcmzPayment;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Artisan;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class FixSplitPaymentDoubleCountCommandTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        SiteSetting::setValue('payment_processing_fee_percent', '2');
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    private function buggySplitItems(): array
    {
        return [
            [
                'type' => 'course',
                'id' => 3,
                'name' => 'JAIBB Course',
                'price' => 1249,
                'quantity' => 1,
                'metadata' => [
                    'selectedItems' => [
                        [
                            'subject_id' => 21,
                            'subjectName' => '102 - Basic Accounting',
                            'subjectPrice' => 999,
                            'book_material_id' => 84,
                            'bookVersion' => 'English book',
                            'bookPrice' => 250,
                            'price' => 1249,
                        ],
                    ],
                ],
            ],
        ];
    }

    private function createBuggyCompletedSplit(): Purchase
    {
        $user = User::factory()->create();

        $course = Course::create([
            'title' => 'JAIBB Course',
            'slug' => 'jaibb-course-split-fix',
            'description' => 'Test',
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
            'user_id' => $user->id,
            'invoice_number' => 'P001500TEST',
            'item_type' => 'course',
            'item_id' => $course->id,
            'item_title' => 'JAIBB Course',
            'items' => $this->buggySplitItems(),
            'subtotal' => 1499,
            'discount' => 0,
            'tax' => 0,
            'payment_processing_fee' => 25,
            'courier_charge' => 80,
            'total' => 1604,
            'payment_method' => 'split',
            'payment_status' => 'completed',
            'status' => 'processing',
            'purchased_at' => now(),
        ]);

        $purchase->markPhysicalBooksAsCod();

        SslcmzPayment::create([
            'purchase_id' => $purchase->id,
            'transaction_id' => $purchase->invoice_number,
            'amount' => 1274,
            'currency' => 'BDT',
            'status' => 'success',
            'sslcmz_status' => 'VALID',
        ]);

        Enrollment::create([
            'user_id' => $user->id,
            'course_id' => $course->id,
            'batch_id' => $batch->id,
            'purchase_id' => $purchase->id,
            'total_price' => 1604,
            'status' => 'active',
            'admission_status' => 'active',
            'payment_status' => 'completed',
            'enrolled_at' => now(),
        ]);

        return $purchase->fresh(['purchaseItems.book', 'enrollments', 'sslcmzPayments']);
    }

    #[Test]
    public function dry_run_does_not_mutate_buggy_purchase(): void
    {
        $purchase = $this->createBuggyCompletedSplit();

        $exit = Artisan::call('purchases:fix-split-double-count', ['--dry-run' => true]);
        $this->assertSame(0, $exit);

        $purchase->refresh();
        $this->assertEquals(1499, (float) $purchase->subtotal);
        $this->assertEquals(25, (float) $purchase->payment_processing_fee);
        $this->assertEquals(1604, (float) $purchase->total);

        $book = PurchaseItemBook::whereHas('purchaseItem', fn ($q) => $q->where('purchase_id', $purchase->id))->first();
        $this->assertTrue((bool) $book->is_cod);
    }

    #[Test]
    public function force_rewrites_money_fields_and_clears_cod_for_completed_ssl_overcharge(): void
    {
        $purchase = $this->createBuggyCompletedSplit();

        $exit = Artisan::call('purchases:fix-split-double-count', ['--force' => true]);
        $this->assertSame(0, $exit);

        $purchase->refresh();
        $this->assertEquals(1249, (float) $purchase->subtotal);
        $this->assertEquals(20, (float) $purchase->payment_processing_fee); // 2% of 999
        $this->assertEquals(1349, (float) $purchase->total); // 1249 + 20 + 80

        $enrollment = $purchase->enrollments()->first();
        $this->assertEquals(1349, (float) $enrollment->total_price);

        $book = PurchaseItemBook::whereHas('purchaseItem', fn ($q) => $q->where('purchase_id', $purchase->id))->first();
        $this->assertFalse((bool) $book->is_cod);
        $this->assertStringContainsString('Book prepaid via split double-count fix', (string) $book->cod_notes);

        // SSL history untouched
        $ssl = $purchase->sslcmzPayments()->first();
        $this->assertEquals(1274, (float) $ssl->amount);

        $amounts = $purchase->fresh()->calculateSplitPaymentAmounts();
        $this->assertSame(999.0, $amounts['subjects']);
        $this->assertSame(250.0, $amounts['books']);
        $this->assertSame(1019.0, $amounts['online']); // 999 + 20
        $this->assertSame(80.0, $amounts['cod']); // courier only
    }

    #[Test]
    public function force_rewrites_pending_money_but_does_not_clear_cod_without_ssl(): void
    {
        $user = User::factory()->create();

        $purchase = Purchase::create([
            'user_id' => $user->id,
            'invoice_number' => 'INV-PENDING-BUG',
            'item_type' => 'course',
            'item_title' => 'JAIBB Course',
            'items' => $this->buggySplitItems(),
            'subtotal' => 1499,
            'discount' => 0,
            'tax' => 0,
            'payment_processing_fee' => 25,
            'courier_charge' => 80,
            'total' => 1604,
            'payment_method' => 'split',
            'payment_status' => 'pending',
            'status' => 'pending',
            'purchased_at' => now(),
        ]);
        $purchase->markPhysicalBooksAsCod();

        Artisan::call('purchases:fix-split-double-count', ['--force' => true]);

        $purchase->refresh();
        $this->assertEquals(1249, (float) $purchase->subtotal);
        $this->assertEquals(20, (float) $purchase->payment_processing_fee);
        $this->assertEquals(1349, (float) $purchase->total);

        $book = PurchaseItemBook::whereHas('purchaseItem', fn ($q) => $q->where('purchase_id', $purchase->id))->first();
        $this->assertTrue((bool) $book->is_cod);
    }

    #[Test]
    public function skips_already_correct_split_purchases(): void
    {
        $user = User::factory()->create();

        $purchase = Purchase::create([
            'user_id' => $user->id,
            'invoice_number' => 'INV-OK-SPLIT',
            'item_type' => 'course',
            'item_title' => 'JAIBB Course',
            'items' => $this->buggySplitItems(),
            'subtotal' => 1249,
            'discount' => 0,
            'tax' => 0,
            'payment_processing_fee' => 20,
            'courier_charge' => 80,
            'total' => 1349,
            'payment_method' => 'split',
            'payment_status' => 'pending',
            'status' => 'pending',
            'purchased_at' => now(),
        ]);

        Artisan::call('purchases:fix-split-double-count', ['--force' => true]);

        $purchase->refresh();
        $this->assertEquals(1249, (float) $purchase->subtotal);
        $this->assertEquals(20, (float) $purchase->payment_processing_fee);
        $this->assertEquals(1349, (float) $purchase->total);
    }
}
