<?php

namespace App\Console\Commands;

use App\Models\Purchase;
use App\Models\PurchaseItemBook;
use App\Models\SiteSetting;
use App\Models\SslcmzPayment;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class FixSplitPaymentDoubleCountCommand extends Command
{
    protected $signature = 'purchases:fix-split-double-count
                            {--dry-run : Preview changes without writing (default when --force is omitted)}
                            {--force : Apply money-field and COD fixes}';

    protected $description = 'Fix historical split purchases that double-counted book price in subtotal/total/fee';

    private const COD_NOTE = 'Book prepaid via split double-count fix; COD = courier only';

    public function handle(): int
    {
        $apply = (bool) $this->option('force');
        $dryRun = !$apply || (bool) $this->option('dry-run');

        if ($apply && $this->option('dry-run')) {
            $this->warn('Both --force and --dry-run were passed; running dry-run only.');
            $dryRun = true;
            $apply = false;
        }

        if (!$apply) {
            $this->info('Dry-run mode: no database writes.');
        } else {
            $this->warn('Force mode: applying fixes to matching split purchases.');
        }

        $feePercent = SiteSetting::getValue('payment_processing_fee_percent');
        $feePercent = $feePercent !== null ? (float) $feePercent : 2.0;

        $rows = [];
        $fixed = 0;
        $skipped = 0;

        Purchase::query()
            ->where('payment_method', 'split')
            ->with(['purchaseItems.book', 'enrollments', 'sslcmzPayments'])
            ->orderBy('id')
            ->chunkById(50, function ($purchases) use (&$rows, &$fixed, &$skipped, $feePercent, $apply, $dryRun) {
                foreach ($purchases as $purchase) {
                    $plan = $this->buildFixPlan($purchase, $feePercent);

                    if ($plan === null) {
                        $skipped++;
                        continue;
                    }

                    $rows[] = [
                        'id' => $purchase->id,
                        'invoice' => $purchase->invoice_number,
                        'status' => $purchase->payment_status . '/' . $purchase->status,
                        'old_sub' => $plan['old_subtotal'],
                        'new_sub' => $plan['new_subtotal'],
                        'old_fee' => $plan['old_fee'],
                        'new_fee' => $plan['new_fee'],
                        'old_total' => $plan['old_total'],
                        'new_total' => $plan['new_total'],
                        'ssl' => $plan['ssl_amount'] ?? '-',
                        'clear_cod' => $plan['clear_cod'] ? 'yes' : 'no',
                    ];

                    if ($apply && !$dryRun) {
                        $this->applyFix($purchase, $plan);
                        $fixed++;
                    }
                }
            });

        if (empty($rows)) {
            $this->info('No buggy split purchases found.');
            $this->line("Skipped (already correct or no books): {$skipped}");

            return self::SUCCESS;
        }

        $this->table(
            ['ID', 'Invoice', 'Pay/Status', 'Old Sub', 'New Sub', 'Old Fee', 'New Fee', 'Old Total', 'New Total', 'SSL', 'Clear COD'],
            array_map(fn (array $r) => [
                $r['id'],
                $r['invoice'],
                $r['status'],
                $r['old_sub'],
                $r['new_sub'],
                $r['old_fee'],
                $r['new_fee'],
                $r['old_total'],
                $r['new_total'],
                $r['ssl'],
                $r['clear_cod'],
            ], $rows)
        );

        $this->info('Matched: ' . count($rows));
        $this->line("Skipped (already correct or no books): {$skipped}");

        if ($apply && !$dryRun) {
            $this->info("Applied fixes to {$fixed} purchase(s).");
            Log::info('purchases:fix-split-double-count completed', [
                'fixed' => $fixed,
                'skipped' => $skipped,
                'purchase_ids' => array_column($rows, 'id'),
            ]);
        } else {
            $this->comment('Dry-run only. Re-run with --force to apply.');
        }

        return self::SUCCESS;
    }

    /**
     * @return array<string, mixed>|null
     */
    private function buildFixPlan(Purchase $purchase, float $feePercent): ?array
    {
        $subjects = 0.0;
        $books = 0.0;
        $combinedPriceSum = 0.0;

        $items = is_array($purchase->items) ? $purchase->items : [];
        $hasSelectedItems = false;

        foreach ($items as $item) {
            $itemType = $item['type'] ?? $item['item_type'] ?? '';
            if ($itemType !== 'course') {
                continue;
            }

            $details = $item['details'] ?? $item['metadata']['selectedItems'] ?? [];
            if (!is_array($details)) {
                continue;
            }

            foreach ($details as $detail) {
                if (!is_array($detail)) {
                    continue;
                }
                $hasSelectedItems = true;
                $subjects += Purchase::resolveSubjectPrice($detail);
                $books += Purchase::resolveBookPrice($detail);
                $combinedPriceSum += round((float) ($detail['price'] ?? 0), 0);
            }
        }

        // Prefer relational subject/book rows when present (canonical prices)
        $purchase->loadMissing('purchaseItems.book');
        if ($purchase->purchaseItems->isNotEmpty()) {
            $relSubjects = 0.0;
            $relBooks = 0.0;
            $hasRelSubjectOrBook = false;

            foreach ($purchase->purchaseItems as $purchaseItem) {
                if ($purchaseItem->item_type === 'course_subject') {
                    $hasRelSubjectOrBook = true;
                    $relSubjects += round((float) $purchaseItem->price * (int) $purchaseItem->quantity, 0);
                }
                if ($purchaseItem->book && $purchaseItem->book->hasPrice()) {
                    $hasRelSubjectOrBook = true;
                    $relBooks += round((float) $purchaseItem->book->book_price * (int) $purchaseItem->quantity, 0);
                }
            }

            if ($hasRelSubjectOrBook) {
                $subjects = $relSubjects;
                $books = $relBooks;
            }
        }

        if (!$hasSelectedItems && $books <= 0 && $subjects <= 0) {
            return null;
        }

        $subjects = round($subjects, 0);
        $books = round($books, 0);
        $correctSubtotal = round($subjects + $books, 0);
        $oldSubtotal = round((float) $purchase->subtotal, 0);

        // Buggy when books exist and stored subtotal is higher than subjects+books
        if ($books <= 0 || $oldSubtotal <= $correctSubtotal + 1) {
            return null;
        }

        $oldFee = round((float) ($purchase->payment_processing_fee ?? 0), 0);
        $courier = round((float) ($purchase->courier_charge ?? 0), 0);
        $newFee = $feePercent > 0 ? round(($subjects * $feePercent) / 100, 0) : 0.0;
        $newTotal = round($correctSubtotal + $newFee + $courier, 0);
        $oldTotal = round((float) $purchase->total, 0);

        $sslPayment = $purchase->sslcmzPayments
            ->first(fn (SslcmzPayment $p) => $p->status === 'success');
        $sslAmount = $sslPayment ? round((float) $sslPayment->amount, 0) : null;

        $buggyOnline = round($combinedPriceSum + $oldFee, 0);
        $correctOnlinePlusBooks = round($subjects + $newFee + $books, 0);
        // Also accept old fee in the "covered book" check
        $correctOnlinePlusBooksOldFee = round($subjects + $oldFee + $books, 0);

        $sslCoveredBook = false;
        if ($sslAmount !== null) {
            $sslCoveredBook = abs($sslAmount - $buggyOnline) <= 1
                || $sslAmount >= $correctOnlinePlusBooks - 1
                || $sslAmount >= $correctOnlinePlusBooksOldFee - 1;
        }

        $clearCod = $purchase->payment_status === 'completed' && $sslCoveredBook;

        return [
            'subjects' => $subjects,
            'books' => $books,
            'old_subtotal' => $oldSubtotal,
            'new_subtotal' => $correctSubtotal,
            'old_fee' => $oldFee,
            'new_fee' => $newFee,
            'old_total' => $oldTotal,
            'new_total' => $newTotal,
            'courier' => $courier,
            'ssl_amount' => $sslAmount,
            'clear_cod' => $clearCod,
            'buggy_online' => $buggyOnline,
        ];
    }

    /**
     * @param  array<string, mixed>  $plan
     */
    private function applyFix(Purchase $purchase, array $plan): void
    {
        DB::transaction(function () use ($purchase, $plan) {
            $purchase->update([
                'subtotal' => $plan['new_subtotal'],
                'payment_processing_fee' => $plan['new_fee'],
                'total' => $plan['new_total'],
            ]);

            $purchase->enrollments()->update([
                'total_price' => $plan['new_total'],
            ]);

            if ($plan['clear_cod']) {
                $bookIds = [];
                foreach ($purchase->purchaseItems as $purchaseItem) {
                    $book = $purchaseItem->book;
                    if (!$book || !$book->hasPrice() || $book->isSoftCopy()) {
                        continue;
                    }
                    $bookIds[] = $book->id;
                }

                if (!empty($bookIds)) {
                    PurchaseItemBook::whereIn('id', $bookIds)->update([
                        'is_cod' => false,
                        'cod_notes' => self::COD_NOTE,
                    ]);
                }
            }

            Log::info('Fixed split payment double-count purchase', [
                'purchase_id' => $purchase->id,
                'invoice_number' => $purchase->invoice_number,
                'old_subtotal' => $plan['old_subtotal'],
                'new_subtotal' => $plan['new_subtotal'],
                'old_fee' => $plan['old_fee'],
                'new_fee' => $plan['new_fee'],
                'old_total' => $plan['old_total'],
                'new_total' => $plan['new_total'],
                'clear_cod' => $plan['clear_cod'],
                'ssl_amount' => $plan['ssl_amount'],
            ]);
        });
    }
}
