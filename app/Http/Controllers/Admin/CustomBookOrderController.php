<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Handnote;
use App\Models\User;
use App\Models\Purchase;
use App\Models\Division;
use App\Models\District;
use App\Models\Thana;
use App\Services\SmsService;
use App\Support\HandnotePurchase;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\Database\QueryException;

use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;

class CustomBookOrderController extends Controller implements HasMiddleware
{
    public static function middleware(): array
    {
        return [
            new Middleware('permission:create book order', only: ['create', 'store', 'getHandnoteDetails', 'getLastPurchaseByPhone']),
        ];
    }
    /**
     * Show the custom book order form
     */
    public function create()
    {
        $handnotes = Handnote::where('is_active', true)
            ->with(['activeBooks.activeVersions'])
            ->orderBy('order')
            ->orderBy('title')
            ->get();

        $divisions = Division::active()->ordered()->get();

        return view('admin.custom-book-order.create', compact('handnotes', 'divisions'));
    }

    /**
     * Get handnote details with books
     */
    public function getHandnoteDetails(Request $request)
    {
        $handnoteId = $request->input('handnote_id');

        if (!$handnoteId) {
            return response()->json(['error' => 'Handnote ID is required'], 400);
        }

        $handnote = Handnote::with(['activeBooks.activeVersions'])
            ->where('is_active', true)
            ->find($handnoteId);

        if (!$handnote) {
            return response()->json(['error' => 'Handnote not found'], 404);
        }

        // Structure the response similar to getCourseDetails but for books
        $books = [];
        $handnoteType = $handnote->type ?? 'print_copy';

        foreach ($handnote->activeBooks as $book) {
            $bookType = isset($book->type) ? $book->type : $handnoteType;

            // Only include books that have active versions
            $activeVersions = $book->activeVersions->filter(function ($v) {
                return $v->is_active;
            });

            if ($activeVersions->isNotEmpty()) {
                $versions = $activeVersions->map(function ($version) use ($bookType) {
                    return [
                        'id' => $version->id,
                        'version' => ucfirst($version->version), // Bangla or English
                        'price' => (float) $version->price,
                        'type' => $bookType,
                        'book_id' => $version->handnote_book_id,
                    ];
                })->values();

                $books[] = [
                    'id' => $book->id,
                    'name' => $book->name,
                    'type' => $bookType,
                    'versions' => $versions,
                ];
            }
        }

        return response()->json([
            'handnote' => [
                'id' => $handnote->id,
                'title' => $handnote->title,
                'type' => $handnoteType,
            ],
            'books' => $books,
        ]);
    }

