<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Batch;
use App\Models\Subject;
use App\Models\BatchSubjectMaterial;
use App\Models\User;
use App\Models\Enrollment;
use App\Models\EnrollmentSubject;
use App\Models\Purchase;
use App\Models\Division;
use App\Models\District;
use App\Models\Thana;
use App\Models\SiteSetting;
use App\Services\SmsService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\Database\QueryException;

use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;

class CustomAdmissionController extends Controller implements HasMiddleware
{
    public static function middleware(): array
    {
        return [
            new Middleware('permission:create admission', only: ['create', 'store', 'getCourseDetails', 'getLastPurchaseByPhone', 'calculateCourierCharge']),
        ];
    }
    /**
     * Show the custom admission form
     */
    public function create()
    {
        $courses = Course::where('is_active', true)
            ->where('type', 'with_subjects')
            ->orderBy('title')
            ->get();

        $divisions = Division::active()->ordered()->get();

        return view('admin.custom-admission.create', compact('courses', 'divisions'));
    }

    /**
     * Get course details with subjects and books
     */
    public function getCourseDetails(Request $request)
    {
        $courseId = $request->input('course_id');
        $batchId = $request->input('batch_id');

        if (!$courseId) {
            return response()->json(['error' => 'Course ID is required'], 400);
        }

        $course = Course::with([
            'batches' => function ($query) {
                $query->where('is_active', true)->orderBy('order');
            }
        ])->find($courseId);

        if (!$course) {
            return response()->json(['error' => 'Course not found'], 404);
        }

        // Get the requested batch or the first active batch
        $batch = null;
        if ($batchId) {
            $batch = $course->batches()->where('id', $batchId)->where('is_active', true)->first();
        }

        if (!$batch) {
            $batch = $course->batches->where('is_active', true)->first();
        }

        if (!$batch) {
            return response()->json(['error' => 'No active batch found for this course'], 404);
        }

        // Get subjects with their books using relations
        $subjects = $batch->activeSubjects->map(function ($subject) use ($batch) {
            $books = $batch->subjectMaterials()
                ->where('subject_id', $subject->id)
                ->where('is_active', true)
                ->where('book_version', '!=', 'no_book') // Exclude no_book from materials
                ->orderBy('order')
                ->get()
                ->map(function ($material) {
                    $version = ucfirst(str_replace('_', ' ', $material->book_version));
                    $language = 'English';
                    if ($material->book_version === 'bangla_book') {
                        $language = 'বাংলা';
                    } elseif ($material->book_version === 'english_book') {
                        $language = 'English';
                    }

                    return [
                        'id' => $material->id,
                        'version' => $version,
                        'language' => $language,
                        'price' => (float) $material->price,
                        'book_version' => $material->book_version,
                    ];
                });

            // Always add "No Book" option at the beginning
            $books->prepend([
                'id' => null,
                'version' => 'No Book',
                'language' => '',
                'price' => 0,
                'book_version' => 'no_book',
            ]);

            return [
                'id' => $subject->id,
                'name' => $subject->name,
                'description' => $subject->description,
                'price' => (float) ($subject->pivot->price ?? $subject->price), // Use pivot price if available
                'books' => $books,
            ];
        });

        return response()->json([
            'course' => [
                'id' => $course->id,
                'title' => $course->title,
            ],
            'batch' => [
                'id' => $batch->id,
                'name' => $batch->name,
            ],
            'batches' => $course->batches()
                ->where('is_active', true)
                ->orderBy('order')
                ->get(['id', 'name']),
            'subjects' => $subjects,
        ]);
    }

