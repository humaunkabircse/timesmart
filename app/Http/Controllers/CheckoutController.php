<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\District;
use App\Models\Division;
use App\Models\Upazilla;
use App\Models\Thana;
use App\Models\Enrollment;
use App\Models\EnrollmentSubject;
use App\Models\Handnote;
use App\Models\HandnoteBookVersion;
use App\Models\Purchase;
use App\Models\Subject;
use App\Models\SiteSetting;
use App\Models\User;
use App\Models\VideoLectureVersion;
use App\Support\HandnotePurchase;
use App\Support\PurchaseAnalytics;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Inertia\Inertia;

class CheckoutController extends Controller
{
    /**
     * Show the checkout page
     */
    public function show(Request $request)
    {
        $divisions = Division::active()->ordered()->get();

        // Get prefilled billing data if user is logged in
        $prefilledBilling = null;
        if (Auth::check()) {
            $user = Auth::user();

            // Get the last purchase with billing information
            $lastPurchase = $user->purchases()
                ->whereNotNull('billing_name')
                ->latest('purchased_at')
                ->first();

            if ($lastPurchase) {
                // Use last purchase billing info, with user info as fallback for missing fields
                $prefilledBilling = [
                    'name' => $lastPurchase->billing_name ?: $user->name,
                    'phone' => $lastPurchase->billing_phone ?: $user->phone,
                    'email' => $lastPurchase->billing_email ?: $user->email,
                    'company' => $lastPurchase->billing_company,
                    'country' => $lastPurchase->billing_country ?: 'Bangladesh',
                    'street' => $lastPurchase->billing_street ?: ($user->address ?? null),
                    'division_id' => $lastPurchase->billing_division_id,
                    'district_id' => $lastPurchase->billing_district_id,
                    'thana_id' => $lastPurchase->billing_thana_id,
                    'post' => $lastPurchase->billing_post,
                ];
            } else {
                // No previous purchase - use user's current information
                $prefilledBilling = [
                    'name' => $user->name,
                    'phone' => $user->phone,
                    'email' => $user->email,
                    'company' => null,
                    'country' => 'Bangladesh',
                    'street' => $user->address ?? null,
                    'division_id' => null,
                    'district_id' => null,
                    'thana_id' => null,
                    'post' => null,
                ];
            }
        }

        return Inertia::render('Checkout', [
            'divisions' => $divisions,
            'prefilledBilling' => $prefilledBilling,
            'isLoggedIn' => Auth::check(),
        ]);
    }

    /**
     * Get districts by division
     */
    public function getDistricts(Request $request, $divisionId)
    {
        $districts = District::where('division_id', $divisionId)
            ->active()
            ->ordered()
            ->get();

        return response()->json($districts);
    }

    /**
     * Get upazillas by district
     */
    public function getUpazillas(Request $request, $districtId)
    {
        $upazillas = Upazilla::where('district_id', $districtId)
            ->active()
            ->ordered()
            ->get();

        return response()->json($upazillas);
    }

    /**
     * Get thanas by district
     * Falls back to upazillas if no thanas are found
     */
    public function getThanas(Request $request, $districtId)
    {
        try {
            // Validate district exists
            $district = District::find($districtId);
            if (!$district) {
                return response()->json([
                    'error' => 'District not found'
                ], 404);
            }

            $thanas = Thana::where('district_id', $districtId)
                ->active()
                ->ordered()
                ->get();

            // If no thanas found, fall back to upazillas
            if ($thanas->isEmpty()) {
                $upazillas = Upazilla::where('district_id', $districtId)
                    ->active()
                    ->ordered()
                    ->get();

                // Return upazillas as thanas (they serve similar purpose)
                return response()->json($upazillas);
            }

            return response()->json($thanas);
        } catch (\Exception $e) {
            Log::error('Error loading thanas', [
                'district_id' => $districtId,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'error' => 'Failed to load thanas',
                'message' => config('app.debug') ? $e->getMessage() : 'An error occurred'
            ], 500);
        }
    }

    /**
     * Get all divisions with their districts
     */
    public function getDivisionsWithDistricts()
    {
        $divisions = Division::active()
            ->ordered()
            ->with([
                'districts' => function ($query) {
                    $query->active()->ordered();
                }
            ])
            ->get();

        return response()->json($divisions);
    }

