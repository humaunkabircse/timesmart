<?php

namespace Tests\Unit;

use App\Models\Purchase;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

/**
 * Regression: selectedItems.price is subject+book combined.
 * Split math must use subjectPrice so the book is not counted in Paid and again in COD.
 *
 * Historical completed splits that were overcharged online (manual ops — do not auto-rewrite):
 * - P0000681769242354B2C6B4 (purchase #68, +600)
 * - P0005581784640228C1CAD8 (purchase #558, +400)
 * - P00149817951943475C8A17 (purchase #1498, +450)
 * - P0015001795196298F119E4 (purchase #1500, +250)
 * Recommended ops: waive book COD or refund the overcharged online book portion.
 */
class SplitPaymentAmountsTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Fixture matching order P0015001795196298F119E4 shape.
     */
    private function splitItemsPayload(): array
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
                            'price' => 1249, // combined — must NOT be treated as subject-only
                        ],
                    ],
                ],
            ],
        ];
    }

    #[Test]
    public function resolve_subject_price_prefers_subject_price_over_combined_price(): void
    {
        $detail = [
            'subjectPrice' => 999,
            'bookPrice' => 250,
            'bookVersion' => 'English book',
            'price' => 1249,
        ];

        $this->assertSame(999.0, Purchase::resolveSubjectPrice($detail));
        $this->assertSame(250.0, Purchase::resolveBookPrice($detail));
    }

    #[Test]
    public function resolve_subject_price_subtracts_book_when_subject_price_missing(): void
    {
        $detail = [
            'bookPrice' => 250,
            'bookVersion' => 'English book',
            'price' => 1249,
        ];

        $this->assertSame(999.0, Purchase::resolveSubjectPrice($detail));
    }

    #[Test]
    public function sum_split_subtotals_does_not_double_count_book(): void
    {
        $sums = Purchase::sumSplitSubtotalsFromItems($this->splitItemsPayload());

        $this->assertSame(999.0, $sums['subjects']);
        $this->assertSame(250.0, $sums['books']);
        $this->assertNotSame(1249.0, $sums['subjects']);
        $this->assertNotSame(1499.0, $sums['subjects'] + $sums['books']);
    }

    #[Test]
    public function calculate_split_payment_amounts_from_json_matches_correct_online_and_cod(): void
    {
        $user = User::factory()->create();

        $purchase = Purchase::create([
            'user_id' => $user->id,
            'invoice_number' => 'INV-SPLIT-JSON',
            'item_type' => 'course',
            'item_title' => 'JAIBB Course',
            'items' => $this->splitItemsPayload(),
            'subtotal' => 1249,
            'discount' => 0,
            'tax' => 0,
            'payment_processing_fee' => 25,
            'courier_charge' => 80,
            'total' => 1354,
            'payment_method' => 'split',
            'payment_status' => 'completed',
            'status' => 'processing',
            'purchased_at' => now(),
        ]);

        // Clear relational items so JSON fallback is exercised
        $purchase->purchaseItems()->delete();
        $purchase->refresh();
        $purchase->unsetRelation('purchaseItems');

        $amounts = $purchase->calculateSplitPaymentAmounts();

        $this->assertSame(999.0, $amounts['subjects']);
        $this->assertSame(250.0, $amounts['books']);
        $this->assertSame(1024.0, $amounts['online']); // 999 + 25
        $this->assertSame(330.0, $amounts['cod']); // 250 + 80
        $this->assertNotSame(1274.0, $amounts['online']); // buggy: combined price + fee
        $this->assertSame(
            (float) $purchase->total,
            $amounts['online'] + $amounts['cod']
        );
    }

    #[Test]
    public function calculate_split_payment_amounts_prefers_relational_subject_and_book_rows(): void
    {
        $user = User::factory()->create();

        // Intentionally store buggy purchase.total (as historical orders did) while
        // relational rows hold the correct subject/book prices.
        $purchase = Purchase::create([
            'user_id' => $user->id,
            'invoice_number' => 'INV-SPLIT-REL',
            'item_type' => 'course',
            'item_title' => 'JAIBB Course',
            'items' => $this->splitItemsPayload(),
            'subtotal' => 1499, // buggy historical subtotal
            'discount' => 0,
            'tax' => 0,
            'payment_processing_fee' => 25,
            'courier_charge' => 80,
            'total' => 1604, // buggy historical total
            'payment_method' => 'split',
            'payment_status' => 'completed',
            'status' => 'processing',
            'purchased_at' => now(),
        ]);

        $purchase->fresh()->markPhysicalBooksAsCod();
        $amounts = $purchase->fresh()->calculateSplitPaymentAmounts();

        // Relational course_subject=999, course_book=250 → correct online/cod
        $this->assertSame(999.0, $amounts['subjects']);
        $this->assertSame(250.0, $amounts['books']);
        $this->assertSame(1024.0, $amounts['online']);
        $this->assertSame(330.0, $amounts['cod']);
        $this->assertNotSame(1274.0, $amounts['online']);
    }

    #[Test]
    public function calculate_split_payment_amounts_cod_excludes_non_cod_books(): void
    {
        $user = User::factory()->create();

        $purchase = Purchase::create([
            'user_id' => $user->id,
            'invoice_number' => 'INV-SPLIT-NO-COD',
            'item_type' => 'course',
            'item_title' => 'JAIBB Course',
            'items' => $this->splitItemsPayload(),
            'subtotal' => 1249,
            'discount' => 0,
            'tax' => 0,
            'payment_processing_fee' => 20,
            'courier_charge' => 80,
            'total' => 1349,
            'payment_method' => 'split',
            'payment_status' => 'completed',
            'status' => 'processing',
            'purchased_at' => now(),
        ]);

        // Books exist but are not COD (e.g. prepaid via remediation)
        $amounts = $purchase->fresh()->calculateSplitPaymentAmounts();

        $this->assertSame(250.0, $amounts['books']);
        $this->assertSame(80.0, $amounts['cod']); // courier only
    }

    #[Test]
    public function books_subtotal_does_not_double_count_course_book_via_children(): void
    {
        $user = User::factory()->create();

        $purchase = Purchase::create([
            'user_id' => $user->id,
            'invoice_number' => 'INV-BOOKS-SUBTOTAL',
            'item_type' => 'course',
            'item_title' => 'JAIBB Course',
            'items' => $this->splitItemsPayload(),
            'subtotal' => 1249,
            'discount' => 0,
            'tax' => 0,
            'payment_processing_fee' => 20,
            'courier_charge' => 80,
            'total' => 1349,
            'payment_method' => 'split',
            'payment_status' => 'completed',
            'status' => 'processing',
            'purchased_at' => now(),
        ]);

        // Eager-load flat items + nested children the way the admin books list does
        $purchase = $purchase->fresh()->load(['purchaseItems.book', 'purchaseItems.children.book']);

        $this->assertSame(250.0, (float) $purchase->books_subtotal);
        $this->assertNotSame(500.0, (float) $purchase->books_subtotal);
        $this->assertSame(330.0, (float) $purchase->books_total_amount);

        // After COD cleared (prepaid remediation), COD due is courier only
        $amounts = $purchase->calculateSplitPaymentAmounts();
        $this->assertSame(80.0, $amounts['cod']);
    }
}