    /**
     * Store custom admission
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
            'course_id' => 'required|exists:courses,id',
            'batch_id' => 'required|exists:batches,id',
            'selected_subjects' => 'required|array|min:1',
            'selected_subjects.*.subject_id' => 'required|exists:subjects,id',
            'selected_subjects.*.book_material_id' => 'nullable|exists:batch_subject_materials,id',
            'selected_subjects.*.book_version' => 'nullable|string',
            'selected_subjects.*.book_price' => 'nullable|numeric|min:0',
            'selected_subjects.*.subject_price' => 'required|numeric|min:0',
            'discount_amount' => 'required|numeric|min:0',
            'payment_amount' => 'required|numeric|min:0',
            'courier_charge' => 'required|numeric|min:0',
            'is_cod' => 'nullable|boolean',
            'cod_amount' => 'nullable|numeric|min:0',
        ];

        // Email validation: if updating existing user, allow same email or unique new email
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

            // Find or create user
            $user = $existingUser;

            if (!$user) {
                // Generate a random password
                $autoPassword = random_int(100000, 999999);

                $user = User::create([
                    'name' => $validated['billing_name'],
                    'email' => $validated['billing_email'] ?? null,
                    'phone' => $validated['billing_phone'],
                    'password' => Hash::make($autoPassword),
                    'role' => 'student',
                ]);

                // Store password temporarily for SMS
                $tempPassword = $autoPassword;
            } else {
                // Update user info if needed (but don't update password)
                $updateData = [
                    'name' => $validated['billing_name'],
                ];

                // Only update email if it's provided and different
                if (isset($validated['billing_email']) && $validated['billing_email'] !== $user->email) {
                    $updateData['email'] = $validated['billing_email'];
                }

                $user->update($updateData);

                // For existing users, don't update password and don't send password in SMS
                $tempPassword = null;
            }

            // Get course and batch
            $course = Course::find($validated['course_id']);
            $batch = Batch::where('id', $validated['batch_id'])->where('course_id', $course->id)->first();

            if (!$batch) {
                throw new \Exception('Selected batch not found or does not belong to this course');
            }

            // Calculate total price
            $subtotal = 0;
            $selectedItems = [];

            foreach ($validated['selected_subjects'] as $selectedSubject) {
                $subjectPrice = (float) $selectedSubject['subject_price'];
                $bookPrice = (float) ($selectedSubject['book_price'] ?? 0);
                $totalPrice = $subjectPrice + $bookPrice;
                $subtotal += $totalPrice;

                // Verify subject belongs to batch
                $subject = $batch->subjects()->where('subjects.id', $selectedSubject['subject_id'])->first();
                if (!$subject) {
                    throw new \Exception("Subject ID {$selectedSubject['subject_id']} does not belong to this batch");
                }

                $bookVersion = $selectedSubject['book_version'] ?? 'no_book';
                $bookMaterialId = $selectedSubject['book_material_id'] ?? null;

                $selectedItems[] = [
                    'subject_id' => $subject->id,
                    'subjectName' => $subject->name,
                    'subjectPrice' => $subjectPrice,
                    'book_material_id' => $bookMaterialId,
                    'bookVersion' => $bookVersion === 'no_book' ? 'No Book' : ucfirst(str_replace('_', ' ', $bookVersion)),
                    'bookPrice' => $bookPrice,
                    'price' => $totalPrice,
                ];
            }

            // Get discount and payment amounts
            $discountAmount = (float) $validated['discount_amount'];
            $paymentAmount = (float) $validated['payment_amount'];
            $courierCharge = (float) $validated['courier_charge'];
            $isCod = (bool) ($validated['is_cod'] ?? false);
            $codAmount = (float) ($validated['cod_amount'] ?? 0);

            // Purchase Total is the Grand Total (subtotal + courier - discount)
            $purchaseTotal = $subtotal + $courierCharge - $discountAmount;

            // Check if there are any physical books (books with price > 0 and not "No Book")
            $hasPhysicalProduct = false;
            foreach ($selectedItems as $item) {
                if (
                    isset($item['bookPrice']) && $item['bookPrice'] > 0 &&
                    isset($item['bookVersion']) && $item['bookVersion'] !== 'No Book'
                ) {
                    $hasPhysicalProduct = true;
                    break;
                }
            }

            // Create purchase with manual payment method
            $purchase = Purchase::create([
                'user_id' => $user->id,
                'item_type' => 'course',
                'item_id' => $course->id,
                'item_title' => $course->title,
                'items' => [
                    [
                        'type' => 'course',
                        'id' => $course->id,
                        'name' => $course->title,
                        'price' => $purchaseTotal,
                        'quantity' => 1,
                        'metadata' => [
                            'selectedItems' => $selectedItems,
                            '_user_temp_password' => $tempPassword,
                            'discount_amount' => $discountAmount,
                            'courier_charge' => $courierCharge,
                            'is_cod' => $isCod,
                            'cod_amount' => $codAmount,
                        ],
                    ]
                ],
                'subtotal' => $subtotal,
                'discount' => $discountAmount,
                'tax' => 0,
                'payment_processing_fee' => 0,
                'courier_charge' => $courierCharge,
                'total' => $purchaseTotal,
                'payment_method' => $isCod ? 'split' : 'manual',
                'payment_status' => 'completed',
                'status' => 'pending',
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

            // Create enrollment
            $existingEnrollment = Enrollment::where('user_id', $user->id)
                ->where('batch_id', $batch->id)
                ->first();

            if ($existingEnrollment) {
                $existingEnrollment->update([
                    'purchase_id' => $purchase->id,
                    'total_price' => $purchaseTotal,
                    'status' => 'active',
                    'admission_status' => 'active',
                    'payment_status' => 'completed',
                ]);
                $enrollment = $existingEnrollment;
            } else {
                $enrollment = Enrollment::create([
                    'user_id' => $user->id,
                    'course_id' => $course->id,
                    'batch_id' => $batch->id,
                    'purchase_id' => $purchase->id,
                    'total_price' => $purchaseTotal,
                    'status' => 'active',
                    'admission_status' => 'active',
                    'payment_status' => 'completed',
                    'enrolled_at' => now(),
                ]);

                // Increment course students count
                $course->increment('students');
            }

            // Create enrollment subjects
            foreach ($validated['selected_subjects'] as $selectedSubject) {
                $subjectId = $selectedSubject['subject_id'];
                $bookMaterialId = $selectedSubject['book_material_id'] ?? null;
                $bookVersion = 'no_book';

                if ($bookMaterialId) {
                    $material = BatchSubjectMaterial::find($bookMaterialId);
                    if ($material) {
                        $bookVersion = $material->book_version;
                    }
                } else {
                    $bookVersion = $this->normalizeBookVersion($selectedSubject['book_version'] ?? 'no_book');
                }

                $subjectPrice = (float) $selectedSubject['subject_price'];

                $existingEnrollmentSubject = EnrollmentSubject::where('enrollment_id', $enrollment->id)
                    ->where('subject_id', $subjectId)
                    ->first();

                if ($existingEnrollmentSubject) {
                    $existingEnrollmentSubject->update([
                        'selected_book_version' => $bookVersion,
                        'price_paid' => $subjectPrice,
                    ]);
                } else {
                    EnrollmentSubject::create([
                        'enrollment_id' => $enrollment->id,
                        'subject_id' => $subjectId,
                        'selected_book_version' => $bookVersion,
                        'price_paid' => $subjectPrice,
                    ]);
                }
            }

            DB::commit();

            // Mark books as COD if it's a split payment
            if ($isCod) {
                // Wait for Purchase::created event to finish creating purchaseItems
                // Refresh and load relations
                $purchase->refresh();
                $purchase->load('purchaseItems.book');

                foreach ($purchase->purchaseItems as $purchaseItem) {
                    if ($purchaseItem->item_type === 'course_book' && $purchaseItem->book) {
                        $purchaseItem->book->update(['is_cod' => true]);
                    }
                }
            }

            // Send SMS after transaction completes
            $this->sendAdmissionSms($purchase, $user, $tempPassword);

            return response()->json([
                'success' => true,
                'message' => 'Admission created successfully!',
                'enrollment_id' => $enrollment->id,
                'purchase_id' => $purchase->id,
            ]);

        } catch (\Illuminate\Validation\ValidationException $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $e->errors(),
            ], 422);
        } catch (\Illuminate\Database\QueryException $e) {
            DB::rollBack();

            // Check if it's a duplicate entry error
            if ($e->getCode() == 23000) {
                $errorMessage = $e->getMessage();

                // Check for duplicate email
                if (strpos($errorMessage, 'users_email_unique') !== false) {
                    return response()->json([
                        'success' => false,
                        'message' => 'The email address is already registered with another account.',
                        'errors' => [
                            'billing_email' => ['The email address is already registered with another account.']
                        ],
                    ], 422);
                }

                // Check for duplicate phone
                if (strpos($errorMessage, 'users_phone_unique') !== false) {
                    return response()->json([
                        'success' => false,
                        'message' => 'The phone number is already registered.',
                        'errors' => [
                            'billing_phone' => ['The phone number is already registered.']
                        ],
                    ], 422);
                }
            }

            Log::error('Custom admission creation failed: ' . $e->getMessage(), [
                'exception' => $e,
                'request' => $request->all(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Database error occurred. Please try again.',
            ], 500);
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Custom admission creation failed: ' . $e->getMessage(), [
                'exception' => $e,
                'request' => $request->all(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Failed to create admission: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Normalize book version to match enum values
     */
    private function normalizeBookVersion($bookVersion)
    {
        if (empty($bookVersion) || $bookVersion === 'No Book' || $bookVersion === 'no_book') {
            return 'no_book';
        }

        $normalized = strtolower(str_replace(' ', '_', $bookVersion));

        if (in_array($normalized, ['english_book', 'bangla_book', 'no_book'])) {
            return $normalized;
        }

        // Default to no_book if unrecognized
        return 'no_book';
    }

