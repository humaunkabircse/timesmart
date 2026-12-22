<?php

namespace App\Console\Commands;

use App\Models\Purchase;
use App\Models\PurchaseItem;
use App\Models\PurchaseItemBook;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class MigratePurchaseItemsCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'migrate:purchase-items 
                            {--force : Force migration even if data exists}
                            {--chunk=100 : Number of purchases to process at once}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Migrate purchase items from JSON to relational tables';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Starting migration of purchase items from JSON to relational tables...');

        // Check if data already exists
        if (!$this->option('force') && PurchaseItem::count() > 0) {
            if (!$this->confirm('Purchase items table already has data. Continue anyway?')) {
                $this->info('Migration cancelled.');
                return 0;
            }
        }

        $chunkSize = (int) $this->option('chunk');
        $totalPurchases = Purchase::whereNotNull('items')->count();

        if ($totalPurchases === 0) {
            $this->info('No purchases with items found to migrate.');
            return 0;
        }

        $this->info("Found {$totalPurchases} purchases to migrate.");
        $bar = $this->output->createProgressBar($totalPurchases);
        $bar->start();

        $migratedCount = 0;
        $errorCount = 0;
        $errors = [];

        Purchase::whereNotNull('items')->chunk($chunkSize, function ($purchases) use (&$migratedCount, &$errorCount, &$errors, $bar) {
            /** @var Purchase $purchase */
            foreach ($purchases as $purchase) {
                try {
                    DB::beginTransaction();

                    // Clear existing items for this purchase if force is used
                    if ($this->option('force')) {
                        PurchaseItem::where('purchase_id', $purchase->id)->delete();
                    }

                    $itemsRaw = $purchase->items;
                    $items = is_array($itemsRaw) ? $itemsRaw : (is_string($itemsRaw) ? json_decode($itemsRaw, true) : []);

                    if (empty($items)) {
                        DB::commit();
                        $bar->advance();
                        continue;
                    }

                    foreach ($items as $itemData) {
                        $this->processItem($purchase, $itemData);
                    }

                    DB::commit();
                    $migratedCount++;
                } catch (\Exception $e) {
                    DB::rollBack();
                    $errorCount++;
                    $errors[] = [
                        'purchase_id' => $purchase->id,
                        'invoice' => $purchase->invoice_number,
                        'error' => $e->getMessage() . ' in ' . $e->getFile() . ':' . $e->getLine(),
                    ];
                }

                $bar->advance();
            }
        });

        $bar->finish();
        $this->newLine(2);

        // Display results
        $this->info("Migration completed!");
        $this->info("Successfully migrated: {$migratedCount} purchases");

        if ($errorCount > 0) {
            $this->warn("Failed to migrate: {$errorCount} purchases");

            if ($this->confirm('Would you like to see the errors?')) {
                $this->table(
                    ['Purchase ID', 'Invoice', 'Error'],
                    collect($errors)->map(fn($e) => [$e['purchase_id'], $e['invoice'], $e['error']])->toArray()
                );
            }
        }

        return 0;
    }

    /**
     * Process a single item and its children
     */
    private function processItem(Purchase $purchase, array $itemData, ?int $parentId = null)
    {
        $itemType = $itemData['item_type'] ?? $itemData['type'] ?? 'unknown';
        $itemMetadata = $itemData['metadata'] ?? [];

        // Create the purchase item
        $purchaseItem = PurchaseItem::create([
            'purchase_id' => $purchase->id,
            'parent_id' => $parentId,
            'item_type' => $itemType,
            'item_id' => $itemData['item_id'] ?? $itemData['id'] ?? null,
            'item_title' => $itemData['item_title'] ?? $itemData['title'] ?? $itemData['name'] ?? 'Unknown',
            'price' => $itemData['price'] ?? 0,
            'quantity' => $itemData['quantity'] ?? 1,
            'subtotal' => $itemData['total'] ?? ($itemData['price'] ?? 0) * ($itemData['quantity'] ?? 1),
        ]);

        // Handle nested subjects for Courses
        if ($itemType === 'course' && isset($itemMetadata['selectedItems']) && is_array($itemMetadata['selectedItems'])) {
            foreach ($itemMetadata['selectedItems'] as $selectedItem) {
                $this->processCourseSubject($purchase, $purchaseItem, $selectedItem);
            }
        }

        // Handle Handnotes (which might be tied to subjects now)
        $isHandnote = in_array($itemType, ['soft-copy-handnote', 'print-copy-handnote', 'handnote-book', 'handnote']);
        if ($isHandnote) {
            $subjectId = $itemMetadata['subject_id'] ?? null;

            // If a subject is associated, create a hierarchical relation
            if ($subjectId && !in_array($itemType, ['handnote_subject', 'handnote_book'])) {
                $subject = \App\Models\Subject::find($subjectId);
                $subjectItem = PurchaseItem::create([
                    'purchase_id' => $purchase->id,
                    'parent_id' => $purchaseItem->id,
                    'item_type' => 'handnote_subject',
                    'item_id' => $subjectId,
                    'item_title' => $subject ? ($subject->code . ' - ' . $subject->name) : ($itemMetadata['subject_name'] ?? 'Related Subject'),
                    'price' => 0,
                    'quantity' => 1,
                    'subtotal' => 0,
                ]);

                // Process the book record under the subject item
                $this->processHandnoteBook($subjectItem, $itemData, $itemMetadata);
            } else {
                $this->processHandnoteBook($purchaseItem, $itemData, $itemMetadata);
            }
        }

        // Handle Services (check for ServiceRequest relationship)
        if ($itemType === 'service') {
            $this->processServiceRequest($purchaseItem, $itemMetadata);
        }
    }

    /**
     * Process course subject as a child item
     */
    private function processCourseSubject(Purchase $purchase, PurchaseItem $parentItem, array $selectedItem)
    {
        $subjectId = $selectedItem['subject_id'] ?? null;
        $bookMaterialId = $selectedItem['book_material_id'] ?? null;
        $subjectName = $selectedItem['subjectName'] ?? 'Unknown Subject';
        // Prefer separate subjectPrice; fall back to combined price for old JSON data
        $subjectPrice = (float) ($selectedItem['subjectPrice'] ?? $selectedItem['price'] ?? 0);
        $bookVersion = $selectedItem['bookVersion'] ?? null;
        $bookPrice = (float) ($selectedItem['bookPrice'] ?? 0);

        // Create PurchaseItem for the subject
        $subjectItem = PurchaseItem::create([
            'purchase_id' => $purchase->id,
            'parent_id' => $parentItem->id,
            'item_type' => 'course_subject',
            'item_id' => $subjectId,
            'item_title' => $subjectName,
            'price' => $subjectPrice,
            'quantity' => 1,
            'subtotal' => $subjectPrice,
        ]);

        // Only create a book item when a real book is chosen
        if ($bookVersion && $bookVersion !== 'No Book' && $bookPrice > 0) {
            $bookTitle = $subjectName . ' – ' . $bookVersion;

            $bookItem = PurchaseItem::create([
                'purchase_id' => $purchase->id,
                'parent_id' => $subjectItem->id,
                'item_type' => 'course_book',
                'item_id' => $bookMaterialId, // FK to batch_subject_materials.id (null for legacy data)
                'item_title' => $bookTitle,
                'price' => $bookPrice,
                'quantity' => 1,
                'subtotal' => $bookPrice,
            ]);

            PurchaseItemBook::create([
                'purchase_item_id' => $bookItem->id,
                'book_version' => $bookVersion,
                'book_price' => $bookPrice,
                'book_type' => 'print_copy',
                'subject_id' => $subjectId,
                'book_name' => $bookTitle,
            ]);
        }
    }

    /**
     * Process handnote and its book record
     */
    private function processHandnoteBook(PurchaseItem $purchaseItem, array $itemData, array $metadata)
    {
        $bookPrice = $itemData['price'] ?? 0;
        $bookVersion = $metadata['version'] ?? $metadata['book_version'] ?? null;
        $isParentHandnote = in_array($purchaseItem->item_type, ['soft-copy-handnote', 'print-copy-handnote', 'handnote']);

        if ($purchaseItem->item_type === 'soft-copy-handnote') {
            $bookType = 'soft_copy';
        } elseif ($purchaseItem->item_type === 'print-copy-handnote') {
            $bookType = 'print_copy';
        } else {
            $bookType = $metadata['book_type'] ?? null;
        }

        PurchaseItemBook::create([
            'purchase_item_id' => $purchaseItem->id,
            'book_version' => $bookVersion,
            'book_price' => $bookPrice,
            'book_type' => $bookType,
            'pdf_url' => $metadata['pdf_url'] ?? null,
            'subject_id' => $metadata['subject_id'] ?? null,
            'handnote_id' => $metadata['handnote_id'] ?? ($isParentHandnote ? $purchaseItem->item_id : null),
            'book_name' => $metadata['book_name'] ?? $metadata['handnote_title'] ?? $itemData['name'] ?? $purchaseItem->item_title,
        ]);
    }

    /**
     * Process service and link its request as a child
     */
    private function processServiceRequest(PurchaseItem $purchaseItem, array $metadata)
    {
        $serviceId = $metadata['service_id'] ?? $purchaseItem->item_id;

        // Find existing service request for this purchase
        $serviceRequest = \App\Models\ServiceRequest::where('purchase_id', $purchaseItem->purchase_id)
            ->where('service_id', $serviceId)
            ->first();

        if ($serviceRequest) {
            // Create a child item for the request to show hierarchy
            PurchaseItem::create([
                'purchase_id' => $purchaseItem->purchase_id,
                'parent_id' => $purchaseItem->id,
                'item_type' => 'service_request',
                'item_id' => $serviceRequest->id,
                'item_title' => 'Request: ' . $serviceRequest->request_number,
                'price' => 0,
                'quantity' => 1,
                'subtotal' => 0,
            ]);
        }
    }
}