    /**
     * Process checkout
     */
    public function process(Request $request)
    {
        $validated = $request->validate([
            'billing_name' => 'required|string|max:255',
            'billing_phone' => 'required|string|max:20',
            'billing_email' => 'nullable|email|max:255',
            'billing_company' => 'nullable|string|max:255',
            'billing_country' => 'required|string|max:100',
            'billing_street' => 'nullable|string|max:500',
            'billing_division_id' => 'nullable|exists:divisions,id',
            'billing_district_id' => 'nullable|exists:districts,id',
            'billing_thana_id' => 'nullable|exists:thanas,id',
            'billing_post' => 'nullable|string|max:20',
            'additional_note' => 'nullable|string|max:1000',
            'payment_method' => 'required|in:cod,sslcommerz,split',
            'agree_policies' => 'required|accepted',
            // Order items
            'items' => 'required|array|min:1',
            'items.*.type' => 'required|in:course,handnote-book,video-lecture-version',
            'items.*.id' => 'required|integer',
            'items.*.name' => 'required|string',
            'items.*.price' => 'required|numeric|min:0',
            'items.*.quantity' => 'required|integer|min:1',
            'items.*.metadata' => 'nullable|array',
        ]);

        // Check if any item is a physical product
        $hasPhysicalProduct = false;
        $hasCourseBooks = false;
        $hasCourseSubjects = false;

        foreach ($validated['items'] as $item) {
            if ($item['type'] === 'handnote-book') {
                // Check if it's a print copy
                $metadata = $item['metadata'] ?? [];
                if (isset($metadata['book_type']) && $metadata['book_type'] === 'print_copy') {
                    $hasPhysicalProduct = true;
                    break;
                }
            } elseif ($item['type'] === 'course') {
                // Check if course has books and subjects selected
                $metadata = $item['metadata'] ?? [];
                $selectedItems = $metadata['selectedItems'] ?? [];
                foreach ($selectedItems as $selectedItem) {
                    $bookVersion = $selectedItem['bookVersion'] ?? null;
                    $subjectPrice = Purchase::resolveSubjectPrice($selectedItem);

                    // Check for books
                    if ($bookVersion && $bookVersion !== 'No Book' && isset($selectedItem['bookPrice']) && $selectedItem['bookPrice'] > 0) {
                        $hasCourseBooks = true;
                        $hasPhysicalProduct = true;
                    }

                    // Check for subjects (enrollment fees)
                    if ($subjectPrice > 0) {
                        $hasCourseSubjects = true;
                    }
                }
            }
        }

        if ($hasPhysicalProduct || $hasCourseBooks) {
            Validator::make($request->all(), [
                'billing_street' => 'required|string|max:500',
                'billing_division_id' => 'required|exists:divisions,id',
                'billing_district_id' => 'required|exists:districts,id',
                'billing_thana_id' => 'required|exists:thanas,id',
            ])->validate();
        }

        $validated['billing_street'] = filled($validated['billing_street'] ?? null)
            ? trim((string) $validated['billing_street'])
            : null;
        $validated['billing_division_id'] = filled($validated['billing_division_id'] ?? null)
            ? (int) $validated['billing_division_id']
            : null;
        $validated['billing_district_id'] = filled($validated['billing_district_id'] ?? null)
            ? (int) $validated['billing_district_id']
            : null;
        $validated['billing_thana_id'] = filled($validated['billing_thana_id'] ?? null)
            ? (int) $validated['billing_thana_id']
            : null;

        // Check if split payment is possible (books COD, subjects online)
        $isSplitPayment = $hasCourseBooks && $hasCourseSubjects && $validated['payment_method'] === 'cod';

        // Validate payment method based on product type
        if (!$hasPhysicalProduct && !$hasCourseBooks && $validated['payment_method'] === 'cod') {
            return response()->json([
                'success' => false,
                'message' => 'Cash on Delivery is not available for digital products only.'
            ], 422);
        }

        DB::beginTransaction();

        try {
            // Check if purchase contains any course items
            $hasCourseItems = false;
            foreach ($validated['items'] as $item) {
                if ($item['type'] === 'course') {
                    $hasCourseItems = true;
                    break;
                }
            }

            // Check if purchase contains soft copy handnotes or video lectures (needs user account)
            $hasSoftCopyHandnotes = false;
            $hasVideoLectures = false;
            foreach ($validated['items'] as $item) {
                if ($item['type'] === 'handnote-book') {
                    $metadata = $item['metadata'] ?? [];
                    $bookType = $metadata['book_type'] ?? null;
                    if ($bookType !== 'print_copy') {
                        $hasSoftCopyHandnotes = true;
                    }
                } elseif ($item['type'] === 'video-lecture-version') {
                    $hasVideoLectures = true;
                }
            }

            // Get or create user for course purchases OR soft copy handnotes OR video lectures
            $user = Auth::user();
            $userId = null;
            $tempPassword = null;
            $isNewUser = false;

            if ($hasCourseItems || $hasSoftCopyHandnotes || $hasVideoLectures) {
                // For course purchases, soft copy handnotes, or video lectures, we need a user account
                if (!$user) {
                    // Check if user exists with this phone number
                    $user = User::where('phone', $validated['billing_phone'])->first();

                    if (!$user) {
                        // Create new user
                        $tempPassword = random_int(100000, 999999); // Generate password before hashing
                        $user = User::create([
                            'name' => $validated['billing_name'],
                            'phone' => $validated['billing_phone'],
                            'email' => $validated['billing_email'],
                            'password' => Hash::make($tempPassword),
                            'role' => 'student',
                            'status' => 'active',
                            'address' => $validated['billing_street'],
                        ]);
                        $isNewUser = true;
                    } else {
                        // Existing user - generate new password for this purchase
                        $tempPassword = random_int(100000, 999999);
                        $user->update([
                            'password' => Hash::make($tempPassword),
                        ]);
                    }

                    // Store password in session for SMS
                    Session::put('user_temp_password_' . $user->id, $tempPassword);

                    // Log in the user
                    Auth::login($user);
                } else {
                    // User is already logged in - get existing temp password from session or generate new one
                    $tempPassword = Session::get('user_temp_password_' . $user->id);
                    if (!$tempPassword) {
                        // Generate new password for this purchase to send via SMS
                        $tempPassword = random_int(100000, 999999);
                        $user->update([
                            'password' => Hash::make($tempPassword),
                        ]);
                        Session::put('user_temp_password_' . $user->id, $tempPassword);
                    }
                }
                $userId = $user->id;
            } else {
                // For print copy handnotes only (no soft copies, no courses), no account needed
                // Shipping address will be saved in purchase billing fields
                // user_id will be null
                $userId = null;
            }

            // Calculate totals - handle split payment if needed
            $subtotal = 0;
            $booksSubtotal = 0;
            $subjectsSubtotal = 0;

            if ($isSplitPayment) {
                // Use subjectPrice (not combined price) so books are not double-counted
                $splitSums = Purchase::sumSplitSubtotalsFromItems($validated['items']);
                $booksSubtotal = $splitSums['books'];
                $subjectsSubtotal = $splitSums['subjects'];
                $subtotal = round($booksSubtotal + $subjectsSubtotal, 0);
            } else {
                // Regular calculation
                foreach ($validated['items'] as $item) {
                    $itemPrice = round((float) ($item['price'] ?? 0), 0);
                    $quantity = (int) ($item['quantity'] ?? 1);
                    $subtotal += $itemPrice * $quantity;
                }
                $subtotal = round($subtotal, 0);
            }

            // Calculate charges with thana_id
            $thanaId = isset($validated['billing_thana_id']) ? (int) $validated['billing_thana_id'] : null;

            if ($isSplitPayment) {
                // Calculate charges separately for books and subjects
                $booksCharges = $this->calculateChargesForBooks($validated['items'], $booksSubtotal, $thanaId);
                $subjectsCharges = $this->calculateChargesForSubjects($validated['items'], $subjectsSubtotal);

                $paymentProcessingFee = $subjectsCharges['payment_processing_fee'] ?? 0; // Only on subjects
                $courierCharge = $booksCharges['courier_charge'] ?? 0; // Only on books
            } else {
                $charges = $this->calculateCharges($validated['items'], $subtotal, $thanaId);
                $paymentProcessingFee = $charges['payment_processing_fee'] ?? 0;
                $courierCharge = $charges['courier_charge'] ?? 0;
            }

            // Prepare items for purchase. We persist in the canonical
            // `item_type`/`item_id`/`item_title` schema (same as the cart flow)
            // so downstream readers (student profile, billing, dashboard) can
            // surface the items reliably regardless of which checkout path
            // produced them. We also keep `type`/`id`/`name` aliases so any
            // legacy reader that still looks for those keys keeps working.
            $itemTitles = [];
            $preparedItems = [];
            foreach ($validated['items'] as $index => $item) {
                $itemTitles[] = $item['name'];
                $itemMetadata = $item['metadata'] ?? [];

                // Store temporary password in first item's metadata for SMS
                if ($index === 0 && $tempPassword) {
                    $itemMetadata['_user_temp_password'] = $tempPassword;
                }

                if ($item['type'] === 'video-lecture-version') {
                    $itemMetadata = $this->enrichVideoLectureMetadata((int) $item['id'], $itemMetadata);
                }

                $itemPrice = (float) $item['price'];
                $itemQuantity = (int) $item['quantity'];

                $preparedItems[] = [
                    // Canonical keys
                    'item_type' => $item['type'],
                    'item_id' => $item['id'],
                    'item_title' => $item['name'],
                    // Legacy aliases (kept for backward compatibility)
                    'type' => $item['type'],
                    'id' => $item['id'],
                    'name' => $item['name'],
                    'price' => $itemPrice,
                    'quantity' => $itemQuantity,
                    'total' => $itemPrice * $itemQuantity,
                    'metadata' => $itemMetadata,
                ];
            }

            // Enrich handnote metadata and snapshot the sold PDF path (no per-user copy).
            if ($userId) {
                $preparedItems = HandnotePurchase::enrichItemsMetadata($preparedItems);
            }

            // Calculate final total - round all amounts to whole numbers
            $paymentProcessingFee = round($paymentProcessingFee, 0);
            $courierCharge = round($courierCharge, 0);
            $total = round($subtotal - 0 + 0 + $paymentProcessingFee + $courierCharge, 0); // discount and tax are 0 for now

            // For split payment, online total is subjects + processing fee
            $onlineTotal = $isSplitPayment ? round($subjectsSubtotal + $paymentProcessingFee, 0) : $total;
            $codTotal = $isSplitPayment ? round($booksSubtotal + $courierCharge, 0) : 0;

            if ($isSplitPayment) {
                $partsSum = round($subjectsSubtotal + $booksSubtotal, 0);
                $splitPartsSum = round($onlineTotal + $codTotal, 0);

                if ($partsSum !== $subtotal || $splitPartsSum !== $total) {
                    Log::error('Split payment total invariant failed', [
                        'subjects_subtotal' => $subjectsSubtotal,
                        'books_subtotal' => $booksSubtotal,
                        'subtotal' => $subtotal,
                        'online_total' => $onlineTotal,
                        'cod_total' => $codTotal,
                        'total' => $total,
                        'payment_processing_fee' => $paymentProcessingFee,
                        'courier_charge' => $courierCharge,
                    ]);

                    DB::rollBack();

                    return response()->json([
                        'success' => false,
                        'message' => 'Unable to calculate split payment totals. Please try again or contact support.',
                    ], 422);
                }
            }

            // Normalize purchase item_type
            $purchaseItemType = 'mixed';
            if (count($validated['items']) === 1) {
                $singleType = $validated['items'][0]['type'];
                $purchaseItemType = $singleType === 'video-lecture-version'
                    ? 'video_lecture'
                    : ($singleType === 'handnote-book' ? 'handnote' : $singleType);
            } else {
                $types = collect($validated['items'])->pluck('type')->unique();
                if ($types->count() === 1) {
                    $only = $types->first();
                    $purchaseItemType = $only === 'video-lecture-version'
                        ? 'video_lecture'
                        : ($only === 'handnote-book' ? 'handnote' : $only);
                }
            }

            // Create purchase
            $purchase = Purchase::create([
                'user_id' => $userId, // null for non-course purchases
                'item_type' => $purchaseItemType,
                'item_id' => count($validated['items']) === 1 ? $validated['items'][0]['id'] : null,
                'item_title' => implode(', ', $itemTitles),
                'items' => $preparedItems,
                'subtotal' => $subtotal,
                'discount' => 0,
                'tax' => 0,
                'payment_processing_fee' => $paymentProcessingFee,
                'courier_charge' => $courierCharge,
                'total' => $total,
                'payment_method' => $isSplitPayment ? 'split' : $validated['payment_method'], // Use 'split' for split payments
                'payment_status' => $isSplitPayment ? 'pending' : ($validated['payment_method'] === 'cod' ? 'pending' : 'pending'),
                'status' => 'pending',
                'purchased_at' => now(),
                // Billing details
                'billing_name' => $validated['billing_name'],
                'billing_phone' => $validated['billing_phone'],
                'billing_email' => $validated['billing_email'],
                'billing_company' => $validated['billing_company'],
                'billing_country' => $validated['billing_country'],
                'billing_street' => $validated['billing_street'],
                'billing_division_id' => $validated['billing_division_id'],
                'billing_district_id' => $validated['billing_district_id'],
                'billing_thana_id' => $validated['billing_thana_id'],
                'billing_post' => $validated['billing_post'],
                'additional_note' => $validated['additional_note'],
                'has_physical_product' => $hasPhysicalProduct,
            ]);

            // Mark books as COD if split payment (will be done after purchase items are created)
            // Purchase items are created in Purchase model's created event, so we'll mark them after commit

            // Process each item (only for course purchases)
            if ($hasCourseItems && $user) {
                foreach ($validated['items'] as $item) {
                    if ($item['type'] === 'course') {
                        $this->processEnrollmentItem($purchase, $item, $user);
                    }
                    // Handnote-book items are already stored in purchase items
                }
            }

            DB::commit();

            // Handle payment method
            // COD books are marked only after online subject payment succeeds (see PaymentController).
            if ($isSplitPayment) {
                // Split payment: process online payment for subjects only
                if ($onlineTotal > 0) {
                    // Initialize payment for subjects only
                    $paymentUser = $purchase->user ?? Auth::user();
                    $sslCommerzService = new \App\Services\SSLCommerzService();

                    // Create a temporary purchase record for online payment (subjects only)
                    // We'll use the main purchase but adjust the amount
                    $paymentResult = $sslCommerzService->initializePayment($purchase, $paymentUser, $onlineTotal);

                    if ($paymentResult['success'] && isset($paymentResult['payment_url'])) {
                        return response()->json([
                            'success' => true,
                            'message' => 'Order created successfully. Redirecting to payment for subjects...',
                            'purchase_id' => $purchase->id,
                            'payment_method' => 'split',
                            'redirect_url' => $paymentResult['payment_url'],
                            'split_payment' => true,
                            'books_cod_total' => $codTotal,
                            'subjects_online_total' => $onlineTotal,
                        ]);
                    } else {
                        $errorMessage = $paymentResult['message'] ?? 'Failed to initialize payment. Please try again.';
                        Log::error('Split payment initialization failed', [
                            'purchase_id' => $purchase->id,
                            'error_message' => $errorMessage,
                            'payment_result' => $paymentResult,
                        ]);

                        $purchase->update([
                            'payment_status' => 'failed',
                            'status' => 'failed',
                        ]);
                        $purchase->clearCodFlags();
                        $purchase->cancelPendingEnrollments('failed');

                        return response()->json([
                            'success' => false,
                            'message' => $errorMessage,
                        ], 400);
                    }
                } else {
                    // No online payment needed (only books COD)
                    // Keep status as 'pending' - will change to 'processing' when courier slip is downloaded
                    $purchase->markPhysicalBooksAsCod();

                    PurchaseAnalytics::dispatchMetaCapi($purchase, $request);

                    return response()->json([
                        'success' => true,
                        'message' => 'Order placed successfully! You will pay for books on delivery.',
                        'purchase_id' => $purchase->id,
                        'payment_method' => 'cod',
                        'redirect_url' => route('payment.success-page') . '?purchase_id=' . $purchase->id,
                    ]);
                }
            } elseif ($validated['payment_method'] === 'sslcommerz') {
                // Check if purchase is free (total is 0)
                if ($purchase->total <= 0) {
                    // Free purchase - mark as completed and redirect to success page
                    $purchase->update([
                        'payment_status' => 'completed',
                        'status' => 'completed',
                    ]);

                    PurchaseAnalytics::dispatchMetaCapi($purchase->fresh(), $request);

                    return response()->json([
                        'success' => true,
                        'message' => 'Order placed successfully!',
                        'purchase_id' => $purchase->id,
                        'payment_method' => 'sslcommerz',
                        'redirect_url' => route('payment.success-page') . '?purchase_id=' . $purchase->id,
                    ]);
                }

                // Initialize payment directly and redirect to payment gateway
                // For non-course purchases, user might be null, so pass the purchase's user
                $paymentUser = $purchase->user ?? Auth::user();
                $sslCommerzService = new \App\Services\SSLCommerzService();
                $paymentResult = $sslCommerzService->initializePayment($purchase, $paymentUser);

                if ($paymentResult['success'] && isset($paymentResult['payment_url'])) {
                    // Redirect directly to SSLCommerz payment page
                    return response()->json([
                        'success' => true,
                        'message' => 'Order created successfully. Redirecting to payment...',
                        'purchase_id' => $purchase->id,
                        'payment_method' => 'sslcommerz',
                        'redirect_url' => $paymentResult['payment_url'],
                    ]);
                } else {
                    // Payment initialization failed
                    $errorMessage = $paymentResult['message'] ?? 'Failed to initialize payment. Please try again.';

                    // Log the error for debugging
                    Log::error('Payment initialization failed', [
                        'purchase_id' => $purchase->id,
                        'payment_method' => 'sslcommerz',
                        'error_message' => $errorMessage,
                        'payment_result' => $paymentResult,
                    ]);

                    return response()->json([
                        'success' => false,
                        'message' => $errorMessage,
                    ], 400);
                }
            } else {
                // COD - order created with status 'pending'
                // Status will change to 'processing' when courier slip is downloaded
                // Status is already set to 'pending' when purchase was created

                // Send SMS for COD orders immediately (for courses/soft copies: ID/password, for print copies: confirmation)
                // Note: For courses/soft copies with COD, we still send ID/password as student gets access immediately
                try {
                    $paymentController = new \App\Http\Controllers\PaymentController();
                    $paymentController->sendPurchaseSms($purchase);
                } catch (\Exception $e) {
                    Log::warning('Failed to send SMS for COD order', [
                        'purchase_id' => $purchase->id,
                        'error' => $e->getMessage(),
                    ]);
                }

                PurchaseAnalytics::dispatchMetaCapi($purchase, $request);

                // Check if purchase has only print copy handnotes
                $isPrintOnlyPurchase = $this->isPrintOnlyPurchase($purchase);

                // Build redirect URL
                $redirectUrl = route('payment.success-page');
                if ($isPrintOnlyPurchase) {
                    $redirectUrl .= '?purchase_id=' . $purchase->id . '&print_only=true';
                } else {
                    $redirectUrl .= '?purchase_id=' . $purchase->id;
                }

                return response()->json([
                    'success' => true,
                    'message' => 'Order placed successfully! You will pay on delivery.',
                    'purchase_id' => $purchase->id,
                    'payment_method' => 'cod',
                    'redirect_url' => $redirectUrl,
                ]);
            }

        } catch (\Illuminate\Validation\ValidationException $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Validation failed. Please check your input.',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Checkout error: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString(),
                'request_data' => $request->all()
            ]);

