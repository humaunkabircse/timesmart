<?php

namespace App\Http\Controllers;

use App\Models\Purchase;
use Illuminate\Http\Request;
use Inertia\Inertia;

class OrderCheckController extends Controller
{
    /**
     * Show the order check page
     */
    public function index()
    {
        return Inertia::render('OrderCheck');
    }

    /**
     * Check order status by invoice number
     */
    public function check(Request $request)
    {
        $request->validate([
            'invoice_number' => 'required|string|max:255',
        ]);

        $invoiceNumber = trim($request->invoice_number);

        // Find purchase by invoice number
        $purchase = Purchase::with(['purchaseItems.book'])->where('invoice_number', $invoiceNumber)->first();

        if (!$purchase) {
            return response()->json([
                'success' => false,
                'message' => 'Invoice number not found. Please check your invoice number and try again.',
            ], 404);
        }

        // Check if this purchase has books/handnotes
        // A purchase has books if it has purchaseItems with books (book_price > 0 and not "No Book")
        $hasBooks = $purchase->hasBooks();

        if (!$hasBooks) {
            return response()->json([
                'success' => false,
                'message' => 'This invoice number is not associated with a book or handnote order. Only book and handnote orders can be checked here.',
            ], 403);
        }

        // Get order status
        $status = $purchase->status ?? 'pending';
        $shippingStatus = $purchase->shipping_status ?? null;

        // Format status for display
        $statusLabels = [
            'pending' => 'Pending',
            'processing' => 'Processing',
            'shipped' => 'Shipped',
            'completed' => 'Completed',
            'cancelled' => 'Cancelled',
            'failed' => 'Failed',
        ];

        $shippingStatusLabels = [
            'pending' => 'Pending',
            'processing' => 'Processing',
            'shipped' => 'Shipped',
            'delivered' => 'Delivered',
            'cancelled' => 'Cancelled',
        ];

        // Format total amount
        $totalAmount = $purchase->books_total_amount ?? 0;
        $formattedTotal = number_format((float) $totalAmount, 2);

        return response()->json([
            'success' => true,
            'order' => [
                'invoice_number' => $purchase->invoice_number,
                'status' => $status,
                'status_label' => $statusLabels[$status] ?? ucfirst($status),
                'shipping_status' => $shippingStatus,
                'shipping_status_label' => $shippingStatus ? ($shippingStatusLabels[$shippingStatus] ?? ucfirst($shippingStatus)) : null,
                'purchased_at' => $purchase->purchased_at ? $purchase->purchased_at->format('F d, Y') : null,
                'total' => $formattedTotal,
            ],
        ]);
    }
}
