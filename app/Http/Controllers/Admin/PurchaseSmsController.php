<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PurchaseSms;
use App\Models\Purchase;
use App\Services\SmsService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;

class PurchaseSmsController extends Controller implements HasMiddleware
{
    public static function middleware(): array
    {
        return [
            new Middleware('permission:view logs', only: ['index', 'show']),
            new Middleware('permission:edit order', only: ['resend']),
        ];
    }
    /**
     * Display a listing of purchase SMS records
     */
    public function index(Request $request)
    {
        $query = PurchaseSms::with('purchase.user');

        // Apply search filter
        if ($request->has('search') && !empty($request->search)) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('mobile_number', 'like', "%{$search}%")
                    ->orWhereHas('purchase', function ($purchaseQuery) use ($search) {
                        $purchaseQuery->where('invoice_number', 'like', "%{$search}%");
                    });
            });
        }

        // Order by latest first
        $smsRecords = $query->orderBy('created_at', 'desc')->paginate(15)->withQueryString();

        return view('admin.purchase-sms.index', compact('smsRecords'));
    }

    /**
     * Show details of a specific SMS record
     */
    public function show($id)
    {
        $smsRecord = PurchaseSms::with('purchase.user')->findOrFail($id);
        return view('admin.purchase-sms.show', compact('smsRecord'));
    }

    /**
     * Resend SMS to the recipient (rebuilds all product-kind SMS for the purchase).
     */
    public function resend($id)
    {
        $smsRecord = PurchaseSms::with(['purchase.user'])->findOrFail($id);

        if (!$smsRecord->purchase) {
            return redirect()->back()
                ->with('error', 'Cannot resend SMS: Purchase not found.');
        }

        try {
            $purchase = $smsRecord->purchase;

            // Restore password into purchase items metadata when possible so
            // PaymentController::sendPurchaseSms can include credentials again.
            $items = is_array($purchase->items) ? $purchase->items : [];
            $tempPassword = $items[0]['metadata']['_user_temp_password'] ?? null;
            if (!$tempPassword) {
                preg_match('/Password:\s*([^\n]+)/', $smsRecord->sms, $passwordMatches);
                $tempPassword = isset($passwordMatches[1]) ? trim($passwordMatches[1]) : null;
            }

            if ($tempPassword && !empty($items)) {
                $items[0]['metadata'] = array_merge($items[0]['metadata'] ?? [], [
                    '_user_temp_password' => $tempPassword,
                ]);
                $purchase->setAttribute('items', $items);
            }

            app(\App\Http\Controllers\PaymentController::class)->sendPurchaseSms($purchase, true);

            return redirect()->route('admin.purchase-sms.index')
                ->with('success', 'SMS resent successfully to ' . $smsRecord->mobile_number);
        } catch (\Exception $e) {
            Log::error('Failed to resend purchase SMS: ' . $e->getMessage(), [
                'sms_record_id' => $id,
                'purchase_id' => $smsRecord->purchase_id,
                'exception' => $e,
            ]);

            return redirect()->back()
                ->with('error', 'An error occurred while resending SMS: ' . $e->getMessage());
        }
    }
}
