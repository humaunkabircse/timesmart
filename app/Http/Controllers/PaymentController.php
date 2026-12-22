<?php
namespace App\Http\Controllers;

use App\Models\Enrollment;
use App\Models\EnrollmentSubject;
use App\Models\Purchase;
use App\Models\SslcmzPayment;
use App\Models\Course;
use App\Models\SiteSetting;
use App\Models\User;
use App\Services\EcommercePurchasePayload;
use App\Services\SSLCommerzService;
use App\Services\SmsService;
use App\Support\PurchaseAnalytics;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Session;
use Inertia\Inertia;

class PaymentController extends Controller
{
    /**
     * Initialize SSLCommerz payment
     */
    public function initialize(Request $request)
    {
        $request->validate([
            'purchase_id' => 'required|exists:purchases,id',
        ]);

        $purchase = Purchase::findOrFail($request->purchase_id);
        $user     = Auth::user();

        // Verify purchase belongs to user (only for purchases with user_id)
        if ($purchase->user_id) {
            if (!$user || $purchase->user_id !== $user->id) {
                Log::warning('Unauthorized payment initialization attempt', [
                    'user_id'     => $user?->id,
                    'purchase_id' => $purchase->id,
                    'ip'          => $request->ip(),
                ]);
                return response()->json([
                    'success' => false,
                    'message' => 'Unauthorized access',
                ], 403);
            }
        }
        // For purchases without user_id (non-course purchases), allow payment initialization

        // Prevent re-initialization of completed purchases
        if ($purchase->payment_status === 'completed') {
            return response()->json([
                'success' => false,
                'message' => 'This purchase has already been paid.',
            ], 400);
        }

        // Prevent re-initialization if payment is already in progress (within last 2 minutes)
        // This prevents duplicate payment initializations
        if ($purchase->payment_status === 'pending' && $purchase->updated_at->isAfter(now()->subMinutes(2))) {
            // Check if there's already a payment URL generated recently
            // For now, we'll allow re-initialization but log it
            Log::info('Payment re-initialization attempt', [
                'purchase_id' => $purchase->id,
                'user_id'     => $user->id,
            ]);
        }

        // Validate purchase amount
        if ($purchase->total <= 0) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid purchase amount.',
            ], 400);
        }

        // Use SSLCommerzService to initialize payment
        // For non-course purchases, user might be null, so pass purchase's user or null
        $paymentUser = $purchase->user ?? $user;
        $sslCommerzService = new SSLCommerzService();
        $result = $sslCommerzService->initializePayment($purchase, $paymentUser);

        return response()->json($result, $result['success'] ? 200 : 400);
    }

    /**
     * Handle payment success
     */
    public function success(Request $request)
    {
        // Handle both GET and POST requests from SSLCommerz
        $tranId = $request->input('tran_id') ?? $request->get('tran_id');
        $status = $request->input('status') ?? $request->get('status');
        $valId = $request->input('val_id') ?? $request->get('val_id');

        Log::info('Payment success callback', [
            'tran_id' => $tranId,
            'status' => $status,
            'val_id' => $valId,
            'all_params' => $request->all(),
        ]);

        if ($status === 'VALID' && $tranId) {
            $purchase = $this->findPurchaseByTransactionId($tranId);
            
            if (!$purchase) {
                Log::error('Purchase not found', ['tran_id' => $tranId]);
                return redirect()->route('payment.fail-page')->with('error', 'Purchase not found');
            }

            // Prevent duplicate processing - check if already completed
            if ($purchase->payment_status === 'completed') {
                Log::info('Payment success: Already processed', ['tran_id' => $tranId]);
                
                // Check if purchase has only print copy handnotes
                $isPrintOnlyPurchase = $this->isPrintOnlyPurchase($purchase);
                
                // Ensure user is logged in for course purchases
                if (!Auth::check() && $purchase->user_id) {
                    $user = $purchase->user;
                    if ($user) {
                        Auth::login($user);
                        $request->session()->regenerate();
                    }
                }
                
                // Always redirect to success page with invoice download option
                return redirect()->route('payment.success-page', [
                    'purchase_id' => $purchase->id,
                    'print_only' => $isPrintOnlyPurchase
                ])->with('success', 'Payment already processed. Your invoice is available for download.');
            }

            // Update payment record with callback data
            $this->updatePaymentRecord($purchase, $tranId, $request->all(), 'success');
            
            // Verify payment with SSLCommerz - round amount to 2 decimal places
            // For split payments, use the actual amount sent (from payment record), not the full purchase total
            $sslCommerzService = new SSLCommerzService();
            $paymentRecord = \App\Models\SslcmzPayment::where('purchase_id', $purchase->id)
                ->where('transaction_id', $tranId)
                ->first();
            
            // Use the amount from payment record if available (for split payments), otherwise use purchase total
            $purchaseAmount = $paymentRecord && $paymentRecord->amount 
                ? round((float) $paymentRecord->amount, 2) 
                : round((float) $purchase->total, 2);
            
            if ($sslCommerzService->verifyPayment($tranId, $purchaseAmount)) {
                // Use database transaction to prevent race conditions
                $wasNewlyCompleted = false;
                $smsClaimed = false;
                DB::transaction(function () use (&$purchase, &$wasNewlyCompleted, &$smsClaimed, $tranId, $request, $paymentRecord) {
                    // Lock the purchase row so success/IPN cannot both mark newly completed
                    $purchase = Purchase::whereKey($purchase->id)->lockForUpdate()->first();
                    if (!$purchase) {
                        return;
                    }

                    // Load purchase items with books to check for COD books
                    $purchase->load('purchaseItems.book');
                    
                    if ($purchase->payment_status !== 'completed') {
                        $updateData = [
                            'payment_status' => 'completed',
                        ];

                        // Claim product SMS under the same lock (only one callback may send)
                        if ($purchase->sms_sent_at === null) {
                            $updateData['sms_sent_at'] = now();
                            $smsClaimed = true;
                        }

                        // For split payments with COD books, keep order status as pending
                        $isSplitPayment = $purchase->payment_method === 'split';
                        $hasCodBooks = false;

                        if ($isSplitPayment) {
                            $actualPaidAmount = round((float) ($request->input('amount') ?? $paymentRecord?->amount ?? 0), 2);
                            $fullPurchaseTotal = round((float) $purchase->total, 2);
                            $hasPhysicalBooks = $purchase->hasBooks();

                            // If paid amount equals or exceeds full purchase total, user paid everything online
                            if ($actualPaidAmount >= $fullPurchaseTotal && $hasPhysicalBooks) {
                                $updateData['payment_method'] = 'sslcommerz';
                                $isSplitPayment = false;
                                $hasCodBooks = false;
                                $purchase->clearCodFlags();

                                Log::info('Split payment converted to full online payment', [
                                    'purchase_id' => $purchase->id,
                                    'paid_amount' => $actualPaidAmount,
                                    'full_total' => $fullPurchaseTotal,
                                ]);
                            } elseif ($hasPhysicalBooks) {
                                // Subject payment succeeded — mark books as COD for delivery
                                $purchase->markPhysicalBooksAsCod();
                                $hasCodBooks = true;
                            }
                        }
                        
                        // Check if purchase has physical products (books)
                        // For book purchases, keep status as 'pending' so it can be updated to 'processing' 
                        // when courier slip is downloaded, then to 'shipped'/'completed' by admin
                        $hasPhysicalProducts = $purchase->has_physical_product || $purchase->hasBooks();
                        
                        // Only set status to completed if:
                        // 1. It's not a split payment with COD books, AND
                        // 2. It doesn't have physical products (books)
                        // For book purchases, status should remain 'pending' even after online payment
                        if ((!$isSplitPayment || !$hasCodBooks) && !$hasPhysicalProducts) {
                            $updateData['status'] = 'completed';
                        } else {
                            // For split payments with COD books OR purchases with physical products (books),
                            // keep status as pending
                            // Don't update status, let it remain as it was (should be 'pending')
                        }

                        // Set shipping_status to pending for handnote purchases with print_copy
                        if ($purchase->item_type === 'handnote' || $purchase->item_type === 'mixed') {
                            $hasPrintCopy = false;
                            if ($purchase->items && is_array($purchase->items)) {
                                foreach ($purchase->items as $item) {
                                    if (isset($item['metadata']['book_type']) && $item['metadata']['book_type'] === 'print_copy') {
                                        $hasPrintCopy = true;
                                        break;
                                    }
                                }
                            }
                            if ($hasPrintCopy && !$purchase->shipping_status) {
                                $updateData['shipping_status'] = 'pending';
                            }
                        }

                        $purchase->update($updateData);

                        // Create enrollments for course purchases (only if user exists)
                        if ($purchase->user_id) {
                            $this->createEnrollments($purchase);
                        }
                        
                        // Handle service request payments
                        if ($purchase->item_type === 'service') {
                            $serviceRequest = \App\Models\ServiceRequest::where('purchase_id', $purchase->id)->first();
                            if ($serviceRequest) {
                                // Service request payment completed - status is already updated via purchase
                                Log::info('Service request payment completed', [
                                    'service_request_id' => $serviceRequest->id,
                                    'purchase_id' => $purchase->id,
                                ]);
                            }
                        }
                        
                        $wasNewlyCompleted = true;
                    }
                });

                // Send SMS after transaction completes (outside transaction to avoid rollback)
                // Only the callback that claimed sms_sent_at may send product SMS
                if ($smsClaimed) {
                    $this->sendPurchaseSms($purchase, true);
                }
                if ($wasNewlyCompleted) {
                    PurchaseAnalytics::dispatchMetaCapi($purchase->fresh(), $request);
                }

                // Check if purchase has only print copy handnotes
                $isPrintOnlyPurchase = $this->isPrintOnlyPurchase($purchase);
                
                // Ensure user is logged in for course purchases (session might be lost during payment gateway redirect)
                // Only login if user_id exists (course purchases)
                if (!Auth::check() && $purchase->user_id) {
                    $user = $purchase->user;
                    if ($user) {
                        Auth::login($user);
                        $request->session()->regenerate();
                    }
                }

                // Always redirect to success page with invoice download option for all successful purchases
                return redirect()->route('payment.success-page', [
                    'purchase_id' => $purchase->id,
                    'print_only' => $isPrintOnlyPurchase
                ])->with('success', 'Payment successful! Your invoice is available for download.');
            } else {
                Log::warning('Payment success: Verification failed', [
                    'tran_id' => $tranId,
                    'total'   => $purchase->total,
                ]);
            }
        }

        Log::warning('Payment verification failed', [
            'tran_id' => $tranId,
            'status'  => $status,
            'ip'      => $request->ip(),
        ]);

        return redirect()->route('payment.fail-page')->with('error', 'Payment verification failed');
    }

    /**
     * Handle payment failure
     */
    public function fail(Request $request)
    {
        // Handle both GET and POST requests from SSLCommerz
        $tranId = $request->input('tran_id') ?? $request->get('tran_id');
        
        Log::info('Payment fail callback', [
            'tran_id' => $tranId,
            'all_params' => $request->all(),
        ]);
        
        if ($tranId) {
            $purchase = $this->findPurchaseByTransactionId($tranId);
            if ($purchase) {
                // Update payment record
                $this->updatePaymentRecord($purchase, $tranId, $request->all(), 'failed');
                
                // Only update if not already completed (prevent overwriting successful payments)
                if ($purchase->payment_status !== 'completed') {
                    DB::transaction(function () use ($purchase, $tranId) {
                        $purchase->refresh();
                        if ($purchase->payment_status !== 'completed') {
                            $purchase->update([
                                'payment_status' => 'failed',
                                'status'         => 'failed',
                            ]);

                            // Update payment record status
                            SslcmzPayment::where('purchase_id', $purchase->id)
                                ->where('transaction_id', $tranId)
                                ->update([
                                    'status' => 'failed',
                                    'sslcmz_status' => 'FAILED',
                                ]);

                            $purchase->clearCodFlags();
                            $purchase->cancelPendingEnrollments('failed');
                        }
                    });
                }
            }
        }

        return redirect()->route('payment.fail-page')->with('error', 'Payment failed');
    }

    /**
     * Handle payment cancellation
     */
    public function cancel(Request $request)
    {
        // Handle both GET and POST requests from SSLCommerz
        $tranId = $request->input('tran_id') ?? $request->get('tran_id');
        
        Log::info('Payment cancel callback', [
            'tran_id' => $tranId,
            'all_params' => $request->all(),
        ]);
        
        if ($tranId) {
            $purchase = $this->findPurchaseByTransactionId($tranId);
            if ($purchase) {
                // Update payment record
                $this->updatePaymentRecord($purchase, $tranId, $request->all(), 'cancelled');
                
                // Only update if not already completed (prevent overwriting successful payments)
                if ($purchase->payment_status !== 'completed') {
                    DB::transaction(function () use ($purchase, $tranId) {
                        $purchase->refresh();
                        if ($purchase->payment_status !== 'completed') {
                            $purchase->update([
                                'payment_status' => 'cancelled',
                                'status'         => 'cancelled',
                            ]);

                            // Update payment record status
                            SslcmzPayment::where('purchase_id', $purchase->id)
                                ->where('transaction_id', $tranId)
                                ->update([
                                    'status' => 'cancelled',
                                    'sslcmz_status' => 'CANCELLED',
                                ]);

                            $purchase->clearCodFlags();
                            $purchase->cancelPendingEnrollments('failed');
                        }
                    });
                }
            }
        }

        return redirect()->route('payment.cancel-page')->with('error', 'Payment cancelled');
    }

    /**
     * Handle IPN (Instant Payment Notification)
     */
    public function ipn(Request $request)
    {
        // Validate input
        $request->validate([
            'tran_id' => 'required|string|max:255',
            'status'  => 'nullable|string|max:50',
            'amount'  => 'nullable|numeric|min:0',
        ]);

        $tranId = $request->get('tran_id');
        $status = $request->get('status');
        $amount = $request->get('amount');

        // Log IPN request for security monitoring
        Log::info('IPN received', [
            'tran_id'    => $tranId,
            'status'     => $status,
            'ip'         => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);

        if ($status === 'VALID' && $amount) {
            // Use lockForUpdate for IPN to prevent race conditions
            $purchase = Purchase::where('invoice_number', $tranId)->lockForUpdate()->first();
            
            // Fallback: If not found and transaction ID matches new format, extract purchase ID
            if (!$purchase && preg_match('/^P(\d{6})/', $tranId, $matches)) {
                $extractedPurchaseId = (int) ltrim($matches[1], '0');
                if ($extractedPurchaseId > 0) {
                    $purchase = Purchase::where('id', $extractedPurchaseId)->lockForUpdate()->first();
                    if ($purchase) {
                        // Update invoice_number to match transaction ID
                        $purchase->invoice_number = $tranId;
                        $purchase->save();
                        Log::info('IPN: Found purchase by extracted ID and updated invoice_number', [
                            'tran_id' => $tranId,
                            'purchase_id' => $purchase->id,
                        ]);
                    }
                }
            }

            if (!$purchase) {
                Log::warning('IPN for non-existent purchase', [
                    'tran_id' => $tranId,
                    'ip'      => $request->ip(),
                ]);
                return response('FAILED', 400);
            }

            // Update payment record with IPN data
            $this->updatePaymentRecord($purchase, $tranId, $request->all(), 'processing', true);
            
            // Prevent duplicate processing - check if already completed
            if ($purchase->payment_status === 'completed') {
                Log::info('IPN: Payment already processed', ['tran_id' => $tranId]);
                return response('SUCCESS', 200);
            }

            // Round amount to whole number
            $amount = round((float) $amount, 0);
            
            // For split payments, verify against the amount from payment record (what was actually sent)
            // Otherwise verify against the callback amount
            $sslCommerzService = new SSLCommerzService();
            $paymentRecord = \App\Models\SslcmzPayment::where('purchase_id', $purchase->id)
                ->where('transaction_id', $tranId)
                ->first();
            
            // Use the amount from payment record if available (for split payments), otherwise use callback amount
            $verificationAmount = $paymentRecord && $paymentRecord->amount 
                ? round((float) $paymentRecord->amount, 0) 
                : $amount;
            
            if ($sslCommerzService->verifyPayment($tranId, $verificationAmount)) {
                // Use database transaction to prevent race conditions
                $wasNewlyCompleted = false;
                $smsClaimed = false;
                DB::transaction(function () use (&$purchase, &$wasNewlyCompleted, &$smsClaimed, $tranId, $request, $paymentRecord, $amount) {
                    // Lock the purchase row so success/IPN cannot both mark newly completed
                    $purchase = Purchase::whereKey($purchase->id)->lockForUpdate()->first();
                    if (!$purchase) {
                        return;
                    }

                    // Load purchase items with books to check for COD books
                    $purchase->load('purchaseItems.book');
                    
                    if ($purchase->payment_status !== 'completed') {
                        // For split payments with COD books, keep order status as pending
                        $isSplitPayment = $purchase->payment_method === 'split';
                        $hasCodBooks = false;

                        if ($isSplitPayment) {
                            $actualPaidAmount = round((float) ($request->get('amount') ?? $amount ?? $paymentRecord?->amount ?? 0), 2);
                            $fullPurchaseTotal = round((float) $purchase->total, 2);
                            $hasPhysicalBooks = $purchase->hasBooks();

                            // If paid amount equals or exceeds full purchase total, user paid everything online
                            if ($actualPaidAmount >= $fullPurchaseTotal && $hasPhysicalBooks) {
                                $isSplitPayment = false;
                                $hasCodBooks = false;
                                $purchase->clearCodFlags();

                                Log::info('IPN: Split payment converted to full online payment', [
                                    'purchase_id' => $purchase->id,
                                    'paid_amount' => $actualPaidAmount,
                                    'full_total' => $fullPurchaseTotal,
                                ]);
                            } elseif ($hasPhysicalBooks) {
                                // Subject payment succeeded — mark books as COD for delivery
                                $purchase->markPhysicalBooksAsCod();
                                $hasCodBooks = true;
                            }
                        }
                        
                        // Check if purchase has physical products (books)
                        // For book purchases, keep status as 'pending' so it can be updated to 'processing' 
                        // when courier slip is downloaded, then to 'shipped'/'completed' by admin
                        $hasPhysicalProducts = $purchase->has_physical_product || $purchase->hasBooks();
                        
                        // Only set status to completed if:
                        // 1. It's not a split payment with COD books, AND
                        // 2. It doesn't have physical products (books)
                        // For book purchases, status should remain 'pending' even after online payment
                        $updateData = [
                            'payment_status' => 'completed',
                        ];

                        // Claim product SMS under the same lock (only one callback may send)
                        if ($purchase->sms_sent_at === null) {
                            $updateData['sms_sent_at'] = now();
                            $smsClaimed = true;
                        }
                        
                        // Update payment_method if it was converted from split to sslcommerz
                        if (!$isSplitPayment && $purchase->payment_method === 'split') {
                            $updateData['payment_method'] = 'sslcommerz';
                        }
                        
                        if ((!$isSplitPayment || !$hasCodBooks) && !$hasPhysicalProducts) {
                            $updateData['status'] = 'completed';
                        }
                        // For split payments with COD books OR purchases with physical products (books),
                        // don't update status (keep as pending)
                        
                        $purchase->update($updateData);
                        
                        // Update payment record status to success
                        SslcmzPayment::where('purchase_id', $purchase->id)
                            ->where('transaction_id', $tranId)
                            ->update([
                                'status' => 'success',
                                'sslcmz_status' => 'VALID',
                            ]);

                        // Create enrollments for course purchases (only if user exists)
                        if ($purchase->user_id) {
                            $this->createEnrollments($purchase);
                        }
                        $wasNewlyCompleted = true;
                    }
                });

                // Send SMS after transaction completes (outside transaction to avoid rollback)
                // Only the callback that claimed sms_sent_at may send product SMS
                if ($smsClaimed) {
                    $this->sendPurchaseSms($purchase, true);
                }
                if ($wasNewlyCompleted) {
                    PurchaseAnalytics::dispatchMetaCapi($purchase->fresh(), $request);
                }

                return response('SUCCESS', 200);
            } else {
                Log::warning('IPN: Payment verification failed', [
                    'tran_id' => $tranId,
                    'amount'  => $amount,
                ]);
            }
        }

        return response('FAILED', 400);
    }

    /**
     * Show success page
     */
    public function successPage(Request $request)
    {
        $purchaseId = $request->get('purchase_id');
        $isPrintOnly = $request->get('print_only', false);
        $purchase = null;
        $showLoginButton = false;
        $userPhone = null;
        
        // Get purchase details for invoice download
        if ($purchaseId) {
            $purchase = Purchase::find($purchaseId);
        }
        
        // If purchase exists, check if we need to show login button
        if ($purchase && $purchase->user_id) {
            // Check if user is authenticated
            if (!Auth::check()) {
                // User account exists but user is not logged in - show login button
                $showLoginButton = true;
                $userPhone = $purchase->billing_phone ?? $purchase->user->phone ?? null;
            } elseif (Auth::id() !== $purchase->user_id) {
                // Different user is logged in - show login button
                $showLoginButton = true;
                $userPhone = $purchase->billing_phone ?? $purchase->user->phone ?? null;
            }
        }
        
        // If purchase exists, show success page with invoice download option
        if ($purchase) {
            $ecommercePayload = app(EcommercePurchasePayload::class)->build($purchase);

            return Inertia::render('Payment/Success', [
                'purchase' => [
                    'id' => $purchase->id,
                    'invoice_number' => $purchase->invoice_number,
                    'payment_method' => $purchase->payment_method,
                    'user_id' => $purchase->user_id,
                ],
                'isPrintOnly' => $request->boolean('print_only') || (bool) $isPrintOnly,
                'invoiceViewUrl' => route('invoice.view', $purchase->id),
                'invoiceDownloadUrl' => route('invoice.download', $purchase->id),
                'showLoginButton' => $showLoginButton,
                'userPhone' => $userPhone,
                'ecommercePayload' => $ecommercePayload,
            ]);
        }

        return Inertia::render('Payment/Success', [
            'purchase' => null,
            'isPrintOnly' => $request->boolean('print_only'),
            'invoiceViewUrl' => null,
            'invoiceDownloadUrl' => null,
            'showLoginButton' => false,
            'userPhone' => null,
            'ecommercePayload' => null,
        ]);
    }
    
    /**
     * Find purchase by transaction ID with fallback logic
     * Handles both old invoice_number format and new transaction ID format
     */
    private function findPurchaseByTransactionId(string $tranId): ?Purchase
    {
        // First, try to find by payment record (most reliable - transaction ID is stored here)
        $payment = SslcmzPayment::where('transaction_id', $tranId)->first();
        if ($payment) {
            return $payment->purchase;
        }
        
        // Fallback 1: Try to find by invoice_number (for backward compatibility)
        $purchase = Purchase::where('invoice_number', $tranId)->first();
        if ($purchase) {
            return $purchase;
        }
        
        // Fallback 2: If transaction ID matches new format (P{6-digit-id}...), extract purchase ID
        if (preg_match('/^P(\d{6})/', $tranId, $matches)) {
            $extractedPurchaseId = (int) ltrim($matches[1], '0'); // Remove leading zeros
            if ($extractedPurchaseId > 0) {
                $purchase = Purchase::find($extractedPurchaseId);
                if ($purchase) {
                    // Create payment record for tracking (if doesn't exist)
                    SslcmzPayment::firstOrCreate(
                        [
                            'purchase_id' => $purchase->id,
                            'transaction_id' => $tranId,
                        ],
                        [
                            'amount' => $purchase->total,
                            'currency' => 'BDT',
                            'status' => 'pending',
                        ]
                    );
                    Log::info('Found purchase by extracted ID and created payment record', [
                        'tran_id' => $tranId,
                        'purchase_id' => $purchase->id,
                    ]);
                    return $purchase;
                }
            }
        }
        
        return null;
    }

    /**
     * Update payment record with callback data
     */
    private function updatePaymentRecord(Purchase $purchase, string $tranId, array $callbackData, string $status, bool $isIpn = false): void
    {
        try {
            $updateData = [
                'status' => $status,
                'callback_data' => $callbackData,
                'ip_address' => request()->ip(),
            ];
            
            // Extract SSLCommerz response data
            if (isset($callbackData['status'])) {
                $updateData['sslcmz_status'] = $callbackData['status'];
            }
            
            if (isset($callbackData['val_id'])) {
                $updateData['val_id'] = $callbackData['val_id'];
            }
            
            if (isset($callbackData['amount'])) {
                $updateData['amount'] = (float) $callbackData['amount'];
            }
            
            if (isset($callbackData['currency'])) {
                $updateData['currency'] = $callbackData['currency'];
            }
            
            if (isset($callbackData['failedreason'])) {
                $updateData['sslcmz_message'] = $callbackData['failedreason'];
                $updateData['error_message'] = $callbackData['failedreason'];
            }
            
            // Store full response
            $updateData['sslcmz_response'] = $callbackData;
            
            // Extract card/payment details if available
            if (isset($callbackData['card_type'])) {
                $updateData['card_type'] = $callbackData['card_type'];
            }
            if (isset($callbackData['card_no'])) {
                $updateData['card_no'] = $callbackData['card_no'];
            }
            if (isset($callbackData['bank_tran_id'])) {
                $updateData['bank_tran_id'] = $callbackData['bank_tran_id'];
            }
            if (isset($callbackData['card_issuer'])) {
                $updateData['card_issuer'] = $callbackData['card_issuer'];
            }
            if (isset($callbackData['card_brand'])) {
                $updateData['card_brand'] = $callbackData['card_brand'];
            }
            if (isset($callbackData['store_amount'])) {
                $updateData['store_amount'] = $callbackData['store_amount'];
            }
            if (isset($callbackData['currency_type'])) {
                $updateData['currency_type'] = $callbackData['currency_type'];
            }
            if (isset($callbackData['currency_amount'])) {
                $updateData['currency_amount'] = $callbackData['currency_amount'];
            }
            if (isset($callbackData['currency_rate'])) {
                $updateData['currency_rate'] = $callbackData['currency_rate'];
            }
            if (isset($callbackData['risk_level'])) {
                $updateData['risk_level'] = $callbackData['risk_level'];
            }
            if (isset($callbackData['risk_title'])) {
                $updateData['risk_title'] = $callbackData['risk_title'];
            }
            if (isset($callbackData['verify_sign'])) {
                $updateData['verify_sign'] = $callbackData['verify_sign'];
            }
            if (isset($callbackData['verify_sign_sha2'])) {
                $updateData['verify_sign_sha2'] = $callbackData['verify_sign_sha2'];
            }
            if (isset($callbackData['verify_key'])) {
                $updateData['verify_key'] = $callbackData['verify_key'];
            }
            if (isset($callbackData['tran_date'])) {
                try {
                    $updateData['tran_date'] = \Carbon\Carbon::parse($callbackData['tran_date']);
                } catch (\Exception $e) {
                    // Ignore date parsing errors
                }
            }
            
            SslcmzPayment::updateOrCreate(
                [
                    'purchase_id' => $purchase->id,
                    'transaction_id' => $tranId,
                ],
                $updateData
            );
        } catch (\Exception $e) {
            Log::error('Failed to update payment record', [
                'purchase_id' => $purchase->id,
                'tran_id' => $tranId,
                'error' => $e->getMessage(),
            ]);
        }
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
     * Show fail page
     */
    public function failPage()
    {
        return view('payment.fail');
    }

    /**
     * Show cancel page
     */
    public function cancelPage()
    {
        return view('payment.cancel');
    }

    /**
     * Create enrollments for course purchases
     */
    private function createEnrollments(Purchase $purchase)
    {
        try {
            // First, update any existing enrollments linked to this purchase
            // This ensures enrollments created during checkout are activated when payment succeeds
            $existingEnrollments = Enrollment::where('purchase_id', $purchase->id)
                ->where('admission_status', '!=', 'active')
                ->get();
            
            if ($existingEnrollments->isNotEmpty()) {
                foreach ($existingEnrollments as $existingEnrollment) {
                    $existingEnrollment->update([
                        'admission_status' => 'active',
                        'payment_status' => 'completed',
                        'status' => 'active',
                    ]);
                    
                    Log::info('Existing enrollment activated after payment', [
                        'enrollment_id' => $existingEnrollment->id,
                        'purchase_id' => $purchase->id,
                        'course_id' => $existingEnrollment->course_id,
                        'batch_id' => $existingEnrollment->batch_id,
                    ]);
                }
            }
            
            // Also check for enrollments with payment_pending status for this user that might be linked to course items
            // This handles cases where enrollment was created but purchase_id wasn't set yet
            if (in_array($purchase->item_type, ['course', 'mixed'])) {
                $items = $purchase->items ?? [];
                foreach ($items as $item) {
                    $itemType = $item['type'] ?? $item['item_type'] ?? null;
                    $courseId = $item['id'] ?? $item['item_id'] ?? null;
                    
                    if ($itemType === 'course' && $courseId) {
                        $course = \App\Models\Course::find($courseId);
                        if ($course) {
                            $batch = $course->activeBatches()->first();
                            if ($batch) {
                                $pendingEnrollment = Enrollment::where('user_id', $purchase->user_id)
                                    ->where('batch_id', $batch->id)
                                    ->where('admission_status', 'payment_pending')
                                    ->first();
                                
                                if ($pendingEnrollment) {
                                    $pendingEnrollment->update([
                                        'purchase_id' => $purchase->id,
                                        'admission_status' => 'active',
                                        'payment_status' => 'completed',
                                        'status' => 'active',
                                        'total_price' => $purchase->total,
                                    ]);
                                    
                                    Log::info('Pending enrollment activated and linked to purchase', [
                                        'enrollment_id' => $pendingEnrollment->id,
                                        'purchase_id' => $purchase->id,
                                        'course_id' => $courseId,
                                        'batch_id' => $batch->id,
                                    ]);
                                }
                            }
                        }
                    }
                }
            }

            // Only process course purchases
            if (! in_array($purchase->item_type, ['course', 'mixed'])) {
                Log::info('Enrollment skipped: Not a course purchase', [
                    'purchase_id' => $purchase->id,
                    'item_type' => $purchase->item_type,
                ]);
                return;
            }

            $items = $purchase->items ?? [];

            if (empty($items)) {
                Log::warning('Enrollment failed: Purchase has no items', [
                    'purchase_id' => $purchase->id,
                ]);
                return;
            }

            Log::info('Creating enrollments', [
                'purchase_id' => $purchase->id,
                'user_id' => $purchase->user_id,
                'item_type' => $purchase->item_type,
                'items_count' => count($items),
            ]);

            // Find the first item with enrollment data (metadata is usually only on first item)
            $enrollmentData = null;
            $firstItemWithData = null;
            foreach ($items as $itemIndex => $item) {
                $itemType = $item['item_type'] ?? $item['type'] ?? null;
                if (($itemType === 'course' || $itemType === 'course_subject') 
                    && isset($item['metadata']['_enrollment_data'])) {
                    $enrollmentData = $item['metadata']['_enrollment_data'];
                    $firstItemWithData = $itemIndex;
                    break;
                }
            }

            // Process enrollment if we found enrollment data
            if ($enrollmentData) {
                try {
                    $courseId         = $enrollmentData['course_id'] ?? null;
                    $batchId          = $enrollmentData['batch_id'] ?? null;
                    $selectedSubjects = $enrollmentData['selected_subjects'] ?? [];

                    if (!$courseId || !$batchId) {
                        Log::error('Enrollment failed: Missing course_id or batch_id', [
                            'purchase_id' => $purchase->id,
                            'enrollment_data' => $enrollmentData,
                        ]);
                    } else {
                        // Check if enrollment already exists (unique constraint on user_id + batch_id)
                        $existingEnrollment = Enrollment::where('user_id', $purchase->user_id)
                            ->where('batch_id', $batchId)
                            ->first();

                        if ($existingEnrollment) {
                            // Update existing enrollment
                            $existingEnrollment->update([
                                'purchase_id'     => $purchase->id,
                                'total_price'     => $purchase->total,
                                'status'          => 'active',
                                'admission_status' => 'active',
                                'payment_status'  => 'completed',
                            ]);
                            $enrollment = $existingEnrollment;
                            
                            Log::info('Enrollment updated (existing enrollment found)', [
                                'enrollment_id' => $enrollment->id,
                                'purchase_id' => $purchase->id,
                                'course_id' => $courseId,
                                'batch_id' => $batchId,
                            ]);
                        } else {
                            // Create new enrollment
                            $enrollment = Enrollment::create([
                                'user_id'         => $purchase->user_id,
                                'course_id'       => $courseId,
                                'batch_id'        => $batchId,
                                'purchase_id'     => $purchase->id,
                                'total_price'     => $purchase->total,
                                'status'          => 'active',
                                'admission_status' => 'active',
                                'payment_status'  => 'completed',
                                'enrolled_at'     => now(),
                            ]);

                            // Increment course students count
                            $course = \App\Models\Course::find($courseId);
                            if ($course) {
                                $course->increment('students');
                            }

                            Log::info('Enrollment created successfully', [
                                'enrollment_id' => $enrollment->id,
                                'purchase_id' => $purchase->id,
                                'course_id' => $courseId,
                                'batch_id' => $batchId,
                            ]);
                        }

                        // Create enrollment subjects if course has subjects
                        if (! empty($selectedSubjects)) {
                            foreach ($selectedSubjects as $subjectData) {
                                $subjectId = $subjectData['subject_id'] ?? null;
                                if ($subjectId) {
                                    // Check if enrollment subject already exists
                                    $existingSubject = EnrollmentSubject::where('enrollment_id', $enrollment->id)
                                        ->where('subject_id', $subjectId)
                                        ->first();
                                    
                                    if (!$existingSubject) {
                                        EnrollmentSubject::create([
                                            'enrollment_id'         => $enrollment->id,
                                            'subject_id'            => $subjectId,
                                            'selected_book_version' => $this->normalizeBookVersion($subjectData['book_version'] ?? null),
                                            'price_paid'            => ($subjectData['subject_price'] ?? 0) + ($subjectData['book_price'] ?? 0),
                                        ]);
                                    }
                                }
                            }
                        }
                    }
                } catch (\Exception $e) {
                    Log::error('Error creating enrollment', [
                        'purchase_id' => $purchase->id,
                        'error' => $e->getMessage(),
                        'trace' => $e->getTraceAsString(),
                    ]);
                }
            }

            // Also handle simple course enrollments (fallback for items without metadata)
            if (!$enrollmentData) {
                foreach ($items as $itemIndex => $item) {
                    try {
                        // Check if this is a course item without enrollment metadata
                        // Handle both item formats: 'type'/'id' (from CheckoutController) and 'item_type'/'item_id' (legacy)
                        $itemType = $item['item_type'] ?? $item['type'] ?? null;
                        $courseId = $item['item_id'] ?? $item['id'] ?? null;
                        
                        if ($itemType === 'course' && $courseId) {
                            // Simple course enrollment (no subjects)
                            $course   = \App\Models\Course::find($courseId);

                            if ($course) {
                                $batch = $course->activeBatches()->first();

                                if ($batch) {
                                    // Check if enrollment already exists
                                    $existingEnrollment = Enrollment::where('user_id', $purchase->user_id)
                                        ->where('batch_id', $batch->id)
                                        ->first();

                                    if (! $existingEnrollment) {
                                        $enrollment = Enrollment::create([
                                            'user_id'         => $purchase->user_id,
                                            'course_id'       => $courseId,
                                            'batch_id'        => $batch->id,
                                            'purchase_id'     => $purchase->id,
                                            'total_price'     => $purchase->total,
                                            'status'          => 'active',
                                            'admission_status' => 'active',
                                            'payment_status'  => 'completed',
                                            'enrolled_at'     => now(),
                                        ]);

                                        // Increment course students count
                                        $course->increment('students');

                                        Log::info('Simple course enrollment created', [
                                            'enrollment_id' => $enrollment->id,
                                            'purchase_id' => $purchase->id,
                                            'course_id' => $courseId,
                                            'batch_id' => $batch->id,
                                        ]);
                                    } else {
                                        // Update existing enrollment
                                        $existingEnrollment->update([
                                            'purchase_id'     => $purchase->id,
                                            'total_price'     => $purchase->total,
                                            'status'          => 'active',
                                            'admission_status' => 'active',
                                            'payment_status'  => 'completed',
                                        ]);
                                        
                                        Log::info('Enrollment updated (existing enrollment found)', [
                                            'purchase_id' => $purchase->id,
                                            'course_id' => $courseId,
                                            'batch_id' => $batch->id,
                                            'existing_enrollment_id' => $existingEnrollment->id,
                                        ]);
                                    }
                                } else {
                                    Log::warning('Enrollment failed: No active batch found for course', [
                                        'purchase_id' => $purchase->id,
                                        'course_id' => $courseId,
                                    ]);
                                }
                            } else {
                                Log::warning('Enrollment failed: Course not found', [
                                    'purchase_id' => $purchase->id,
                                    'course_id' => $courseId,
                                ]);
                            }
                        }
                    } catch (\Exception $e) {
                        Log::error('Error creating enrollment for item', [
                            'purchase_id' => $purchase->id,
                            'item_index' => $itemIndex,
                            'error' => $e->getMessage(),
                            'trace' => $e->getTraceAsString(),
                        ]);
                        // Continue with next item instead of failing completely
                    }
                }
            }
        } catch (\Exception $e) {
            Log::error('Critical error in createEnrollments', [
                'purchase_id' => $purchase->id,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);
            // Don't throw - we don't want to rollback the payment completion
        }
    }

    /**
     * Send SMS notification after successful purchase
     * - Courses and soft copy handnotes: Send ID/password
     * - Print copy handnotes: Send confirmation with invoice number and subtotal
     */
    public function sendPurchaseSms(Purchase $purchase, bool $force = false)
    {
        try {
            $smsEnabledValue = SiteSetting::getValue('sms_enabled', '0');
            Log::info('sendPurchaseSms called', [
                'purchase_id' => $purchase->id,
                'item_type' => $purchase->item_type,
                'user_id' => $purchase->user_id,
                'force' => $force,
                'sms_enabled_setting' => $smsEnabledValue,
                'sms_enabled_check' => ($smsEnabledValue == '1') ? 'YES' : 'NO',
            ]);

            // Atomic claim: only one non-forced send may proceed per purchase
            if (!$force) {
                $claimed = Purchase::whereKey($purchase->id)
                    ->whereNull('sms_sent_at')
                    ->update(['sms_sent_at' => now()]);

                if ($claimed === 0) {
                    Log::info('Skipping SMS: already claimed for this purchase', [
                        'purchase_id' => $purchase->id,
                    ]);
                    return;
                }

                $purchase->sms_sent_at = now();
            } else {
                $purchase->forceFill(['sms_sent_at' => now()])->save();
            }

            $allowedItemTypes = [
                'course',
                'mixed',
                'handnote',
                'handnote-book',
                'soft-copy-handnote',
                'print-copy-handnote',
                'video_lecture',
                'video-lecture-version',
            ];
            if (!in_array($purchase->item_type, $allowedItemTypes, true)) {
                Log::info('Skipping SMS: Invalid item type', [
                    'purchase_id' => $purchase->id,
                    'item_type' => $purchase->item_type,
                ]);
                return;
            }

            $items = $purchase->items ?? [];
            $buckets = SmsService::classifyPurchaseItems(is_array($items) ? $items : []);

            if (empty($buckets)) {
                Log::info('Skipping SMS: No classifiable product items', [
                    'purchase_id' => $purchase->id,
                    'item_type' => $purchase->item_type,
                ]);
                return;
            }

            $phone = null;
            $user = null;

            if ($purchase->user_id) {
                $user = $purchase->user;
                if ($user && $user->phone) {
                    $phone = $user->phone;
                }
            }

            if (!$phone && $purchase->billing_phone) {
                $phone = $purchase->billing_phone;
            }

            if (!$phone) {
                Log::warning('Cannot send purchase SMS: No phone number available', [
                    'purchase_id' => $purchase->id,
                    'user_id' => $purchase->user_id,
                    'has_billing_phone' => !empty($purchase->billing_phone),
                ]);
                return;
            }

            $phone = preg_replace('/[^0-9+]/', '', $phone);

            if (!str_starts_with($phone, '880')) {
                $phone = ltrim($phone, '+0');
                if (!str_starts_with($phone, '880')) {
                    $phone = '880' . $phone;
                }
            }

            $displayPhone = preg_replace('/^88/', '', $phone);
            if ($displayPhone !== '' && !str_starts_with($displayPhone, '0')) {
                $displayPhone = '0' . $displayPhone;
            }

            $tempPassword = null;
            if ($user) {
                if (!empty($items)) {
                    $tempPassword = $items[0]['metadata']['_user_temp_password'] ?? null;
                }

                if (!$tempPassword) {
                    try {
                        $tempPassword = Session::get('user_temp_password_' . $user->id);
                    } catch (\Exception $e) {
                        // Session not available
                    }
                }

                if ($tempPassword) {
                    try {
                        Session::forget('user_temp_password_' . $user->id);
                    } catch (\Exception $e) {
                        // Session not available
                    }
                }
            }

            $amounts = $purchase->calculateSplitPaymentAmounts();
            $onlineAmount = $amounts['online'];
            $codDueAmount = $amounts['cod'];
            $personName = $user ? $user->name : ($purchase->billing_name ?? 'N/A');
            $templateKeys = SmsService::productTemplateKeys();
            $digitalKinds = [
                SmsService::KIND_COURSE,
                SmsService::KIND_SOFT_DOWNLOADABLE,
                SmsService::KIND_SOFT_NON_DOWNLOADABLE,
                SmsService::KIND_VIDEO,
            ];

            foreach ($buckets as $kind => $kindItems) {
                $includeCredentials = $user
                    && $tempPassword
                    && in_array($kind, $digitalKinds, true);

                $extraVars = [
                    'items_short' => SmsService::buildItemsShort($kindItems),
                    'items_count' => (string) count($kindItems),
                ];

                if ($kind === SmsService::KIND_VIDEO) {
                    $videoLink = SmsService::buildVideoLinks($kindItems);
                    $extraVars['video_link'] = $videoLink;
                    $extraVars['drive_link'] = $videoLink;
                }

                $sent = SmsService::sendOrderSmsFromTemplate(
                    $templateKeys[$kind] ?? SmsService::TEMPLATE_ORDER,
                    $phone,
                    $onlineAmount,
                    $purchase->payment_method,
                    $includeCredentials ? $displayPhone : null,
                    $includeCredentials ? $tempPassword : null,
                    $codDueAmount,
                    $purchase->id,
                    $personName,
                    $extraVars
                );

                Log::info('Product-kind purchase SMS processed', [
                    'purchase_id' => $purchase->id,
                    'kind' => $kind,
                    'items_count' => count($kindItems),
                    'sent' => $sent,
                    'with_credentials' => $includeCredentials,
                ]);
            }
        } catch (\Exception $e) {
            Log::error('Error sending purchase SMS: ' . $e->getMessage(), [
                'purchase_id' => $purchase->id,
                'user_id' => $purchase->user_id,
                'exception' => $e,
            ]);
        }
    }

    /**
     * Normalize book version value to match database enum values
     * 
     * @param string|null $bookVersion
     * @return string|null
     */
    private function normalizeBookVersion(?string $bookVersion): ?string
    {
        if (empty($bookVersion)) {
            return null;
        }

        // Convert to lowercase and replace spaces with underscores
        $normalized = strtolower(str_replace(' ', '_', trim($bookVersion)));

        // Map common variations to correct enum values
        $mapping = [
            'bangla_book' => 'bangla_book',
            'english_book' => 'english_book',
            'no_book' => 'no_book',
            'bangla' => 'bangla_book',
            'english' => 'english_book',
            'no' => null,
        ];

        // Check if it's already a valid enum value
        if (in_array($normalized, ['bangla_book', 'english_book', 'no_book'])) {
            return $normalized === 'no_book' ? null : $normalized;
        }

        // Check mapping
        if (isset($mapping[$normalized])) {
            $result = $mapping[$normalized];
            return $result === null ? null : $result;
        }

        // Try to detect from partial matches
        if (stripos($normalized, 'bangla') !== false) {
            return 'bangla_book';
        }
        if (stripos($normalized, 'english') !== false) {
            return 'english_book';
        }

        // If we can't determine, return null (no book selected)
        return null;
    }
}
