<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Facades\DB;

class Purchase extends Model
{
    protected $fillable = [
        'user_id',
        'invoice_number',
        'item_type',
        'item_id',
        'item_title',
        'items',
        'subtotal',
        'discount',
        'tax',
        'payment_processing_fee',
        'courier_charge',
        'total',
        'payment_method',
        'payment_status',
        'status',
        'shipping_status',
        'courier_slip',
        'purchased_at',
        // Billing details
        'billing_name',
        'billing_phone',
        'billing_email',
        'billing_company',
        'billing_country',
        'billing_street',
        'billing_division_id',
        'billing_district_id',
        'billing_thana_id',
        'billing_post',
        'additional_note',
        'has_physical_product',
        'meta_capi_purchase_sent_at',
        'sms_sent_at',
    ];

    protected $casts = [
        'items' => 'array',
        'subtotal' => 'decimal:2',
        'discount' => 'decimal:2',
        'tax' => 'decimal:2',
        'payment_processing_fee' => 'decimal:2',
        'courier_charge' => 'decimal:2',
        'total' => 'decimal:2',
        'purchased_at' => 'datetime',
        'has_physical_product' => 'boolean',
        'meta_capi_purchase_sent_at' => 'datetime',
        'sms_sent_at' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function enrollments(): HasMany
    {
        return $this->hasMany(Enrollment::class);
    }

    public function billingDivision(): BelongsTo
    {
        return $this->belongsTo(Division::class, 'billing_division_id');
    }

    public function billingDistrict(): BelongsTo
    {
        return $this->belongsTo(District::class, 'billing_district_id');
    }

    public function billingThana(): BelongsTo
    {
        return $this->belongsTo(Thana::class, 'billing_thana_id');
    }

    public function sslcmzPayments(): HasMany
    {
        return $this->hasMany(SslcmzPayment::class);
    }

    public function serviceRequest(): HasOne
    {
        return $this->hasOne(ServiceRequest::class);
    }

    /**
     * Check if purchase is a service request
     */
    public function isServiceRequest(): bool
    {
        return $this->item_type === 'service';
    }

    /**
     * Get all purchase items (relational structure)
     */
    public function purchaseItems(): HasMany
    {
        return $this->hasMany(PurchaseItem::class);
    }

    /**
     * Get all book items through purchase items
     */
    public function bookItems(): HasManyThrough
    {
        return $this->hasManyThrough(PurchaseItemBook::class, PurchaseItem::class);
    }

    /**
     * Get only items that have books (book_price > 0 and not "No Book")
     */
    public function itemsWithBooks(): HasMany
    {
        return $this->purchaseItems()
            ->whereHas('book', function ($q) {
                $q->where('book_price', '>', 0)
                    ->where('book_version', '!=', 'No Book');
            });
    }

    /**
     * Check if purchase has any books
     */
    public function hasBooks(): bool
    {
        return $this->itemsWithBooks()->exists();
    }

    /**
     * Mark physical (non soft-copy) books as COD for split payments.
     * Call only after the online subject payment has completed successfully.
     */
    public function markPhysicalBooksAsCod(): void
    {
        $this->load('purchaseItems.book');

        foreach ($this->purchaseItems as $purchaseItem) {
            $book = $purchaseItem->book;
            if (!$book) {
                continue;
            }

            if ((float) $book->book_price <= 0 || $book->book_version === 'No Book') {
                continue;
            }

            if ($book->book_type === 'soft_copy') {
                continue;
            }

            $book->update(['is_cod' => true]);
        }
    }

    /**
     * Clear COD flags on all books for this purchase.
     */
    public function clearCodFlags(): void
    {
        PurchaseItemBook::whereHas('purchaseItem', function ($q) {
            $q->where('purchase_id', $this->id);
        })->where('is_cod', true)->update(['is_cod' => false]);
    }

    /**
     * Mark payment_pending enrollments as incomplete after failed/cancelled online payment.
     */
    public function cancelPendingEnrollments(string $paymentStatus = 'failed'): void
    {
        $this->enrollments()
            ->where('admission_status', 'payment_pending')
            ->update([
                'admission_status' => 'payment_incomplete',
                'payment_status' => $paymentStatus,
            ]);
    }

    /**
     * Get formatted billing address
     */
    public function getFormattedBillingAddressAttribute(): string
    {
        $parts = array_filter([
            $this->billing_street,
            $this->billingThana?->name,
            $this->billingDistrict?->name,
            $this->billingDivision?->name,
            $this->billing_post ? 'Post: ' . $this->billing_post : null,
            $this->billing_country,
        ]);

        return implode(', ', $parts);
    }

    /**
     * Get the subtotal for all books in this purchase
     *
     * Sums flat purchaseItems that have a priced book relation only.
     * Do not also walk course_subject children — those course_book rows are
     * already present in purchaseItems and would double-count.
     */
    public function getBooksSubtotalAttribute(): float
    {
        $booksSubtotal = 0;
        foreach ($this->purchaseItems as $purchaseItem) {
            if ($purchaseItem->book && $purchaseItem->book->hasPrice()) {
                $booksSubtotal += (float) $purchaseItem->book->book_price * $purchaseItem->quantity;
            }
        }

        return round($booksSubtotal, 2);
    }

    /**
     * Get the book order total (subtotal - discount + courier)
     */
    public function getBooksOrderTotalAttribute(): float
    {
        return round($this->books_subtotal - (float) $this->discount + (float) $this->courier_charge, 2);
    }

    /**
     * Whether the order was placed manually (admin) or online (checkout)
     */
    public function getOrderMethodAttribute(): string
    {
        return $this->payment_method === 'manual' ? 'Manual' : 'Online';
    }

    /**
     * Order ID value for book order exports (manual orders with a linked user)
     */
    public function getExportOrderIdAttribute(): string
    {
        if ($this->payment_method === 'manual' && $this->user) {
            return $this->user->phone ?? '';
        }

        return '';
    }

    /**
     * Payment type label for book orders (COD / Online / Manual)
     */
    public function getPaymentTypeAttribute(): string
    {
        if (in_array($this->payment_method, ['cod', 'split'], true)) {
            return 'COD';
        }

        if (in_array($this->payment_method, ['sslcommerz', 'card', 'bank_transfer'], true)) {
            return 'Online';
        }

        if ($this->payment_method === 'manual') {
            return 'Manual';
        }

        return $this->payment_method
            ? ucfirst(str_replace('_', ' ', $this->payment_method))
            : 'N/A';
    }

    /**
     * Human-readable payment method label
     */
    public function getPaymentMethodLabelAttribute(): string
    {
        return match ($this->payment_method) {
            'cod' => 'COD',
            'sslcommerz' => 'Online Payment',
            'split' => 'Split Payment',
            default => $this->payment_method
                ? ucfirst(str_replace('_', ' ', $this->payment_method))
                : 'N/A',
        };
    }

    /**
     * Payment status for book orders (accounts for split + COD books)
     */
    public function getBooksPaymentStatusAttribute(): string
    {
        if ($this->payment_method !== 'split') {
            return ucfirst($this->payment_status);
        }

        foreach ($this->purchaseItems as $purchaseItem) {
            if ($purchaseItem->book && $purchaseItem->book->isCod()) {
                return 'Pending';
            }

            if ($purchaseItem->item_type === 'course_subject') {
                foreach ($purchaseItem->children as $child) {
                    if ($child->item_type === 'course_book' && $child->book && $child->book->isCod()) {
                        return 'Pending';
                    }
                }
            }
        }

        return ucfirst($this->payment_status);
    }

    /**
     * Get the total amount for all books in this purchase (including courier charge)
     */
    public function getBooksTotalAmountAttribute(): float
    {
        return round($this->books_subtotal + (float) $this->courier_charge, 2);
    }

    /**
     * Resolve subject-only price from a selectedItems detail.
     *
     * selectedItems.price is the combined subject+book total. Prefer subjectPrice;
     * if missing, subtract bookPrice from the combined price.
     */
    public static function resolveSubjectPrice(array $detail): float
    {
        $bookPrice = round((float) ($detail['bookPrice'] ?? 0), 0);

        if (array_key_exists('subjectPrice', $detail) && $detail['subjectPrice'] !== null && $detail['subjectPrice'] !== '') {
            return round((float) $detail['subjectPrice'], 0);
        }

        $combined = round((float) ($detail['price'] ?? 0), 0);
        $bookVersion = $detail['bookVersion'] ?? '';
        $hasBook = $bookVersion && $bookVersion !== 'No Book' && $bookPrice > 0;

        if ($hasBook && $combined >= $bookPrice) {
            return round($combined - $bookPrice, 0);
        }

        return $combined;
    }

    /**
     * Resolve book price from a selectedItems detail (0 when no physical book).
     */
    public static function resolveBookPrice(array $detail): float
    {
        $bookVersion = $detail['bookVersion'] ?? '';
        $bookPrice = round((float) ($detail['bookPrice'] ?? 0), 0);

        if ($bookVersion && $bookVersion !== 'No Book' && $bookPrice > 0) {
            return $bookPrice;
        }

        return 0.0;
    }

    /**
     * Sum subject/book subtotals from a checkout (or purchase JSON) items payload.
     *
     * @param  array<int, array<string, mixed>>  $items
     * @return array{subjects: float, books: float}
     */
    public static function sumSplitSubtotalsFromItems(array $items): array
    {
        $subjectsSubtotal = 0.0;
        $booksSubtotal = 0.0;

        foreach ($items as $item) {
            $itemType = $item['type'] ?? $item['item_type'] ?? '';
            $metadata = $item['metadata'] ?? [];
            $details = $item['details'] ?? $metadata['selectedItems'] ?? [];

            if ($itemType === 'course' && is_array($details)) {
                foreach ($details as $detail) {
                    if (!is_array($detail)) {
                        continue;
                    }
                    $subjectsSubtotal += static::resolveSubjectPrice($detail);
                    $booksSubtotal += static::resolveBookPrice($detail);
                }
            } elseif (in_array($itemType, ['handnote-book', 'handnote', 'print-copy-handnote', 'soft-copy-handnote'], true)
                || str_contains((string) $itemType, 'handnote')) {
                $bookType = $metadata['book_type'] ?? '';
                $itemPrice = round((float) ($item['price'] ?? 0), 0);
                $quantity = (int) ($item['quantity'] ?? 1);
                $lineTotal = $itemPrice * $quantity;

                if ($bookType === 'print_copy' || $itemType === 'print-copy-handnote') {
                    $booksSubtotal += $lineTotal;
                } else {
                    $subjectsSubtotal += $lineTotal;
                }
            }
        }

        return [
            'subjects' => round($subjectsSubtotal, 0),
            'books' => round($booksSubtotal, 0),
        ];
    }

    /**
     * Calculate split payment amounts (online = subjects + fee, COD = COD books + courier).
     *
     * Prefers relational purchase items when present; falls back to JSON items.
     * subjects/books are full line amounts for invoice breakdown.
     * cod uses only physical is_cod books + courier (same rule as courier slip).
     * For non-split payments, online equals purchase total and cod is null.
     *
     * @return array{subjects: float, books: float, online: float, cod: float|null}
     */
    public function calculateSplitPaymentAmounts(): array
    {
        $processingFee = round((float) ($this->payment_processing_fee ?? 0), 0);
        $courierCharge = round((float) ($this->courier_charge ?? 0), 0);

        if ($this->payment_method !== 'split') {
            $total = round((float) $this->total, 0);

            return [
                'subjects' => $total,
                'books' => 0.0,
                'online' => $total,
                'cod' => null,
            ];
        }

        $subjectsSubtotal = 0.0;
        $booksSubtotal = 0.0;
        $codBooksSubtotal = 0.0;
        $usedRelational = false;

        if ($this->exists) {
            $this->loadMissing('purchaseItems.book', 'purchaseItems.children.book');

            if ($this->purchaseItems->isNotEmpty()) {
                $usedRelational = true;

                foreach ($this->purchaseItems as $purchaseItem) {
                    if ($purchaseItem->item_type === 'course_subject') {
                        $subjectsSubtotal += round((float) $purchaseItem->price * (int) $purchaseItem->quantity, 0);
                    }

                    $book = $purchaseItem->book;
                    if ($book && $book->hasPrice()) {
                        $lineBook = round((float) $book->book_price * (int) $purchaseItem->quantity, 0);
                        $booksSubtotal += $lineBook;

                        if ($book->isCod() && !$book->isSoftCopy()) {
                            $codBooksSubtotal += $lineBook;
                        }
                    }
                }
            }
        }

        if (!$usedRelational) {
            $items = is_array($this->items) ? $this->items : [];
            $sums = static::sumSplitSubtotalsFromItems($items);
            $subjectsSubtotal = $sums['subjects'];
            $booksSubtotal = $sums['books'];
            // Pre-persist / JSON-only: assume all physical books are still COD due
            $codBooksSubtotal = $booksSubtotal;
        }

        $subjectsSubtotal = round($subjectsSubtotal, 0);
        $booksSubtotal = round($booksSubtotal, 0);
        $codBooksSubtotal = round($codBooksSubtotal, 0);

        return [
            'subjects' => $subjectsSubtotal,
            'books' => $booksSubtotal,
            'online' => round($subjectsSubtotal + $processingFee, 0),
            'cod' => round($codBooksSubtotal + $courierCharge, 0),
        ];
    }

    /**
     * Check if order has only digital products
     */
    public function isDigitalOnly(): bool
    {
        return !$this->has_physical_product;
    }

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($purchase) {
            if (empty($purchase->invoice_number)) {
                // Generate numeric, chronological invoice number
                // Format: Sequential numeric number starting from 1000
                // Example: 1000, 1001, 1002, etc.

                // Use database transaction with lock to prevent race conditions
                $nextInvoiceNumber = DB::transaction(function () {
                    // Get all invoice numbers and filter for numeric ones in PHP
                    // This approach is more compatible across MySQL versions
                    $allInvoiceNumbers = static::pluck('invoice_number')->toArray();

                    // Filter to get only purely numeric invoice numbers
                    $numericInvoices = array_filter($allInvoiceNumbers, function ($invoiceNumber) {
                        return is_numeric($invoiceNumber) && ctype_digit((string) $invoiceNumber);
                    });

                    // Get the maximum numeric invoice number
                    $maxNumeric = !empty($numericInvoices)
                        ? max(array_map('intval', $numericInvoices))
                        : 0;

                    // Start from 1000 if no numeric invoices exist or max is less than 1000
                    // Otherwise increment from the max numeric invoice
                    $nextNumber = ($maxNumeric >= 1000) ? $maxNumeric + 1 : 1000;

                    // Ensure uniqueness by checking if the number already exists
                    // This handles edge cases where the number might have been set manually
                    while (static::where('invoice_number', (string) $nextNumber)->exists()) {
                        $nextNumber++;
                    }

                    return $nextNumber;
                });

                // Set the invoice number as a string (purely numeric)
                $purchase->invoice_number = (string) $nextInvoiceNumber;
            }
        });