            // In development, show more details
            $message = config('app.debug')
                ? 'Error: ' . $e->getMessage()
                : 'An error occurred while processing your order. Please try again.';

            return response()->json([
                'success' => false,
                'message' => $message
            ], 500);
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
            if (
                in_array($itemType, ['handnote-book', 'handnote']) ||
                strpos($itemType, 'handnote') !== false
            ) {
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
     * Process enrollment for course items — fully relational version.
     *
     * Selected items carry:
     *   subject_id          – PK of subjects table (preferred over name lookup)
     *   book_material_id    – PK of batch_subject_materials (optional, for exact book row)
     *   subjectName         – fallback if subject_id is absent
     *   bookVersion         – human-readable version label (fallback)
     *   subjectPrice        – price paid for the subject enrollment
     *   bookPrice           – price paid for the physical/soft book
     *   price               – combined total (subject + book)
     *   batch_id            – batch the student selected (optional, used to resolve correct batch)
     */
    private function processEnrollmentItem(Purchase $purchase, array $item, User $user)
    {
        $courseId = $item['id'];
        $metadata = $item['metadata'] ?? [];
        $selectedItems = $metadata['selectedItems'] ?? [];
        $requestedBatchId = $metadata['batch_id'] ?? null;

        $course = Course::find($courseId);
        if (!$course) {
            Log::warning('CheckoutController: Course not found', ['course_id' => $courseId]);
            return;
        }

        // Resolve batch: prefer the one the student explicitly chose, else first active batch
        if ($requestedBatchId) {
            $batch = $course->batches()->where('id', $requestedBatchId)->where('is_active', true)->first();
        }
        if (empty($batch)) {
            $batch = $course->batches()->where('is_active', true)->first();
        }

        if (!$batch) {
            Log::warning('CheckoutController: No active batch found for course', [
                'course_id' => $courseId,
                'requested_batch_id' => $requestedBatchId,
            ]);
            return;
        }

        /** @var \App\Models\Batch $batch */
        // ── Create / update Enrollment ─────────────────────────────────────────────
        $existingEnrollment = Enrollment::where('user_id', $user->id)
            ->where('batch_id', $batch->id)
            ->first();

        if ($existingEnrollment) {
            $existingEnrollment->update([
                'purchase_id' => $purchase->id,
                'total_price' => $item['price'],
                'status' => 'active',
                'admission_status' => 'payment_pending',
                'payment_status' => 'pending',
            ]);
            $enrollment = $existingEnrollment;
        } else {
            $enrollment = Enrollment::create([
                'user_id' => $user->id,
                'course_id' => $courseId,
                'batch_id' => $batch->id,
                'purchase_id' => $purchase->id,
                'total_price' => $item['price'],
                'status' => 'active',
                'admission_status' => 'payment_pending',
                'payment_status' => 'pending',
                'enrolled_at' => now(),
            ]);
        }

        // ── Create / update EnrollmentSubject rows ─────────────────────────────────
        foreach ($selectedItems as $selectedItem) {
            $subjectId = $selectedItem['subject_id'] ?? null;
            $bookMaterialId = $selectedItem['book_material_id'] ?? null;
            $subjectName = $selectedItem['subjectName'] ?? null;
            $bookVersion = $selectedItem['bookVersion'] ?? null;
            $subjectPrice = Purchase::resolveSubjectPrice($selectedItem);
            $bookPrice = Purchase::resolveBookPrice($selectedItem);

            // ── Resolve Subject ────────────────────────────────────────────────────
            $subject = null;
            if ($subjectId) {
                // Verify the subject actually belongs to this batch via the pivot
                $subject = $batch->subjects()->where('subjects.id', $subjectId)->first();
            }
            if (!$subject && $subjectName) {
                // Fallback: look up by name through the pivot
                $subject = $batch->subjects()->where('subjects.name', $subjectName)->first();
            }

            if (!$subject) {
                Log::warning('CheckoutController: Subject not found for enrollment', [
                    'enrollment_id' => $enrollment->id,
                    'subject_id' => $subjectId,
                    'subject_name' => $subjectName,
                    'batch_id' => $batch->id,
                ]);
                continue;
            }

            // ── Resolve Book Version from batch_subject_materials ──────────────────
            $normalizedBookVersion = 'no_book';
            $resolvedMaterial = null;

            if ($bookMaterialId) {
                $resolvedMaterial = \App\Models\BatchSubjectMaterial::where('id', $bookMaterialId)
                    ->where('batch_id', $batch->id)
                    ->where('subject_id', $subject->id)
                    ->first();
            }

            if (!$resolvedMaterial && $bookVersion && $bookVersion !== 'No Book') {
                // Fallback: infer from version label → normalised enum
                $normalized = $this->normalizeBookVersion($bookVersion);
                if ($normalized !== 'no_book') {
                    $resolvedMaterial = \App\Models\BatchSubjectMaterial::where('batch_id', $batch->id)
                        ->where('subject_id', $subject->id)
                        ->where('book_version', $normalized)
                        ->where('is_active', true)
                        ->first();
                    $normalizedBookVersion = $normalized;
                }
            }

            if ($resolvedMaterial) {
                $normalizedBookVersion = $resolvedMaterial->book_version; // already normalised enum
            }

            // ── Upsert EnrollmentSubject ───────────────────────────────────────────
            $existing = EnrollmentSubject::where('enrollment_id', $enrollment->id)
                ->where('subject_id', $subject->id)
                ->first();

            $enrollmentSubjectData = [
                'selected_book_version' => $normalizedBookVersion,
                'price_paid' => round($subjectPrice + $bookPrice, 0),
            ];

            if ($existing) {
                $existing->update($enrollmentSubjectData);
            } else {
                EnrollmentSubject::create(array_merge([
                    'enrollment_id' => $enrollment->id,
                    'subject_id' => $subject->id,
                ], $enrollmentSubjectData));
            }
        }
    }

    /**
     * Get order preview data
     */
    public function getOrderPreview(Request $request)
    {
        $validated = $request->validate([
            'items' => 'required|array|min:1',
            'items.*.type' => 'required|in:course,handnote-book,video-lecture-version',
            'items.*.id' => 'required|integer',
            'items.*.metadata' => 'nullable|array',
            'items.*.price' => 'nullable|numeric|min:0',
            'items.*.quantity' => 'nullable|integer|min:1',
            'thana_id' => 'nullable|integer|exists:thanas,id',
        ]);

        $orderItems = [];
        $subtotal = 0;
        $hasPhysicalProduct = false;

        foreach ($validated['items'] as $item) {
            $orderItem = null;

            if ($item['type'] === 'course') {
                $course = Course::find($item['id']);
                if ($course) {
                    $metadata = $item['metadata'] ?? [];
                    $selectedItems = $metadata['selectedItems'] ?? [];

                    $itemPrice = 0;
                    foreach ($selectedItems as $selectedItem) {
                        $itemPrice += $selectedItem['price'] ?? 0;
                        if (isset($selectedItem['bookVersion']) && $selectedItem['bookVersion'] !== 'No Book') {
                            $hasPhysicalProduct = true;
                        }
                    }

                    $orderItem = [
                        'type' => 'course',
                        'id' => $course->id,
                        'name' => $course->title,
                        'image' => $course->image,
                        'price' => $itemPrice,
                        'quantity' => 1,
                        'details' => $selectedItems,
                    ];
                }
            } elseif ($item['type'] === 'handnote-book') {
                $metadata = $item['metadata'] ?? [];

                if (isset($metadata['book_type']) && $metadata['book_type'] === 'print_copy') {
                    $hasPhysicalProduct = true;
                }

                $orderItem = [
                    'type' => 'handnote-book',
                    'id' => $item['id'],
                    'name' => $metadata['book_name'] ?? 'Handnote Book',
                    'image' => $metadata['thumbnail'] ?? null,
                    'price' => $item['price'] ?? 0,
                    'quantity' => $item['quantity'] ?? 1,
                    'details' => [
                        'book_type' => $metadata['book_type'] ?? 'unknown',
                        'book_version' => $metadata['book_version'] ?? 'unknown',
                    ],
                ];
            } elseif ($item['type'] === 'video-lecture-version') {
                $metadata = $item['metadata'] ?? [];
                $version = VideoLectureVersion::with(['lectureSubject.subject', 'lectureSubject.videoLecture'])
                    ->find($item['id']);

                $price = $version ? (float) $version->price : (float) ($item['price'] ?? 0);
                $title = $metadata['video_lecture_title']
                    ?? $version?->lectureSubject?->videoLecture?->title
                    ?? 'Video Lecture';
                $subjectName = $metadata['subject_name']
                    ?? ($version?->lectureSubject?->subject?->name ?? 'Subject');
                $versionLabel = ($metadata['version_type'] ?? $version?->version_type) === 'ongoing'
                    ? 'Ongoing'
                    : 'Completed';

                $orderItem = [
                    'type' => 'video-lecture-version',
                    'id' => $item['id'],
                    'name' => $title . ' — ' . $subjectName . ' (' . $versionLabel . ')',
                    'image' => $metadata['thumbnail'] ?? null,
                    'price' => $price,
                    'quantity' => $item['quantity'] ?? 1,
                    'details' => [
                        'subject' => $subjectName,
                        'version' => $versionLabel,
                    ],
                    'metadata' => $metadata,
                ];
            }

            if ($orderItem) {
                $orderItems[] = $orderItem;
                $subtotal += $orderItem['price'] * $orderItem['quantity'];
            }
        }

        // Calculate estimated charges with thana_id
        $thanaId = $validated['thana_id'] ?? null;
        $charges = $this->calculateCharges($validated['items'], $subtotal, $thanaId);
        $paymentProcessingFee = $charges['payment_processing_fee'] ?? 0;
        $courierCharge = $charges['courier_charge'] ?? 0;
        $total = $subtotal + $paymentProcessingFee + $courierCharge;

        return response()->json([
            'items' => $orderItems,
            'subtotal' => $subtotal,
            'payment_processing_fee' => $paymentProcessingFee,
            'courier_charge' => $courierCharge,
            'total' => $total,
            'has_physical_product' => $hasPhysicalProduct,
        ]);
    }

    /**
     * Calculate charges (payment processing fee and courier charge)
     * 
     * @param array $items Order items
     * @param float $subtotal Order subtotal
     * @param int|null $thanaId Thana ID to determine if inside or outside Dhaka
     * @return array
     */
    private function calculateCharges(array $items, float $subtotal, ?int $thanaId = null): array
    {
        $paymentProcessingFee = 0;
        $courierCharge = 0;

        // Get payment processing fee settings
        $processingFeePercent = SiteSetting::getValue('payment_processing_fee_percent');
        $processingFeePercent = $processingFeePercent !== null ? (float) $processingFeePercent : null;

        // Calculate payment processing fee (percentage of subtotal) - round to whole number
        if ($processingFeePercent !== null && $processingFeePercent > 0 && $subtotal > 0) {
            $paymentProcessingFee = round(($subtotal * $processingFeePercent) / 100, 0);
        }

        // Count physical items (books from subjects and print handnotes)
        $physicalItemCount = 0;

        foreach ($items as $item) {
            $itemType = $item['type'] ?? '';
            $metadata = $item['metadata'] ?? [];

            if ($itemType === 'course') {
                // Count books from course subjects
                $selectedItems = $metadata['selectedItems'] ?? [];
                foreach ($selectedItems as $selectedItem) {
                    $bookVersion = $selectedItem['bookVersion'] ?? '';
                    // Only count books (not "No Book")
                    if ($bookVersion && $bookVersion !== 'No Book') {
                        $physicalItemCount++;
                    }
                }
            } elseif ($itemType === 'handnote-book') {
                // Count print copy handnotes
                $bookType = $metadata['book_type'] ?? '';
                if ($bookType === 'print_copy') {
                    $quantity = $item['quantity'] ?? 1;
                    $physicalItemCount += $quantity;
                }
            }
        }

        // Determine if inside or outside Dhaka
        $isInsideDhaka = false;
        if ($thanaId) {
            $insideDhakaThanasJson = SiteSetting::getValue('inside_dhaka_thanas');
            if ($insideDhakaThanasJson) {
                $insideDhakaThanas = json_decode($insideDhakaThanasJson, true);
                if (is_array($insideDhakaThanas)) {
                    $isInsideDhaka = in_array($thanaId, $insideDhakaThanas);
                }
            }
        }

        // Get courier charge settings based on location
        if ($isInsideDhaka) {
            $courierMinQuantity = SiteSetting::getValue('inside_dhaka_minimum_quantity');
            $courierMinAmount = SiteSetting::getValue('inside_dhaka_minimum_amount');
            $courierPerItem = SiteSetting::getValue('inside_dhaka_per_item');
        } else {
            $courierMinQuantity = SiteSetting::getValue('outside_dhaka_minimum_quantity');
            $courierMinAmount = SiteSetting::getValue('outside_dhaka_minimum_amount');
            $courierPerItem = SiteSetting::getValue('outside_dhaka_per_item');
        }

        // Convert string values to numeric if needed
        $courierMinQuantity = $courierMinQuantity !== null ? (int) $courierMinQuantity : null;
        $courierMinAmount = $courierMinAmount !== null ? (float) $courierMinAmount : null;
        $courierPerItem = $courierPerItem !== null ? (float) $courierPerItem : null;

        // Calculate courier charge if there are physical items and settings are configured
        if ($physicalItemCount > 0 && $courierMinQuantity !== null && $courierMinAmount !== null && $courierPerItem !== null) {
            $minQuantity = (int) $courierMinQuantity;
            $minAmount = (float) $courierMinAmount;
            $perItem = (float) $courierPerItem;

            if ($physicalItemCount <= $minQuantity) {
                // Use minimum charge
                $courierCharge = round($minAmount, 0);
            } else {
                // Minimum charge + additional items
                $additionalItems = $physicalItemCount - $minQuantity;
                $courierCharge = round($minAmount + ($additionalItems * $perItem), 0);
            }
        }

        return [
            'payment_processing_fee' => round($paymentProcessingFee, 0),
            'courier_charge' => round($courierCharge, 0),
        ];
    }

    /**
     * Normalize book version to match enum values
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
            'no' => 'no_book',
        ];

        // Check if it's already a valid enum value
        if (in_array($normalized, ['bangla_book', 'english_book', 'no_book'])) {
            return $normalized;
        }

        // Check mapping
        if (isset($mapping[$normalized])) {
            return $mapping[$normalized];
        }

        // Default to 'no_book' if unrecognized
        return 'no_book';
    }

    /**
     * Calculate charges for books only (COD)
     */
    private function calculateChargesForBooks(array $items, float $booksSubtotal, ?int $thanaId = null): array
    {
        $courierCharge = 0;

        // Count physical items (books from subjects and print handnotes)
        $physicalItemCount = 0;

        foreach ($items as $item) {
            $itemType = $item['type'] ?? '';
            $metadata = $item['metadata'] ?? [];

            if ($itemType === 'course') {
                // Count books from course subjects
                $selectedItems = $metadata['selectedItems'] ?? [];
                foreach ($selectedItems as $selectedItem) {
                    $bookVersion = $selectedItem['bookVersion'] ?? '';
                    // Only count books (not "No Book")
                    if ($bookVersion && $bookVersion !== 'No Book') {
                        $physicalItemCount++;
                    }
                }
            } elseif ($itemType === 'handnote-book') {
                // Count print copy handnotes
                $bookType = $metadata['book_type'] ?? '';
                if ($bookType === 'print_copy') {
                    $quantity = $item['quantity'] ?? 1;
                    $physicalItemCount += $quantity;
                }
            }
        }

        // Determine if inside or outside Dhaka
        $isInsideDhaka = false;
        if ($thanaId) {
            $insideDhakaThanasJson = SiteSetting::getValue('inside_dhaka_thanas');
            if ($insideDhakaThanasJson) {
                $insideDhakaThanas = json_decode($insideDhakaThanasJson, true);
                if (is_array($insideDhakaThanas)) {
                    $isInsideDhaka = in_array($thanaId, $insideDhakaThanas);
                }
            }
        }

        // Get courier charge settings based on location
        if ($isInsideDhaka) {
            $courierMinQuantity = SiteSetting::getValue('inside_dhaka_minimum_quantity');
            $courierMinAmount = SiteSetting::getValue('inside_dhaka_minimum_amount');
            $courierPerItem = SiteSetting::getValue('inside_dhaka_per_item');
        } else {
            $courierMinQuantity = SiteSetting::getValue('outside_dhaka_minimum_quantity');
            $courierMinAmount = SiteSetting::getValue('outside_dhaka_minimum_amount');
            $courierPerItem = SiteSetting::getValue('outside_dhaka_per_item');
        }

        // Convert string values to numeric if needed
        $courierMinQuantity = $courierMinQuantity !== null ? (int) $courierMinQuantity : null;
        $courierMinAmount = $courierMinAmount !== null ? (float) $courierMinAmount : null;
        $courierPerItem = $courierPerItem !== null ? (float) $courierPerItem : null;

        // Calculate courier charge if there are physical items and settings are configured
        if ($physicalItemCount > 0 && $courierMinQuantity !== null && $courierMinAmount !== null && $courierPerItem !== null) {
            $minQuantity = (int) $courierMinQuantity;
            $minAmount = (float) $courierMinAmount;
            $perItem = (float) $courierPerItem;

            if ($physicalItemCount <= $minQuantity) {
                // Use minimum charge
                $courierCharge = $minAmount;
            } else {
                // Minimum charge + additional items
                $additionalItems = $physicalItemCount - $minQuantity;
                $courierCharge = $minAmount + ($additionalItems * $perItem);
            }
        }

        return [
            'payment_processing_fee' => 0, // No processing fee for COD
            'courier_charge' => round($courierCharge, 2),
        ];
    }

    /**
     * Calculate charges for subjects only (online payment)
     */
    private function calculateChargesForSubjects(array $items, float $subjectsSubtotal): array
    {
        $paymentProcessingFee = 0;

        // Get payment processing fee settings
        $processingFeePercent = SiteSetting::getValue('payment_processing_fee_percent');
        $processingFeePercent = $processingFeePercent !== null ? (float) $processingFeePercent : null;

        // Calculate payment processing fee (percentage of subtotal) - round to whole number
        if ($processingFeePercent !== null && $processingFeePercent > 0 && $subjectsSubtotal > 0) {
            $paymentProcessingFee = round(($subjectsSubtotal * $processingFeePercent) / 100, 0);
        }

        return [
            'payment_processing_fee' => round($paymentProcessingFee, 0),
            'courier_charge' => 0, // No courier charge for subjects (digital)
        ];
    }

    /**
     * Attach authoritative drive link / labels from DB for video lecture versions.
     */
    private function enrichVideoLectureMetadata(int $versionId, array $metadata): array
    {
        $version = VideoLectureVersion::with(['lectureSubject.subject', 'lectureSubject.videoLecture'])
            ->find($versionId);

        if (!$version || !$version->is_active) {
            return $metadata;
        }

        $lectureSubject = $version->lectureSubject;
        $subject = $lectureSubject?->subject;
        $lecture = $lectureSubject?->videoLecture;

        $metadata['version_id'] = $version->id;
        $metadata['version_type'] = $version->version_type;
        $metadata['drive_link'] = $version->drive_link;
        $metadata['price'] = (float) $version->price;
        $metadata['video_lecture_id'] = $lecture?->id ?? ($metadata['video_lecture_id'] ?? null);
        $metadata['video_lecture_title'] = $lecture?->title ?? ($metadata['video_lecture_title'] ?? null);
        $metadata['subject_id'] = $subject?->id ?? ($metadata['subject_id'] ?? null);
        $metadata['subject_name'] = $subject
            ? trim(($subject->code ? $subject->code . ' - ' : '') . $subject->name)
            : ($metadata['subject_name'] ?? 'Subject');
        $metadata['lecture_subject_id'] = $lectureSubject?->id ?? ($metadata['lecture_subject_id'] ?? null);

        return $metadata;
    }
}