    /**
     * Send SMS after admission creation
     */
    private function sendAdmissionSms(Purchase $purchase, User $user, $password)
    {
        try {
            $phone = $user->phone;

            if (!$phone) {
                Log::warning('Cannot send admission SMS: No phone number', [
                    'user_id' => $user->id,
                    'purchase_id' => $purchase->id,
                ]);
                return;
            }

            // Format phone number for SMS API
            $phone = preg_replace('/[^0-9+]/', '', $phone);

            if (!str_starts_with($phone, '880')) {
                $phone = ltrim($phone, '+0');
                if (!str_starts_with($phone, '880')) {
                    $phone = '880' . $phone;
                }
            }

            // Format phone number for display in SMS (only if password is provided)
            $displayPhone = null;
            if ($password) {
                $displayPhone = preg_replace('/^88/', '', $phone);
                // $displayPhone = ltrim($displayPhone, '0');
            }

            // Send SMS using the same format as website admission
            // For manual payment, use 'manual' as the payment method for SMS
            $smsPaymentMethod = $purchase->payment_method; // 'manual' or 'split'
            $personName = $user->name ?? ($purchase->billing_name ?? 'N/A');

            // Calculate COD due amount if it's a split payment
            $codDueAmount = null;
            if ($purchase->payment_method === 'split') {
                $codDueAmount = 0;
                $purchase->refresh();
                $purchase->load('purchaseItems.book');
                foreach ($purchase->purchaseItems as $purchaseItem) {
                    if ($purchaseItem->book && $purchaseItem->book->is_cod) {
                        $codDueAmount += (float) $purchaseItem->book->book_price;
                    }
                }
                // Add courier charge to COD due
                $codDueAmount += (float) $purchase->courier_charge;
            }

            $items = is_array($purchase->items) ? $purchase->items : [];
            $sent = SmsService::sendOrderSmsFromTemplate(
                SmsService::TEMPLATE_COURSE,
                $phone,
                (float) ($purchase->total - ($codDueAmount ?? 0)), // Paid amount (Admission)
                $smsPaymentMethod,
                $displayPhone, // ID (mobile number) - null for existing users
                $password,  // Password - null for existing users
                $codDueAmount,  // COD due amount
                $purchase->id,  // Purchase ID
                $personName,    // Person's name
                [
                    'items_short' => SmsService::buildItemsShort($items),
                    'items_count' => (string) count($items),
                ]
            );

            $purchase->forceFill(['sms_sent_at' => now()])->save();

            if ($sent) {
                Log::info('Custom admission SMS sent successfully', [
                    'purchase_id' => $purchase->id,
                    'user_id' => $user->id,
                    'phone' => $phone,
                ]);
            } else {
                Log::warning('Failed to send custom admission SMS', [
                    'purchase_id' => $purchase->id,
                    'user_id' => $user->id,
                ]);
            }
        } catch (\Exception $e) {
            Log::error('Error sending custom admission SMS: ' . $e->getMessage(), [
                'purchase_id' => $purchase->id,
                'user_id' => $user->id,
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

    /**
     * Calculate courier charge based on thana and selected subjects
     */
    public function calculateCourierCharge(Request $request)
    {
        $thanaId = $request->input('billing_thana_id');
        $selectedSubjects = $request->input('selected_subjects', []);

        if (empty($thanaId)) {
            return response()->json(['courier_charge' => 0]);
        }

        // Count physical books
        $physicalBookCount = 0;
        foreach ($selectedSubjects as $subject) {
            $bookVersion = $subject['book_version'] ?? 'no_book';
            if ($bookVersion && $bookVersion !== 'no_book' && $bookVersion !== 'No Book') {
                $physicalBookCount++;
            }
        }

        if ($physicalBookCount === 0) {
            return response()->json(['courier_charge' => 0]);
        }

        // Determine if inside or outside Dhaka
        $isInsideDhaka = false;
        $insideDhakaThanasJson = SiteSetting::getValue('inside_dhaka_thanas');
        if ($insideDhakaThanasJson) {
            $insideDhakaThanas = json_decode($insideDhakaThanasJson, true);
            if (is_array($insideDhakaThanas)) {
                $isInsideDhaka = in_array($thanaId, $insideDhakaThanas);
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

        // Convert string values to numeric
        $minQuantity = $courierMinQuantity !== null ? (int) $courierMinQuantity : 0;
        $minAmount = $courierMinAmount !== null ? (float) $courierMinAmount : 0;
        $perItem = $courierPerItem !== null ? (float) $courierPerItem : 0;

        $courierCharge = 0;
        if ($physicalBookCount > 0) {
            if ($physicalBookCount <= $minQuantity) {
                // Use minimum charge
                $courierCharge = round($minAmount, 0);
            } else {
                // Minimum charge + additional items
                $additionalItems = $physicalBookCount - $minQuantity;
                $courierCharge = round($minAmount + ($additionalItems * $perItem), 0);
            }
        }

        return response()->json([
            'courier_charge' => $courierCharge,
            'is_inside_dhaka' => $isInsideDhaka,
            'book_count' => $physicalBookCount
        ]);
    }
}

