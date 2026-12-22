<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SslcmzPayment;
use App\Models\Purchase;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;

class SslcmzPaymentController extends Controller implements HasMiddleware
{
    public static function middleware(): array
    {
        return [
            new Middleware('permission:view logs', only: ['index', 'show', 'datatable']),
        ];
    }
    /**
     * Display a listing of SSLCommerz payments
     */
    public function index()
    {
        return view('admin.sslcmz-payments.index');
    }

    /**
     * Get payments data for DataTables
     */
    public function datatable(Request $request)
    {
        $draw = $request->get('draw');
        $start = $request->get('start', 0);
        $length = $request->get('length', 10);
        $search = $request->get('search')['value'] ?? '';

        // Handle ordering
        $orderColumn = $request->get('order')[0]['column'] ?? 0;
        $orderDir = $request->get('order')[0]['dir'] ?? 'desc';

        $query = SslcmzPayment::with('purchase.user');

        // Apply filters
        if ($request->has('filter_status') && $request->filter_status) {
            $query->where('status', $request->filter_status);
        }

        if ($request->has('filter_sslcmz_status') && $request->filter_sslcmz_status) {
            $query->where('sslcmz_status', $request->filter_sslcmz_status);
        }

        if ($request->has('filter_date_from') && $request->filter_date_from) {
            $query->whereDate('created_at', '>=', $request->filter_date_from);
        }

        if ($request->has('filter_date_to') && $request->filter_date_to) {
            $query->whereDate('created_at', '<=', $request->filter_date_to);
        }

        if ($request->has('filter_amount_min') && $request->filter_amount_min !== null && $request->filter_amount_min !== '') {
            $query->where('amount', '>=', $request->filter_amount_min);
        }

        if ($request->has('filter_amount_max') && $request->filter_amount_max !== null && $request->filter_amount_max !== '') {
            $query->where('amount', '<=', $request->filter_amount_max);
        }

        // Apply search
        if (!empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->where('transaction_id', 'like', "%{$search}%")
                    ->orWhere('val_id', 'like', "%{$search}%")
                    ->orWhere('bank_tran_id', 'like', "%{$search}%")
                    ->orWhere('card_no', 'like', "%{$search}%")
                    ->orWhere('sslcmz_message', 'like', "%{$search}%")
                    ->orWhereHas('purchase', function ($purchaseQuery) use ($search) {
                        $purchaseQuery->where('invoice_number', 'like', "%{$search}%")
                            ->orWhere('item_title', 'like', "%{$search}%")
                            ->orWhereHas('user', function ($userQuery) use ($search) {
                                $userQuery->where('name', 'like', "%{$search}%")
                                    ->orWhere('email', 'like', "%{$search}%")
                                    ->orWhere('phone', 'like', "%{$search}%");
                            });
                    });
            });
        }

        // Get total count
        $recordsTotal = SslcmzPayment::count();
        $recordsFiltered = $query->count();

        // Apply ordering
        $columns = ['id', 'transaction_id', 'amount', 'status', 'sslcmz_status', 'created_at'];
        $orderColumnName = $columns[$orderColumn] ?? 'created_at';
        $query->orderBy($orderColumnName, $orderDir);

        // Get paginated results
        $payments = $query->skip($start)->take($length)->get();

        // Format data for DataTables
        $data = $payments->map(function (\App\Models\SslcmzPayment $payment) {
            return $this->formatPaymentData($payment);
        });

        return response()->json([
            'draw' => intval($draw),
            'recordsTotal' => $recordsTotal,
            'recordsFiltered' => $recordsFiltered,
            'data' => $data,
        ]);
    }

    /**
     * Format payment data for DataTables
     */
    private function formatPaymentData(SslcmzPayment $payment)
    {
        $purchase = $payment->purchase;
        $user = $purchase->user ?? null;

        return [
            'id' => $payment->id,
            'transaction_id' => $payment->transaction_id,
            'purchase_id' => $purchase->id ?? 'N/A',
            'invoice_number' => $purchase->invoice_number ?? 'N/A',
            'user_name' => $user ? $user->name : 'N/A',
            'user_email' => $user ? $user->email : 'N/A',
            'user_phone' => $user ? $user->phone : 'N/A',
            'amount' => number_format((float) $payment->amount, 2),
            'currency' => $payment->currency,
            'status' => $payment->status,
            'status_badge' => $this->getStatusBadge($payment->status),
            'sslcmz_status' => $payment->sslcmz_status ?? 'N/A',
            'sslcmz_status_badge' => $this->getSslcmzStatusBadge($payment->sslcmz_status),
            'card_type' => $payment->card_type ?? 'N/A',
            'card_issuer' => $payment->card_issuer ?? 'N/A',
            'bank_tran_id' => $payment->bank_tran_id ?? 'N/A',
            'val_id' => $payment->val_id ?? 'N/A',
            'tran_date' => $payment->tran_date ? $payment->tran_date->format('Y-m-d H:i:s') : 'N/A',
            'created_at' => $payment->created_at->format('Y-m-d H:i:s'),
            'sslcmz_message' => $payment->sslcmz_message ?? 'N/A',
            'actions' => view('admin.sslcmz-payments.partials.actions', ['payment' => $payment])->render(),
        ];
    }

    /**
     * Show payment details
     */
    public function show($id)
    {
        $payment = SslcmzPayment::with('purchase.user')->findOrFail($id);
        return view('admin.sslcmz-payments.show', compact('payment'));
    }

    /**
     * Get status badge HTML
     */
    private function getStatusBadge($status)
    {
        $badges = [
            'pending' => '<span class="badge bg-warning">Pending</span>',
            'success' => '<span class="badge bg-success">Success</span>',
            'failed' => '<span class="badge bg-danger">Failed</span>',
            'cancelled' => '<span class="badge bg-secondary">Cancelled</span>',
            'processing' => '<span class="badge bg-info">Processing</span>',
        ];

        return $badges[$status] ?? '<span class="badge bg-secondary">' . ucfirst($status) . '</span>';
    }

    /**
     * Get SSLCommerz status badge HTML
     */
    private function getSslcmzStatusBadge($status)
    {
        if (!$status || $status === 'N/A') {
            return '<span class="badge bg-secondary">N/A</span>';
        }

        $badges = [
            'VALID' => '<span class="badge bg-success">VALID</span>',
            'VALIDATED' => '<span class="badge bg-success">VALIDATED</span>',
            'FAILED' => '<span class="badge bg-danger">FAILED</span>',
            'CANCELLED' => '<span class="badge bg-secondary">CANCELLED</span>',
            'SUCCESS' => '<span class="badge bg-success">SUCCESS</span>',
        ];

        return $badges[$status] ?? '<span class="badge bg-info">' . $status . '</span>';
    }
}