        static::created(function ($purchase) {
            // Automatically create purchase items from JSON data
            $purchase->createPurchaseItemsFromJson();
        });
    }

    /**
     * Create purchase items and book records from JSON items data
     */
    public function createPurchaseItemsFromJson()
    {
        // Skip if items are empty or purchase items already exist
        if (empty($this->items) || $this->purchaseItems()->exists()) {
            return;
        }

        $itemsRaw = $this->items;
        $items = is_array($itemsRaw) ? $itemsRaw : (is_string($itemsRaw) ? json_decode($itemsRaw, true) : []);

        if (empty($items)) {
            return;
        }

        foreach ($items as $itemData) {
            $this->processItemRecursively($itemData);
        }
    }

    /**
     * Process a single item and its children during creation
     */
    private function processItemRecursively(array $itemData, ?int $parentId = null)
    {
        $itemType = $itemData['item_type'] ?? $itemData['type'] ?? 'unknown';
        $itemMetadata = $itemData['metadata'] ?? [];

        // Create the purchase item
        $purchaseItem = PurchaseItem::create([
            'purchase_id' => $this->id,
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
                $this->processCourseSubjectItem($purchaseItem, $selectedItem);
            }
        }

        // Handle Handnotes
        $isHandnote = in_array($itemType, ['soft-copy-handnote', 'print-copy-handnote', 'handnote-book', 'handnote']);
        if ($isHandnote) {
            $subjectId = $itemMetadata['subject_id'] ?? null;

            // If a subject is associated, create a hierarchical relation
            if ($subjectId && !in_array($itemType, ['handnote_subject', 'handnote_book'])) {
                $subject = Subject::find($subjectId);
                $subjectItem = PurchaseItem::create([
                    'purchase_id' => $this->id,
                    'parent_id' => $purchaseItem->id,
                    'item_type' => 'handnote_subject',
                    'item_id' => $subjectId,
                    'item_title' => $subject ? ($subject->code . ' - ' . $subject->name) : ($itemMetadata['subject_name'] ?? 'Related Subject'),
                    'price' => 0,
                    'quantity' => 1,
                    'subtotal' => 0,
                ]);

                // Process the book record under the subject item
                $this->processHandnoteBookRecord($subjectItem, $itemData, $itemMetadata);
            } else {
                $this->processHandnoteBookRecord($purchaseItem, $itemData, $itemMetadata);
            }
        }

        // Handle Services
        if ($itemType === 'service') {
            $this->processServiceRequestItem($purchaseItem, $itemMetadata);
        }
    }

    /**
     * Process course subject as a child item during creation.
     *
     * selectedItem keys (from CourseDetails.vue enrollNow method):
     *   subject_id        – FK to subjects.id
     *   book_material_id  – FK to batch_subject_materials.id (may be null)
     *   subjectName       – display label
     *   subjectPrice      – price for the subject enrollment only
     *   bookVersion       – human-readable book version label
     *   bookPrice         – price for the book
     *   price             – combined total
     */
    private function processCourseSubjectItem(PurchaseItem $parentItem, array $selectedItem)
    {
        $subjectId = $selectedItem['subject_id'] ?? null;
        $bookMaterialId = $selectedItem['book_material_id'] ?? null;
        $subjectName = $selectedItem['subjectName'] ?? 'Unknown Subject';
        $subjectPrice = (float) ($selectedItem['subjectPrice'] ?? $selectedItem['price'] ?? 0);
        $bookVersion = $selectedItem['bookVersion'] ?? null;
        $bookPrice = (float) ($selectedItem['bookPrice'] ?? 0);

        // Create PurchaseItem for the subject
        $subjectItem = PurchaseItem::create([
            'purchase_id' => $this->id,
            'parent_id' => $parentItem->id,
            'item_type' => 'course_subject',
            'item_id' => $subjectId,          // FK to subjects.id
            'item_title' => $subjectName,
            'price' => $subjectPrice,
            'quantity' => 1,
            'subtotal' => $subjectPrice,
        ]);

        // Only create a book item when a real book is chosen
        if ($bookVersion && $bookVersion !== 'No Book' && $bookPrice > 0) {
            $bookTitle = $subjectName . ' – ' . $bookVersion;

            $bookItem = PurchaseItem::create([
                'purchase_id' => $this->id,
                'parent_id' => $subjectItem->id,
                'item_type' => 'course_book',
                'item_id' => $bookMaterialId, // FK to batch_subject_materials.id
                'item_title' => $bookTitle,
                'price' => $bookPrice,
                'quantity' => 1,
                'subtotal' => $bookPrice,
            ]);

            // Flat book record for shipping / COD management
            PurchaseItemBook::create([
                'purchase_item_id' => $bookItem->id,
                'book_version' => $bookVersion,
                'book_price' => $bookPrice,
                'book_type' => 'print_copy',  // course books are physical
                'subject_id' => $subjectId,
                'book_name' => $bookTitle,
            ]);
        }
    }

    /**
     * Process handnote book record during creation
     */
    private function processHandnoteBookRecord(PurchaseItem $purchaseItem, array $itemData, array $metadata)
    {
        $bookPrice = $itemData['price'] ?? 0;
        $bookVersion = $metadata['version'] ?? $metadata['book_version'] ?? null;
        $isParentHandnote = in_array($purchaseItem->item_type, ['soft-copy-handnote', 'print-copy-handnote', 'handnote']);

        $bookType = null;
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
     * Process service request link during creation
     */
    private function processServiceRequestItem(PurchaseItem $purchaseItem, array $metadata)
    {
        $serviceId = $metadata['service_id'] ?? $purchaseItem->item_id;

        $serviceRequest = ServiceRequest::where('purchase_id', $this->id)
            ->where('service_id', $serviceId)
            ->first();

        if ($serviceRequest) {
            PurchaseItem::create([
                'purchase_id' => $this->id,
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
