<?php
namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Purchase;
use App\Models\SiteSetting;
use App\Support\HandnotePdfStore;
use App\Support\HandnotePurchase;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;

class StudentBillingController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        // Get all purchases for the student with enrollments
        $purchases = Purchase::with('enrollments')
            ->where('user_id', $user->id)
            ->orderBy('purchased_at', 'desc')
            ->get();

        // Prepare purchases data
        $purchasesData = $purchases->map(function ($purchase) {
            // Get courier slip from purchase first, then fallback to enrollment
            $courierSlip = null;
            $courierSlipPath = null;
            
            if ($purchase->courier_slip) {
                $courierSlip = Storage::url($purchase->courier_slip);
                $courierSlipPath = $purchase->courier_slip;
            } else {
                // Fallback to enrollment courier slip
                $enrollment = $purchase->enrollments->first();
                if ($enrollment && $enrollment->courier_slip) {
                    $courierSlip = Storage::url($enrollment->courier_slip);
                    $courierSlipPath = $enrollment->courier_slip;
                }
            }

            // Check if order has books (for courses)
            $hasBooks = false;
            if ($purchase->items && is_array($purchase->items)) {
                foreach ($purchase->items as $item) {
                    if (isset($item['metadata']['book_version']) && $item['metadata']['book_version'] && isset($item['metadata']['book_price']) && $item['metadata']['book_price'] > 0) {
                        $hasBooks = true;
                        break;
                    }
                }
            }

            // Check if purchase has handnote books
            $hasHandnoteBooks = false;
            $hasPrintCopy = false;
            $hasSoftCopy = false;
            $handnoteBooks = [];
            
            if (in_array($purchase->item_type, ['handnote', 'mixed'])) {
                if ($purchase->items && is_array($purchase->items)) {
                    foreach ($purchase->items as $item) {
                        // Support both `item_type`/`item_id`/`item_title` (cart flow)
                        // and `type`/`id`/`name` (Buy Now flow) key formats.
                        $itemType = $item['item_type'] ?? $item['type'] ?? null;
                        $itemId = $item['item_id'] ?? $item['id'] ?? null;
                        $itemTitle = $item['item_title'] ?? $item['name'] ?? null;

                        $isHandnoteItem = in_array($itemType, [
                            'handnote-book',
                            'soft-copy-handnote',
                            'print-copy-handnote',
                            'handnote',
                        ], true);

                        if ($isHandnoteItem) {
                            $hasHandnoteBooks = true;
                            $metadata = $item['metadata'] ?? [];

                            $bookType = $metadata['book_type'] ?? null;
                            if (!$bookType) {
                                if ($itemType === 'soft-copy-handnote') {
                                    $bookType = 'soft_copy';
                                } elseif ($itemType === 'print-copy-handnote') {
                                    $bookType = 'print_copy';
                                }
                            }

                            if ($bookType === 'print_copy') {
                                $hasPrintCopy = true;
                            } elseif ($bookType === 'soft_copy') {
                                $hasSoftCopy = true;
                                $handnoteBooks[] = [
                                    'id' => $itemId,
                                    'book_name' => $metadata['book_name'] ?? $itemTitle,
                                    'book_version' => $metadata['book_version'] ?? null,
                                ];
                            }
                        }
                    }
                }
            }

            return [
                'id'             => $purchase->id,
                'invoice_number' => $purchase->invoice_number,
                'item_title'     => $purchase->item_title,
                'item_type'      => $purchase->item_type,
                'items'          => $purchase->items ?? [],
                'subtotal'       => (float) $purchase->subtotal,
                'discount'       => (float) $purchase->discount,
                'tax'            => (float) $purchase->tax,
                'total'          => (float) $purchase->total,
                'payment_method' => $purchase->payment_method ?? 'unknown',
                'payment_status' => $purchase->payment_status,
                'purchased_at'   => $purchase->purchased_at->format('Y-m-d H:i:s'),
                'shipping_status' => $purchase->shipping_status,
                'has_books'      => $hasBooks,
                'has_handnote_books' => $hasHandnoteBooks,
                'has_print_copy' => $hasPrintCopy,
                'has_soft_copy'  => $hasSoftCopy,
                'handnote_books' => $handnoteBooks,
                'courier_slip'   => $courierSlip,
                'courier_slip_path' => $courierSlipPath,
            ];
        });

        return Inertia::render('Student/Billing', [
            'purchases' => $purchasesData,
        ]);
    }

    public function downloadInvoice($id)
    {
        // Get purchase with all necessary relationships for invoice
        $purchase = Purchase::with(['enrollments', 'billingDivision', 'billingDistrict', 'billingThana'])->findOrFail($id);
        
        // Check if this is a print-only purchase (no login required)
        $isPrintOnly = $this->isPrintOnlyPurchase($purchase);
        
        if ($isPrintOnly) {
            // For print-only purchases, no authentication required
            $user = $purchase->user;
        } elseif ($purchase->user_id) {
            // For purchases with user_id (courses/soft copies with accounts), require authentication
            $user = Auth::user();
            if (!$user || $purchase->user_id !== $user->id) {
                abort(403, 'Unauthorized access to invoice');
            }
        } else {
            // For purchases without user_id (non-course purchases without accounts), no authentication required
            // This handles cases like soft-copy handnotes purchased without creating an account
            $user = null;
        }

        // Get courier slip from purchase first, then fallback to enrollment
        $courierSlipUrl = null;
        $courierSlipPath = null;
        
        if ($purchase->courier_slip) {
            $courierSlipUrl = Storage::url($purchase->courier_slip);
            $courierSlipPath = $purchase->courier_slip;
        } else {
            $enrollment = $purchase->enrollments->first();
            if ($enrollment && $enrollment->courier_slip) {
                $courierSlipUrl = Storage::url($enrollment->courier_slip);
                $courierSlipPath = $enrollment->courier_slip;
            }
        }

        // Get logo for invoice
        $logoUrl = null;
        $logoPath = SiteSetting::getValue('logo');
        if ($logoPath && Storage::disk('public')->exists($logoPath)) {
            // Convert logo to base64 for PDF compatibility
            $logoContent = Storage::disk('public')->get($logoPath);
            $fullPath = storage_path('app/public/' . $logoPath);
            $logoMimeType = file_exists($fullPath) ? mime_content_type($fullPath) : 'image/png';
            $logoBase64 = base64_encode($logoContent);
            $logoUrl = 'data:' . $logoMimeType . ';base64,' . $logoBase64;
        }

        // Generate PDF invoice with Unicode support
        $data = [
            'purchase' => $purchase,
            'user'     => $user,
            'courier_slip_url' => $courierSlipUrl,
            'courier_slip_path' => $courierSlipPath,
            'logo_url' => $logoUrl,
        ];
        
        // Ensure UTF-8 encoding for the HTML content
        // Add BOM for better UTF-8 handling in PDF
        $html = "\xEF\xBB\xBF" . view('student.invoice', $data)->render();
        
        // Generate PDF using DomPDF
        // Explicitly set UTF-8 encoding
        $pdf = Pdf::loadHTML($html);
        $pdf->setPaper('a4', 'portrait');
        
        // Enable Unicode support for Bengali complex text
        $pdf->setOption('enable-local-file-access', true);
        $pdf->setOption('isHtml5ParserEnabled', true);
        $pdf->setOption('isRemoteEnabled', false);
        $pdf->setOption('defaultFont', 'solaimanlipi');
        // Disable font subsetting for complex Bengali text (ligatures/conjuncts)
        // Subsetting can remove necessary glyphs for proper rendering
        $pdf->setOption('enableFontSubsetting', false);
        // Ensure proper Unicode encoding
        $pdf->setOption('isPhpEnabled', false);
        $pdf->setOption('isJavascriptEnabled', false);
        // Explicitly set encoding to UTF-8
        $pdf->setOption('defaultEncoding', 'UTF-8');

        $filename = 'invoice-' . $purchase->invoice_number . '.pdf';
        
        // Use the download method which properly sets headers
        return $pdf->download($filename);
    }

    /**
     * View invoice as HTML (for preview in iframe)
     */
    public function viewInvoice($id)
    {
        // Get purchase with all necessary relationships for invoice
        $purchase = Purchase::with(['enrollments', 'billingDivision', 'billingDistrict', 'billingThana'])->findOrFail($id);
        
        // Check if this is a print-only purchase (no login required)
        $isPrintOnly = $this->isPrintOnlyPurchase($purchase);
        
        if ($isPrintOnly) {
            // For print-only purchases, no authentication required
            $user = $purchase->user;
        } elseif ($purchase->user_id) {
            // For purchases with user_id (courses/soft copies with accounts), require authentication
            $user = Auth::user();
            if (!$user || $purchase->user_id !== $user->id) {
                abort(403, 'Unauthorized access to invoice');
            }
        } else {
            // For purchases without user_id (non-course purchases without accounts), no authentication required
            $user = null;
        }

        // Get courier slip from purchase first, then fallback to enrollment
        $courierSlipUrl = null;
        $courierSlipPath = null;
        
        if ($purchase->courier_slip) {
            $courierSlipUrl = Storage::url($purchase->courier_slip);
            $courierSlipPath = $purchase->courier_slip;
        } else {
            $enrollment = $purchase->enrollments->first();
            if ($enrollment && $enrollment->courier_slip) {
                $courierSlipUrl = Storage::url($enrollment->courier_slip);
                $courierSlipPath = $enrollment->courier_slip;
            }
        }

        // Get logo for invoice
        $logoUrl = null;
        $logoPath = SiteSetting::getValue('logo');
        if ($logoPath && Storage::disk('public')->exists($logoPath)) {
            // Convert logo to base64 for PDF compatibility
            $logoContent = Storage::disk('public')->get($logoPath);
            $fullPath = storage_path('app/public/' . $logoPath);
            $logoMimeType = file_exists($fullPath) ? mime_content_type($fullPath) : 'image/png';
            $logoBase64 = base64_encode($logoContent);
            $logoUrl = 'data:' . $logoMimeType . ';base64,' . $logoBase64;
        }

        // Return HTML view
        return view('student.invoice', [
            'purchase' => $purchase,
            'user'     => $user,
            'courier_slip_url' => $courierSlipUrl,
            'courier_slip_path' => $courierSlipPath,
            'logo_url' => $logoUrl,
        ]);
    }
    
    /**
     * Check if purchase contains only print copy handnotes (no courses, no soft copies)
     */
    private function isPrintOnlyPurchase(Purchase $purchase): bool
    {
        $items = $purchase->items ?? [];
        $hasCourse = false;
        $hasSoftCopyHandnote = false;
        $hasPrintCopyHandnote = false;
        
        foreach ($items as $item) {
            $itemType = $item['type'] ?? $item['item_type'] ?? '';
            $metadata = $item['metadata'] ?? [];
            $bookType = $metadata['book_type'] ?? null;
            
            // Check for courses
            if ($itemType === 'course') {
                $hasCourse = true;
            }
            
            // Check for handnotes
            if (in_array($itemType, ['handnote-book', 'handnote']) || 
                strpos($itemType, 'handnote') !== false) {
                // Check if it's print copy or soft copy
                if ($bookType === 'print_copy') {
                    $hasPrintCopyHandnote = true;
                } else {
                    // Soft copy (PDF) or default
                    $hasSoftCopyHandnote = true;
                }
            }
        }
        
        // Return true only if purchase has ONLY print copy handnotes (no courses, no soft copies)
        return $hasPrintCopyHandnote && !$hasCourse && !$hasSoftCopyHandnote;
    }

    /**
     * View handnote PDF (soft copy) - prevents download
     */
    public function viewHandnotePdf($purchaseId)
    {
        $user = Auth::user();

        // Get purchase and verify ownership
        $purchase = Purchase::where('id', $purchaseId)
            ->where('user_id', $user->id)
            ->firstOrFail();

        // Verify payment is completed
        if ($purchase->payment_status !== 'completed') {
            abort(403, 'Purchase payment not completed');
        }

        // Get PDF URL from request (item_id parameter)
        $itemId = request()->get('item_id');
        if (!$itemId) {
            abort(400, 'Item ID required');
        }

        $items = is_array($purchase->items) ? $purchase->items : [];
        $matchedItem = HandnotePurchase::findMatchingSoftCopyItem($items, $itemId);

        if (!$matchedItem) {
            Log::warning('Handnote PDF lookup failed: no matching soft-copy item', [
                'purchase_id' => $purchase->id,
                'user_id' => $user->id,
                'item_id' => $itemId,
            ]);
            abort(404, 'PDF not found for this purchase');
        }

        $storagePath = HandnotePurchase::resolveStoredPdfPath($matchedItem);

        if (!$storagePath) {
            Log::warning('Handnote PDF lookup failed: snapshotted file missing', [
                'purchase_id' => $purchase->id,
                'user_id' => $user->id,
                'item_id' => $itemId,
                'pdf_path' => $matchedItem['metadata']['pdf_path'] ?? null,
            ]);
            abort(404, 'PDF file not found');
        }

        $fileName = basename($storagePath);

        return HandnotePdfStore::inlineResponse($storagePath, $fileName);
    }

    /**
     * Show full-page PDF viewer for handnote
     */
    public function viewHandnotePdfPage($purchaseId)
    {
        $user = Auth::user();

        // Get purchase and verify ownership
        $purchase = Purchase::where('id', $purchaseId)
            ->where('user_id', $user->id)
            ->firstOrFail();

        // Verify payment is completed
        if ($purchase->payment_status !== 'completed') {
            abort(403, 'Purchase payment not completed');
        }

        // Get PDF URL from request (item_id parameter)
        $itemId = request()->get('item_id');
        if (!$itemId) {
            abort(400, 'Item ID required');
        }

        $items = is_array($purchase->items) ? $purchase->items : [];
        $matchedItem = HandnotePurchase::findMatchingSoftCopyItem($items, $itemId);

        if (!$matchedItem) {
            Log::warning('Handnote viewer page lookup failed', [
                'purchase_id' => $purchase->id,
                'user_id' => $user->id,
                'item_id' => $itemId,
                'item_count' => count($items),
            ]);
            abort(404, 'Book not found for this purchase');
        }

        $metadata = $matchedItem['metadata'] ?? [];
        $bookName = $metadata['book_name']
            ?? $matchedItem['item_title']
            ?? $matchedItem['name']
            ?? 'Handnote Book';

        $pdfUrl = route('student.billing.handnote.view-pdf', ['purchaseId' => $purchaseId]) . '?item_id=' . urlencode($itemId);

        $isDownloadable = HandnotePurchase::isDownloadableForItem($matchedItem);
        $downloadUrl = $isDownloadable
            ? route('student.billing.handnote.download-pdf', ['purchaseId' => $purchaseId]) . '?item_id=' . urlencode($itemId)
            : null;

        return view('free-resources.pdf-viewer', [
            'freeResource' => (object) [
                'id' => $itemId,
                'title' => $bookName,
            ],
            'pdfUrl' => $pdfUrl,
            'isHandnote' => true,
            'isDownloadable' => $isDownloadable,
            'downloadUrl' => $downloadUrl,
        ]);
    }

    /**
     * Download handnote PDF (soft copy) — only when the book version allows downloads
     */
    public function downloadHandnotePdf($purchaseId)
    {
        $user = Auth::user();

        $purchase = Purchase::where('id', $purchaseId)
            ->where('user_id', $user->id)
            ->firstOrFail();

        if ($purchase->payment_status !== 'completed') {
            abort(403, 'Purchase payment not completed');
        }

        $itemId = request()->get('item_id');
        if (!$itemId) {
            abort(400, 'Item ID required');
        }

        $items = is_array($purchase->items) ? $purchase->items : [];
        $matchedItem = HandnotePurchase::findMatchingSoftCopyItem($items, $itemId);

        if (!$matchedItem) {
            abort(404, 'PDF not found for this purchase');
        }

        if (!HandnotePurchase::isDownloadableForItem($matchedItem)) {
            abort(403, 'Download is not allowed for this book version');
        }

        $storagePath = HandnotePurchase::resolveStoredPdfPath($matchedItem);

        if (!$storagePath) {
            abort(404, 'PDF file not found');
        }

        $bookName = $matchedItem['metadata']['book_name']
            ?? $matchedItem['item_title']
            ?? $matchedItem['name']
            ?? 'Handnote Book';
        $extension = pathinfo($storagePath, PATHINFO_EXTENSION) ?: 'pdf';
        $safeName = preg_replace('/[^A-Za-z0-9_\- ]/', '', $bookName) ?: 'handnote';
        $fileName = trim($safeName) . '.' . $extension;

        return HandnotePdfStore::download($storagePath, $fileName);
    }

    /**
     * Show handnote purchase details
     */
    public function showHandnotePurchase($purchaseId)
    {
        $user = Auth::user();

        // Get purchase and verify ownership
        $purchase = Purchase::where('id', $purchaseId)
            ->where('user_id', $user->id)
            ->firstOrFail();

        // Get courier slip
        $courierSlip = null;
        if ($purchase->courier_slip) {
            $courierSlip = Storage::url($purchase->courier_slip);
        }

        // Process handnote items
        $handnoteItems = [];
        $hasPrintCopy = false;
        $hasSoftCopy = false;
        
        if ($purchase->items && is_array($purchase->items)) {
            foreach ($purchase->items as $item) {
                // Support both key formats.
                $itemType = $item['item_type'] ?? $item['type'] ?? null;
                $itemId = $item['item_id'] ?? $item['id'] ?? null;
                $itemTitle = $item['item_title'] ?? $item['name'] ?? null;

                $isHandnoteItem = in_array($itemType, [
                    'handnote-book',
                    'soft-copy-handnote',
                    'print-copy-handnote',
                    'handnote',
                ], true);

                if ($isHandnoteItem) {
                    $metadata = $item['metadata'] ?? [];

                    $bookType = $metadata['book_type'] ?? null;
                    if (!$bookType) {
                        if ($itemType === 'soft-copy-handnote') {
                            $bookType = 'soft_copy';
                        } elseif ($itemType === 'print-copy-handnote') {
                            $bookType = 'print_copy';
                        }
                    }

                    if ($bookType === 'print_copy') {
                        $hasPrintCopy = true;
                    } elseif ($bookType === 'soft_copy') {
                        $hasSoftCopy = true;
                    }

                    $lineItem = [
                        'item_type' => $itemType,
                        'item_id' => $itemId,
                        'metadata' => $metadata,
                    ];
                    $versionId = HandnotePurchase::purchaseLineIdFromItem($lineItem)
                        ?? HandnotePurchase::versionIdFromItem($lineItem);
                    $isDownloadable = HandnotePurchase::isDownloadableForItem($lineItem);
                    $purchaseInstruction = HandnotePurchase::purchaseInstructionFromItem($lineItem);

                    $handnoteItems[] = [
                        'id' => $versionId,
                        'item_title' => $itemTitle,
                        'book_name' => $metadata['book_name'] ?? $itemTitle,
                        'book_type' => $bookType,
                        'book_version' => $metadata['book_version'] ?? null,
                        'quantity' => $item['quantity'] ?? 1,
                        'price' => $item['price'] ?? 0,
                        'total' => ($item['price'] ?? 0) * ($item['quantity'] ?? 1),
                        'handnote_title' => $metadata['handnote_title'] ?? null,
                        'is_downloadable' => $isDownloadable,
                        'purchase_instruction' => $purchaseInstruction,
                    ];
                }
            }
        }

        $purchaseData = [
            'id' => $purchase->id,
            'invoice_number' => $purchase->invoice_number,
            'item_title' => $purchase->item_title,
            'item_type' => $purchase->item_type,
            'payment_status' => $purchase->payment_status,
            'payment_method' => $purchase->payment_method,
            'shipping_status' => $purchase->shipping_status,
            'subtotal' => (float) $purchase->subtotal,
            'discount' => (float) $purchase->discount,
            'tax' => (float) $purchase->tax,
            'total' => (float) $purchase->total,
            'purchased_at' => $purchase->purchased_at ? $purchase->purchased_at->format('Y-m-d H:i:s') : null,
            'courier_slip' => $courierSlip,
            'handnote_items' => $handnoteItems,
            'has_print_copy' => $hasPrintCopy,
            'has_soft_copy' => $hasSoftCopy,
        ];

        return Inertia::render('Student/HandnotePurchaseDetails', [
            'purchase' => $purchaseData,
        ]);
    }
}
