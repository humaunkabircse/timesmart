<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Purchase;
use App\Support\HandnotePurchase;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;

class StudentHandnoteController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        // Get all completed purchases
        $purchases = Purchase::where('user_id', $user->id)
            ->where('payment_status', 'completed')
            ->orderBy('purchased_at', 'desc')
            ->get();

        // Process purchased handnotes
        $purchasedHandnotes = collect();

        foreach ($purchases as $purchase) {
            if (!$purchase->items || !is_array($purchase->items)) {
                continue;
            }
            
            foreach ($purchase->items as $item) {
                // Items can be stored with either `item_type`/`item_id`/`item_title`
                // (cart flow) or `type`/`id`/`name` (Buy Now flow). Support both.
                $itemType = $item['item_type'] ?? $item['type'] ?? null;
                $itemId = $item['item_id'] ?? $item['id'] ?? null;
                $itemTitle = $item['item_title'] ?? $item['name'] ?? null;

                $metadata = $item['metadata'] ?? [];
                $isHandnoteItem = in_array($itemType, [
                    'handnote-book',
                    'soft-copy-handnote',
                    'print-copy-handnote',
                    'handnote',
                ], true) || (is_string($itemType) && strpos($itemType, 'handnote') !== false);

                if ($isHandnoteItem) {
                    // Determine book type
                    $bookType = null;
                    if ($itemType === 'soft-copy-handnote') {
                        $bookType = 'soft_copy';
                    } elseif ($itemType === 'print-copy-handnote') {
                        $bookType = 'print_copy';
                    } else {
                        $bookType = $metadata['book_type'] ?? 'soft_copy';
                    }

                    $handnoteId = $metadata['handnote_id'] ?? $itemId;
                    $handnoteTitle = $metadata['handnote_title'] ?? $itemTitle ?? 'Unknown Handnote';
                    $bookName = $metadata['book_name'] ?? $itemTitle ?? 'Unknown Book';
                    $bookVersion = $metadata['book_version'] ?? 'english';
                    $quantity = $item['quantity'] ?? 1;

                    $lineItem = [
                        'item_type' => $itemType,
                        'item_id' => $itemId,
                        'metadata' => $metadata,
                    ];
                    $bookId = HandnotePurchase::purchaseLineIdFromItem($lineItem)
                        ?? HandnotePurchase::versionIdFromItem($lineItem);
                    $isDownloadable = HandnotePurchase::isDownloadableForItem($lineItem);
                    $purchaseInstruction = HandnotePurchase::purchaseInstructionFromItem($lineItem);

                    // Get shipping status for print copy
                    $shippingStatus = null;
                    if ($bookType === 'print_copy') {
                        $shippingStatus = $purchase->shipping_status ?? 'pending';
                    }

                    $key = HandnotePurchase::libraryGroupKey($lineItem, $bookType, $purchase->id);

                    if (!$purchasedHandnotes->has($key)) {
                        $purchasedHandnotes->put($key, [
                            'purchase_id' => $purchase->id,
                            'handnote_id' => $handnoteId,
                            'handnote_title' => $handnoteTitle,
                            'book_id' => $bookId,
                            'book_name' => $bookName,
                            'book_type' => $bookType,
                            'book_version' => $bookVersion,
                            'is_downloadable' => $isDownloadable,
                            'purchase_instruction' => $purchaseInstruction,
                            'quantity' => $quantity,
                            'shipping_status' => $shippingStatus,
                            'purchased_at' => $purchase->purchased_at ? $purchase->purchased_at->format('Y-m-d') : now()->format('Y-m-d'),
                            'invoice_number' => $purchase->invoice_number,
                        ]);
                    }
                }
            }
        }

        return Inertia::render('Student/Handnotes', [
            'handnotes' => $purchasedHandnotes->values()->all(),
        ]);
    }
}