    /**
     * Store custom book order
     */
    public function store(Request $request)
    {
        // First, check if user exists by phone
        $existingUser = User::where('phone', $request->billing_phone)->first();

        // Prepare validation rules
        $validationRules = [
            'billing_name' => 'required|string|max:255',
            'billing_phone' => 'required|string|regex:/^01[3-9]\d{8}$/',
            'billing_street' => 'required|string|max:255',
            'billing_division_id' => 'required|exists:divisions,id',
            'billing_district_id' => 'required|exists:districts,id',
            'billing_thana_id' => 'required|exists:thanas,id',
            'billing_post' => 'nullable|string|max:20',
            'additional_note' => 'nullable|string',
            'handnote_id' => 'required|exists:handnotes,id',
            'selected_books' => 'required|array|min:1',
            'selected_books.*.book_id' => 'required|exists:handnote_books,id',
            'selected_books.*.version_id' => 'required|exists:handnote_book_versions,id',
            'selected_books.*.price' => 'required|numeric|min:0',
            'selected_books.*.quantity' => 'required|integer|min:1',
            'discount_amount' => 'required|numeric|min:0',
            'payment_amount' => 'required|numeric|min:0',
            'courier_charge' => 'required|numeric|min:0',
        ];

        // Email validation
        if ($existingUser) {
            if ($request->billing_email && $request->billing_email !== $existingUser->email) {
                $validationRules['billing_email'] = 'nullable|email|max:255|unique:users,email';
            } else {
                $validationRules['billing_email'] = 'nullable|email|max:255';
            }
        } else {
            $validationRules['billing_email'] = 'nullable|email|max:255|unique:users,email';
        }

        $validated = $request->validate($validationRules);

        try {
            DB::beginTransaction();

            $handnote = Handnote::find($validated['handnote_id']);

            // Check if any selected book is a soft copy
            $hasSoftCopy = false;
            foreach ($validated['selected_books'] as $bookItem) {
                // In a real scenario we'd check the book/version type, 
                // but here request should probably carry type or we infer it.
                // Assuming we can check handnote type or book type.
                // For simplicity, let's assume valid data from frontend or check DB.
                $version = \App\Models\HandnoteBookVersion::find($bookItem['version_id']);
                // If the handnote is soft copy, or if we had a way to distinguish per version.
                // Based on requirements: "softcopy ordering system will also be like the soft copy ordering system of frontend"
                // Usually handnote has a type.
                if ($handnote->type === 'soft_copy') {
                    $hasSoftCopy = true;
                }
            }

            // User handling logic
            // "if the user is new, new id will be created... if existing user, just purchase confirmation sms"
            // Start user logic
            $user = $existingUser;
            $tempPassword = null;

            if ($hasSoftCopy) {
                // Soft copy requires a user account
                if (!$user) {
                    $autoPassword = random_int(100000, 999999);
                    $user = User::create([
                        'name' => $validated['billing_name'],
                        'email' => $validated['billing_email'] ?? null,
                        'phone' => $validated['billing_phone'],
                        'password' => Hash::make($autoPassword),
                        'role' => 'student',
                    ]);
                    $tempPassword = $autoPassword;
                } else {
                    $updateData = ['name' => $validated['billing_name']];
                    if (isset($validated['billing_email']) && $validated['billing_email'] !== $user->email) {
                        $updateData['email'] = $validated['billing_email'];
                    }
                    $user->update($updateData);
                    $tempPassword = 'use previous password';
                }
            } else {
                // Print copy only - user account logic
                // Check if requirements imply creating user for print copy too?
                // "incase of soft copy... if user is new, new id... if existing user... sms"
                // It doesn't explicitly say NOT to create user for print copy, but usually print copy doesn't strictly need it.
                // However, system usually tracks purchases by user id if possible.
                // Let's follow the CustomAdmission pattern which creates users.
                // But for print copy specifically, maybe we just use guest checkout logic if no user?
                // Re-reading: "incase of soft copy of handnote ordering, if the user is new..."
                // Implies for print copy, maybe we don't force it? But keeping consistent might be better.
                // Let's create user if not exists, but maybe not send password if it's print copy only?
                // Or maybe just create user to track history.

                if (!$user) {
                    // Create user anyway for tracking? Or leave nullable?
                    // CustomAdmission ALWAYS creates a user. 
                    // Let's create a user for consistency, as "User information system will be above".
                    $autoPassword = random_int(100000, 999999);
                    $user = User::create([
                        'name' => $validated['billing_name'],
                        'email' => $validated['billing_email'] ?? null,
                        'phone' => $validated['billing_phone'],
                        'password' => Hash::make($autoPassword),
                        'role' => 'student',
                    ]);
                    // Only send password if we decide it's needed. For purely print copy, traditionally we might not.
                    // But if we create an account, they get a password.
                    // Requirement: "incase of soft copy ... if user is new ... id password sent"
                    // Implication: for print copy, maybe not?
                    // Let's store it, but decide on SMS later.
                    $tempPassword = $autoPassword;
                } else {
                    $updateData = ['name' => $validated['billing_name']];
                    if (isset($validated['billing_email']) && $validated['billing_email'] !== $user->email) {
                        $updateData['email'] = $validated['billing_email'];
                    }
                    $user->update($updateData);
                }
            }

            // Calculate totals
            $subtotal = 0;
            $items = [];
            $hasPhysicalProduct = false;

            foreach ($validated['selected_books'] as $bookItem) {
                $book = \App\Models\HandnoteBook::find($bookItem['book_id']);
                $version = \App\Models\HandnoteBookVersion::find($bookItem['version_id']);

                $price = (float) $bookItem['price'];
                $quantity = (int) $bookItem['quantity'];
                $itemTotal = $price * $quantity;
                $subtotal += $itemTotal;

                $bookType = $handnote->type ?? 'print_copy';

                // Determine if physical
                if ($bookType !== 'soft_copy') {
                    $hasPhysicalProduct = true;
                }

                // Snapshot the live PDF path (shared file, no per-user copy).
                $pdfPath = null;
                if ($bookType === 'soft_copy' && $version && $version->pdf_path) {
                    $pdfPath = $version->pdf_path;
                }

                $bookName = $book->name . ' (' . ucfirst($version->version) . ')';

                $items[] = [
                    // Canonical schema: the top-level id is the
                    // HandnoteBookVersion id (matches the cart / Buy Now
                    // flows so the student-side viewer works uniformly).
                    'item_type' => 'handnote-book',
                    'item_id' => $version->id,
                    'item_title' => $bookName,
                    // Legacy aliases (kept for code paths that still read
                    // the lower-case schema).
                    'type' => 'handnote-book',
                    'id' => $version->id,
                    'name' => $bookName,
                    'price' => $price,
                    'quantity' => $quantity,
                    'total' => $itemTotal,
                    'metadata' => [
                        'handnote_id' => $handnote->id,
                        'handnote_title' => $handnote->title,
                        'book_id' => $book->id,
                        'book_name' => $bookName,
                        'version_id' => $version->id,
                        'book_version' => $version->version,
                        'book_type' => $bookType,
                        'pdf_path' => $pdfPath,
                        'original_pdf_path' => $pdfPath,
                        'purchase_instruction' => $version->purchase_instruction,
                    ],
                ];
            }

            $discountAmount = (float) $validated['discount_amount'];
            $paymentAmount = (float) $validated['payment_amount'];
            $courierCharge = (float) $validated['courier_charge'];

            // Final total logic
            // Just trust the payment amount passed? Or recalculate?
            // Custom Admission: "Final total is the payment amount"
            $finalTotal = $paymentAmount;

            // Prepare items for purchase creation
            // Note: Purchase model expects 'items' array.
            // We should add temp password to metadata of first item if it's a soft copy or we decided to send it.
            if ($hasSoftCopy && $tempPassword && $tempPassword !== 'use previous password') {
                $items[0]['metadata']['_user_temp_password'] = $tempPassword;
            }

            // Snapshot soft-copy PDF paths so students always read the file
            // they were sold, even if the live version is later replaced.
            if ($hasSoftCopy) {
                $items = HandnotePurchase::snapshotItemsPdfs($items);
            }

            // Create purchase
            $purchase = Purchase::create([
                'user_id' => $user->id,
                'item_type' => 'handnote-book', // or mixed if multiple?
                'item_id' => $handnote->id, // associate with the main handnote
                'item_title' => $handnote->title,
                'items' => $items,
                'subtotal' => $subtotal,
                'discount' => $discountAmount,
                'tax' => 0,
                'payment_processing_fee' => 0,
                'courier_charge' => $courierCharge,
                'total' => $finalTotal,
                'payment_method' => 'manual',
                'payment_status' => 'completed',
                'status' => 'pending', // Order pending, payment completed
                'purchased_at' => now(),
                'billing_name' => $validated['billing_name'],
                'billing_phone' => $validated['billing_phone'],
                'billing_email' => $validated['billing_email'] ?? null,
                'billing_street' => $validated['billing_street'],
                'billing_division_id' => $validated['billing_division_id'],
                'billing_district_id' => $validated['billing_district_id'],
                'billing_thana_id' => $validated['billing_thana_id'],
                'billing_post' => $validated['billing_post'] ?? null,
                'additional_note' => $validated['additional_note'] ?? null,
                'has_physical_product' => $hasPhysicalProduct,
            ]);

            DB::commit();

            // Send SMS
            $this->sendOrderSms($purchase, $user, $hasSoftCopy ? $tempPassword : null);

            return response()->json([
                'success' => true,
                'message' => 'Order created successfully!',
                'purchase_id' => $purchase->id,
            ]);

        } catch (\Illuminate\Validation\ValidationException $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $e->errors(),
            ], 422);
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Custom book order creation failed: ' . $e->getMessage(), [
                'exception' => $e,
                'request' => $request->all(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Failed to create order: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Send SMS after order creation
     */
    private function sendOrderSms(Purchase $purchase, User $user, $password)
    {
        try {
            $phone = $user->phone;

            if (!$phone) {
                return;
            }

            // Format phone number
            $phone = preg_replace('/[^0-9+]/', '', $phone);
            if (!str_starts_with($phone, '880')) {
                $phone = ltrim($phone, '+0');
                if (!str_starts_with($phone, '880')) {
                    $phone = '880' . $phone;
                }
            }

            // Determine if we should send password (only for soft copy new users mainly)
            // But if it's print copy, we just confirm order.
            // SmsService::sendOrderSms handles formatting.

            // For existing users (password is null or 'use previous...'), pass null.
            $smsPassword = ($password === 'use previous password') ? null : $password;

            // Display phone (ID)
            $displayPhone = null;
            if ($smsPassword) {
                $displayPhone = preg_replace('/^88/', '', $phone);
            }

            $personName = $user->name ?? ($purchase->billing_name ?? 'N/A');

            $smsPaymentMethod = 'manual';
            $items = is_array($purchase->items) ? $purchase->items : [];
            $buckets = SmsService::classifyPurchaseItems($items);
            $templateKeys = SmsService::productTemplateKeys();
            $digitalKinds = [
                SmsService::KIND_SOFT_DOWNLOADABLE,
                SmsService::KIND_SOFT_NON_DOWNLOADABLE,
            ];

            if (empty($buckets)) {
                // Fallback: treat as print confirmation if classification failed
                $buckets = [SmsService::KIND_PRINT => $items];
            }

            foreach ($buckets as $kind => $kindItems) {
                $includeCredentials = $smsPassword && in_array($kind, $digitalKinds, true);

                SmsService::sendOrderSmsFromTemplate(
                    $templateKeys[$kind] ?? SmsService::TEMPLATE_ORDER,
                    $phone,
                    (float) $purchase->total,
                    $smsPaymentMethod,
                    $includeCredentials ? $displayPhone : null,
                    $includeCredentials ? $smsPassword : null,
                    null,
                    $purchase->id,
                    $personName,
                    [
                        'items_short' => SmsService::buildItemsShort($kindItems),
                        'items_count' => (string) count($kindItems),
                    ]
                );
            }

            $purchase->forceFill(['sms_sent_at' => now()])->save();

            Log::info('Custom book order SMS sent successfully', [
                'purchase_id' => $purchase->id,
                'phone' => $phone,
                'kinds' => array_keys($buckets),
            ]);

        } catch (\Exception $e) {
            Log::error('Error sending custom book order SMS: ' . $e->getMessage(), [
                'purchase_id' => $purchase->id,
                'exception' => $e,
            ]);
        }
    }

    /**
     * Get user's last purchase info by phone
     */
    public function getLastPurchaseByPhone(Request $request)
    {
        $phone = $request->input('phone');

        if (!$phone) {
            return response()->json(['found' => false]);
        }

        $purchase = Purchase::where('billing_phone', $phone)
            ->orderBy('created_at', 'desc')
            ->first();

        if ($purchase) {
            return response()->json([
                'found' => true,
                'data' => [
                    'billing_name' => $purchase->billing_name,
                    'billing_email' => $purchase->billing_email,
                    'billing_street' => $purchase->billing_street,
                    'billing_division_id' => $purchase->billing_division_id,
                    'billing_district_id' => $purchase->billing_district_id,
                    'billing_thana_id' => $purchase->billing_thana_id,
                    'billing_post' => $purchase->billing_post,
                ]
            ]);
        }

        return response()->json(['found' => false]);
    }
}
