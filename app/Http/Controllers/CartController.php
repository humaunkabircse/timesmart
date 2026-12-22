<?php
namespace App\Http\Controllers;

use App\Models\Purchase;
use App\Support\HandnotePurchase;
use App\Models\VideoLectureVersion;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;

class CartController extends Controller
{
    /**
     * Get cart items from session
     */
    public function index()
    {
        $cart = Session::get('cart', []);

        $items     = [];
        $total     = 0;
        $itemCount = 0;

        foreach ($cart as $item) {
            // Validate item structure
            if (!isset($item['price']) || !isset($item['quantity'])) {
                continue; // Skip invalid items
            }
            
            $itemPrice = (float) ($item['price'] ?? 0);
            $itemQuantity = (int) ($item['quantity'] ?? 1);
            
            $items[] = $item;
            $total += $itemPrice * $itemQuantity;
            $itemCount += $itemQuantity;
        }

        return response()->json([
            'items'      => $items,
            'total'      => $total,
            'item_count' => $itemCount,
        ]);
    }

    /**
     * Add item to cart
     */
    public function add(Request $request)
    {
        $request->validate([
            'item_type'  => 'required|in:course,soft-copy-handnote,print-copy-handnote,handnote-book,video-lecture-version',
            'item_id'    => 'required|integer',
            'item_title' => 'required|string',
            'item_image' => 'nullable|string',
            'price'      => 'required|numeric|min:0', // Allow 0 for free courses
            'quantity'   => 'nullable|integer|min:1',
            'metadata'   => 'nullable|array',
        ]);

        $cart = Session::get('cart', []);

        // Create unique key for cart item
        $key = $request->item_type . '_' . $request->item_id;

        // If metadata exists, use it to create unique key (for course selections)

        // If metadata exists, use it to create unique key (for course selections, handnote versions)
        if ($request->metadata) {
            $key .= '_' . md5(json_encode($request->metadata));
        }

        // Check if item already exists
        if (isset($cart[$key])) {
            // For handnotes, handnote books, and video lecture versions, replace quantity instead of adding
            if (in_array($request->item_type, ['soft-copy-handnote', 'print-copy-handnote', 'handnote-book', 'video-lecture-version'])) {
                $cart[$key]['quantity'] = $request->quantity ?? 1;
            } else {
                // For other items (like courses), add to quantity
                $cart[$key]['quantity'] += $request->quantity ?? 1;
            }
        } else {
            // Add new item
            $cart[$key] = [
                'key'        => $key,
                'item_type'  => $request->item_type,
                'item_id'    => $request->item_id,
                'item_title' => $request->item_title,
                'item_image' => $request->item_image,
                'price'      => $request->price,
                'quantity'   => $request->quantity ?? 1,
                'metadata'   => $request->metadata ?? [],
            ];
        }

        Session::put('cart', $cart);

        return $this->index();
    }

    /**
     * Remove item from cart
     */
    public function remove(Request $request)
    {
        $request->validate([
            'key' => 'required|string',
        ]);

        $cart = Session::get('cart', []);

        if (isset($cart[$request->key])) {
            unset($cart[$request->key]);
            Session::put('cart', $cart);
        }

        return $this->index();
    }

    /**
     * Update item quantity
     */
    public function update(Request $request)
    {
        $request->validate([
            'key'      => 'required|string',
            'quantity' => 'required|integer|min:1',
        ]);

        $cart = Session::get('cart', []);

        if (isset($cart[$request->key])) {
            $cart[$request->key]['quantity'] = $request->quantity;
            Session::put('cart', $cart);
        }

        return $this->index();
    }

    /**
     * Clear cart
     */
    public function clear()
    {
        Session::forget('cart');

        return response()->json([
            'items'      => [],
            'total'      => 0,
            'item_count' => 0,
        ]);
    }

    /**
     * Show cart/checkout page
     */
    public function show()
    {
        $cart = Session::get('cart', []);

        $items     = [];
        $total     = 0;
        $itemCount = 0;

        foreach ($cart as $item) {
            // Validate item structure
            if (!isset($item['price']) || !isset($item['quantity'])) {
                continue; // Skip invalid items
            }
            
            $itemPrice = (float) ($item['price'] ?? 0);
            $itemQuantity = (int) ($item['quantity'] ?? 1);
            
            $items[] = $item;
            $total += $itemPrice * $itemQuantity;
            $itemCount += $itemQuantity;
        }

        return Inertia::render('Cart/Checkout', [
            'cart' => [
                'items'      => $items,
                'total'      => $total,
                'item_count' => $itemCount,
            ],
        ]);
    }

    /**
     * Create purchase from cart items and return purchase ID for payment
     */
    public function checkout(Request $request)
    {
        $user = Auth::user();

        if (! $user) {
            return response()->json([
                'success' => false,
                'message' => 'You must be logged in to checkout',
            ], 401);
        }

        $cart = Session::get('cart', []);

        if (empty($cart)) {
            return response()->json([
                'success' => false,
                'message' => 'Your cart is empty',
            ], 400);
        }

        // Calculate totals
        $subtotal     = 0;
        $items        = [];
        $itemTitles   = [];
        $hasCourses       = false;
        $hasHandnotes     = false;
        $hasVideoLectures = false;

        foreach ($cart as $item) {
            $itemTotal = $item['price'] * $item['quantity'];
            $subtotal += $itemTotal;

            if ($item['item_type'] === 'course') {
                $hasCourses = true;
            } elseif (in_array($item['item_type'], ['soft-copy-handnote', 'print-copy-handnote', 'handnote-book'])) {
                $hasHandnotes = true;
            } elseif ($item['item_type'] === 'video-lecture-version') {
                $hasVideoLectures = true;
            }

            $metadata = $item['metadata'] ?? [];
            if ($item['item_type'] === 'video-lecture-version') {
                $metadata = $this->enrichVideoLectureMetadata($item['item_id'], $metadata);
            }

            $items[] = [
                'item_type'  => $item['item_type'],
                'item_id'    => $item['item_id'],
                'item_title' => $item['item_title'],
                'price'      => $item['price'],
                'quantity'   => $item['quantity'],
                'total'      => $itemTotal,
                'metadata'   => $metadata,
            ];

            $itemTitles[] = $item['item_title'] . ' (x' . $item['quantity'] . ')';
        }

        if (! $hasCourses && ! $hasHandnotes && ! $hasVideoLectures) {
            return response()->json([
                'success' => false,
                'message' => 'No valid items found in cart',
            ], 400);
        }

        $discount = 0;
        $tax      = 0;
        $total    = $subtotal - $discount + $tax;

        // Determine item type for purchase
        $typeFlags = (int) $hasCourses + (int) $hasHandnotes + (int) $hasVideoLectures;
        $purchaseItemType = 'mixed';
        if ($typeFlags === 1) {
            if ($hasCourses) {
                $purchaseItemType = 'course';
            } elseif ($hasHandnotes) {
                $purchaseItemType = 'handnote';
            } else {
                $purchaseItemType = 'video_lecture';
            }
        }

        // Check if purchase has print_copy handnotes (needs shipping)
        $hasPrintCopy = false;
        if ($hasHandnotes && !empty($items)) {
            foreach ($items as $item) {
                // Check metadata for book_type
                if (isset($item['metadata']['book_type']) && $item['metadata']['book_type'] === 'print_copy') {
                    $hasPrintCopy = true;
                    break;
                }
                // Also check item_type for backward compatibility
                if (isset($item['item_type']) && $item['item_type'] === 'print-copy-handnote') {
                    $hasPrintCopy = true;
                    break;
                }
            }
        }

        // Get user's temporary password from session to store in purchase
        $tempPassword = Session::get('user_temp_password_' . $user->id);
        
        // Store password in purchase metadata (in first item's metadata)
        if ($tempPassword && !empty($items)) {
            if (!isset($items[0]['metadata'])) {
                $items[0]['metadata'] = [];
            }
            $items[0]['metadata']['_user_temp_password'] = $tempPassword;
        }

        // Enrich handnote metadata and snapshot the sold PDF path (no per-user copy).
        $items = HandnotePurchase::enrichItemsMetadata($items);

        // Use database transaction to prevent race conditions
        $isNewPurchase = true;
        $purchase      = \Illuminate\Support\Facades\DB::transaction(function () use ($user, $purchaseItemType, $itemTitles, $items, $subtotal, $discount, $tax, $total, $hasPrintCopy, &$isNewPurchase) {
            // Create new purchase record (duplicate purchases are now allowed)
            $purchaseData = [
                'user_id'        => $user->id,
                'item_type'      => $purchaseItemType,
                'item_id'        => null, // Multiple items, so null
                'item_title'     => implode(', ', $itemTitles),
                'items'          => $items,
                'subtotal'       => $subtotal,
                'discount'       => $discount,
                'tax'            => $tax,
                'total'          => $total,
                'payment_method' => 'card',
                'payment_status' => 'pending',
                'status'         => 'pending',
                'purchased_at'   => now(),
            ];

            // Set shipping_status to pending for purchases with print_copy handnotes
            if ($hasPrintCopy) {
                $purchaseData['shipping_status'] = 'pending';
            }

            return Purchase::create($purchaseData);
        });

        // Don't clear cart - let user keep items until payment is successful
        // Cart will be cleared only after confirmed payment success

        return response()->json([
            'success'     => true,
            'purchase_id' => $purchase->id,
            'message'     => 'Purchase created successfully',
        ]);
    }

    /**
     * Enroll directly in a course (bypassing cart)
     */
    public function enrollNow(Request $request)
    {
        $user = Auth::user();

        if (! $user) {
            return response()->json([
                'success' => false,
                'message' => 'You must be logged in to enroll',
            ], 401);
        }

        $request->validate([
            'course_id'                         => 'required|exists:courses,id',
            'batch_id'                          => 'nullable|exists:batches,id',
            'selected_subjects'                 => 'nullable|array',
            'selected_subjects.*.subject_id'    => 'nullable|exists:subjects,id',
            'selected_subjects.*.subject_index' => 'nullable|integer|min:0',
            'selected_subjects.*.subject_name'  => 'nullable|string|max:255',
            'selected_subjects.*.subject_price' => 'nullable|numeric|min:0',
            'selected_subjects.*.book_version'  => 'nullable|string|max:255',
            'selected_subjects.*.book_price'    => 'nullable|numeric|min:0',
        ]);

        $course = \App\Models\Course::findOrFail($request->course_id);

        // Get first active batch if batch_id not provided
        $batch = $request->batch_id
            ? \App\Models\Batch::findOrFail($request->batch_id)
            : $course->activeBatches()->first();

        if (! $batch) {
            return response()->json([
                'success' => false,
                'message' => 'No active batch available for this course',
            ], 400);
        }

        // Calculate price
        $totalPrice         = 0;
        $selectedSubjects   = $request->selected_subjects ?? [];
        $items              = [];
        $itemTitles         = [];
        $enrollmentSubjects = [];

        if ($course->type === 'with_subjects' && ! empty($selectedSubjects)) {
            // Get subjects from the batch
            $batchSubjects = $batch->subjects()->orderBy('order')->get();

            foreach ($selectedSubjects as $subjectData) {
                // Try to find subject by ID first, then by name/index
                $subject = null;
                if (isset($subjectData['subject_id'])) {
                    $subject = \App\Models\Subject::find($subjectData['subject_id']);
                } elseif (isset($subjectData['subject_index'])) {
                    $subject = $batchSubjects->get($subjectData['subject_index']);
                } elseif (isset($subjectData['subject_name'])) {
                    $subject = $batchSubjects->firstWhere('name', $subjectData['subject_name']);
                }

                if ($subject && $subject->batch_id === $batch->id) {
                    $subjectPrice = $subject->price;
                    $bookPrice    = $subjectData['book_price'] ?? 0;
                    $itemTotal    = $subjectPrice + $bookPrice;
                    $totalPrice += $itemTotal;

                    $items[] = [
                        'item_type'  => 'course_subject',
                        'item_id'    => $subject->id,
                        'item_title' => $subject->name,
                        'price'      => $itemTotal,
                        'quantity'   => 1,
                        'total'      => $itemTotal,
                        'metadata'   => [
                            'subject_id'    => $subject->id,
                            'book_version'  => $subjectData['book_version'] ?? null,
                            'book_price'    => $bookPrice,
                            'subject_price' => $subjectPrice,
                        ],
                    ];

                    $itemTitles[] = $subject->name;

                    $enrollmentSubjects[] = [
                        'subject_id'    => $subject->id,
                        'book_version'  => $subjectData['book_version'] ?? null,
                        'subject_price' => $subjectPrice,
                        'book_price'    => $bookPrice,
                    ];
                }
            }
        } else {
                             // Simple course - no subjects
            $totalPrice = 0; // Free or fixed price courses
            $items[]    = [
                'item_type'  => 'course',
                'item_id'    => $course->id,
                'item_title' => $course->title,
                'price'      => 0,
                'quantity'   => 1,
                'total'      => 0,
                'metadata'   => [],
            ];
            $itemTitles[] = $course->title;
        }

        // Store enrollment data in items metadata
        $enrollmentMetadata = [
            'course_id'         => $course->id,
            'batch_id'          => $batch->id,
            'selected_subjects' => $enrollmentSubjects,
        ];

        // Add enrollment metadata to first item
        if (! empty($items)) {
            $items[0]['metadata']['_enrollment_data'] = $enrollmentMetadata;
        }

        // Get user's temporary password from session to store in purchase
        $tempPassword = Session::get('user_temp_password_' . $user->id);
        
        // Store password in purchase metadata (in first item's metadata)
        if ($tempPassword && !empty($items)) {
            if (!isset($items[0]['metadata'])) {
                $items[0]['metadata'] = [];
            }
            $items[0]['metadata']['_user_temp_password'] = $tempPassword;
        }

        // Use database transaction to prevent race conditions
        $purchase = \Illuminate\Support\Facades\DB::transaction(function () use ($user, $course, $itemTitles, $items, $totalPrice) {
            // Create purchase record (duplicate purchases are now allowed)
            return Purchase::create([
                'user_id'        => $user->id,
                'item_type'      => 'course',
                'item_id'        => $course->id,
                'item_title'     => implode(', ', $itemTitles) ?: $course->title,
                'items'          => $items,
                'subtotal'       => $totalPrice,
                'discount'       => 0,
                'tax'            => 0,
                'total'          => $totalPrice,
                'payment_method' => 'card',
                'payment_status' => 'pending',
                'status'         => 'pending',
                'purchased_at'   => now(),
            ]);
        });

        return response()->json([
            'success'     => true,
            'purchase_id' => $purchase->id,
            'message'     => 'Enrollment initiated successfully',
        ]);
    }

    /**
     * Show purchase summary page
     */
    public function purchaseSummary(Request $request)
    {
        $purchaseId = $request->get('purchase_id');
        $courseId = $request->get('course_id');

        return Inertia::render('PurchaseSummary', [
            'purchase_id' => $purchaseId,
            'course_id' => $courseId,
        ]);
    }

    /**
     * Get purchase summary data for API
     */
    public function getPurchaseSummary($purchaseId)
    {
        $user = Auth::user();
        $purchase = Purchase::where('id', $purchaseId)
            ->where('user_id', $user->id)
            ->firstOrFail();

        // Format purchase data for summary
        $purchaseData = [
            'purchase_id' => $purchase->id,
            'course_title' => $purchase->item_title,
            'course_description' => '',
            'course_image' => null,
            'selected_subjects' => [],
            'enrolled_subjects' => [],
            'ordered_books' => [],
            'subtotal' => $purchase->subtotal,
            'discount' => $purchase->discount,
            'tax' => $purchase->tax,
            'total' => $purchase->total,
            'user' => [
                'name' => $user->name,
                'phone' => $user->phone ?? '',
                'address' => $user->address ?? '',
            ],
        ];

        // If purchase has items, extract course info
        if ($purchase->items && is_array($purchase->items) && !empty($purchase->items)) {
            $firstItem = $purchase->items[0];
            
            // Get course info if available
            if ($purchase->item_type === 'course' && $purchase->item_id) {
                $course = \App\Models\Course::find($purchase->item_id);
                if ($course) {
                    $purchaseData['course_title'] = $course->title;
                    $purchaseData['course_description'] = $course->description ?? '';
                    $purchaseData['course_image'] = $course->image ? \Illuminate\Support\Facades\Storage::url($course->image) : null;
                }
            }

            // Extract enrolled subjects and ordered books separately
            $selectedSubjects = [];
            $enrolledSubjects = [];
            $orderedBooks = [];
            
            // Track processed subjects to avoid duplicates
            $processedSubjects = [];
            $processedBooks = [];
            
            // Get batch_id from enrollment metadata for fetching book materials
            $batchId = null;
            $hasEnrollmentData = false;
            if (!empty($purchase->items)) {
                $firstItem = $purchase->items[0];
                if (isset($firstItem['metadata']['_enrollment_data']['batch_id'])) {
                    $batchId = $firstItem['metadata']['_enrollment_data']['batch_id'];
                }
                // Check if any item has enrollment data
                foreach ($purchase->items as $item) {
                    if (isset($item['metadata']['_enrollment_data']['selected_subjects'])) {
                        $hasEnrollmentData = true;
                        break;
                    }
                }
            }
            
            // Fallback: Get batch_id from course if available
            if (!$batchId && $purchase->item_type === 'course' && $purchase->item_id) {
                $course = \App\Models\Course::find($purchase->item_id);
                if ($course) {
                    $batch = $course->activeBatches()->first();
                    if ($batch) {
                        $batchId = $batch->id;
                    }
                }
            }
            
            foreach ($purchase->items as $item) {
                if (isset($item['metadata']['_enrollment_data']['selected_subjects'])) {
                    foreach ($item['metadata']['_enrollment_data']['selected_subjects'] as $subjectData) {
                        $subjectId = $subjectData['subject_id'] ?? null;
                        $subjectPrice = $subjectData['subject_price'] ?? 0;
                        $bookVersion = $subjectData['book_version'] ?? null;
                        $bookPrice = $subjectData['book_price'] ?? 0;
                        
                        // Get subject name from database
                        $subjectName = 'N/A';
                        $bookTitle = null;
                        if ($subjectId) {
                            $subject = \App\Models\Subject::find($subjectId);
                            if ($subject) {
                                $subjectName = $subject->name;
                                
                                // Get book title if book_version and batch_id are available
                                if ($bookVersion && $bookVersion !== 'no_book' && $batchId) {
                                    $bookMaterial = \App\Models\BatchSubjectMaterial::where('batch_id', $batchId)
                                        ->where('subject_id', $subjectId)
                                        ->where('book_version', $bookVersion)
                                        ->first();
                                    if ($bookMaterial && $bookMaterial->title) {
                                        $bookTitle = $bookMaterial->title;
                                    } else {
                                        // Fallback to readable version name
                                        $bookTitle = $bookVersion === 'english_book' ? 'English' : ($bookVersion === 'bangla_book' ? 'Bangla' : $bookVersion);
                                    }
                                }
                            }
                        }
                        
                        // Create unique key for subject
                        $subjectKey = $subjectId ? "subject_{$subjectId}" : null;
                        
                        // Add to enrolled subjects if subject price > 0 and subject name is valid and not already processed
                        if ($subjectPrice > 0 && $subjectName !== 'N/A' && $subjectKey && !isset($processedSubjects[$subjectKey])) {
                            $enrolledSubjects[] = [
                                'subject_id' => $subjectId,
                                'subject_name' => $subjectName,
                                'price' => $subjectPrice,
                            ];
                            $processedSubjects[$subjectKey] = true;
                        }
                        
                        // Create unique key for book (subject + book_version)
                        $bookKey = $subjectId && $bookVersion ? "book_{$subjectId}_{$bookVersion}" : null;
                        
                        // Add to ordered books if book price > 0 and book version is valid and not already processed
                        if ($bookPrice > 0 && $bookVersion && $bookVersion !== 'no_book' && $subjectName !== 'N/A' && $bookKey && !isset($processedBooks[$bookKey])) {
                            $orderedBooks[] = [
                                'subject_id' => $subjectId,
                                'subject_name' => $subjectName,
                                'book_version' => $bookTitle ?: ($bookVersion === 'english_book' ? 'English' : ($bookVersion === 'bangla_book' ? 'Bangla' : $bookVersion)),
                                'book_version_code' => $bookVersion,
                                'price' => $bookPrice,
                            ];
                            $processedBooks[$bookKey] = true;
                        }
                        
                        // Keep for backward compatibility
                        $selectedSubjects[] = [
                            'subject_name' => $subjectName,
                            'subject_price' => $subjectPrice,
                            'book_version' => $bookTitle ?: ($bookVersion === 'english_book' ? 'English' : ($bookVersion === 'bangla_book' ? 'Bangla' : $bookVersion)),
                            'book_price' => $bookPrice,
                        ];
                    }
                } elseif ($item['item_type'] === 'course_subject' && !$hasEnrollmentData) {
                    // Handle course_subject items
                    $subjectName = $item['item_title'] ?? 'N/A';
                    $subjectId = $item['item_id'] ?? ($item['metadata']['subject_id'] ?? null);
                    // Get subject_price from metadata, or calculate from total - book_price
                    $bookPrice = $item['metadata']['book_price'] ?? 0;
                    $subjectPrice = $item['metadata']['subject_price'] ?? (($item['price'] ?? 0) - $bookPrice);
                    $bookVersion = $item['metadata']['book_version'] ?? null;
                    
                    // If subject name is N/A, try to get it from database
                    if ($subjectName === 'N/A' && $subjectId) {
                        $subject = \App\Models\Subject::find($subjectId);
                        if ($subject) {
                            $subjectName = $subject->name;
                        }
                    }
                    
                    // Get book title if available
                    $bookTitle = null;
                    if ($bookVersion && $bookVersion !== 'no_book' && $batchId && $subjectId) {
                        $bookMaterial = \App\Models\BatchSubjectMaterial::where('batch_id', $batchId)
                            ->where('subject_id', $subjectId)
                            ->where('book_version', $bookVersion)
                            ->first();
                        if ($bookMaterial && $bookMaterial->title) {
                            $bookTitle = $bookMaterial->title;
                        } else {
                            // Fallback to readable version name
                            $bookTitle = $bookVersion === 'english_book' ? 'English' : ($bookVersion === 'bangla_book' ? 'Bangla' : $bookVersion);
                        }
                    }
                    
                    // Create unique key for subject
                    $subjectKey = $subjectId ? "subject_{$subjectId}" : null;
                    
                    // Add to enrolled subjects if subject price > 0 and subject name is valid and not already processed
                    if ($subjectPrice > 0 && $subjectName !== 'N/A' && $subjectKey && !isset($processedSubjects[$subjectKey])) {
                        $enrolledSubjects[] = [
                            'subject_id' => $subjectId,
                            'subject_name' => $subjectName,
                            'price' => $subjectPrice,
                        ];
                        $processedSubjects[$subjectKey] = true;
                    }
                    
                    // Create unique key for book (subject + book_version)
                    $bookKey = $subjectId && $bookVersion ? "book_{$subjectId}_{$bookVersion}" : null;
                    
                    // Add to ordered books if book price > 0 and book version is valid and not already processed
                    if ($bookPrice > 0 && $bookVersion && $bookVersion !== 'no_book' && $subjectName !== 'N/A' && $bookKey && !isset($processedBooks[$bookKey])) {
                        $orderedBooks[] = [
                            'subject_id' => $subjectId,
                            'subject_name' => $subjectName,
                            'book_version' => $bookTitle ?: ($bookVersion === 'english_book' ? 'English' : ($bookVersion === 'bangla_book' ? 'Bangla' : $bookVersion)),
                            'book_version_code' => $bookVersion,
                            'price' => $bookPrice,
                        ];
                        $processedBooks[$bookKey] = true;
                    }
                    
                    // Keep for backward compatibility
                    $selectedSubjects[] = [
                        'subject_name' => $subjectName,
                        'subject_price' => $subjectPrice,
                        'book_version' => $bookTitle ?: ($bookVersion === 'english_book' ? 'English' : ($bookVersion === 'bangla_book' ? 'Bangla' : $bookVersion)),
                        'book_price' => $bookPrice,
                    ];
                }
            }
            
            $purchaseData['selected_subjects'] = $selectedSubjects;
            $purchaseData['enrolled_subjects'] = $enrolledSubjects;
            $purchaseData['ordered_books'] = $orderedBooks;
        }

        return response()->json([
            'success' => true,
            'purchase' => $purchaseData,
        ]);
    }

    /**
     * Get course purchase summary (creates purchase if needed)
     */
    public function getCoursePurchaseSummary($courseId, Request $request)
    {
        $user = Auth::user();
        $course = \App\Models\Course::findOrFail($courseId);

        // Get selected subjects from request (can be JSON string or array)
        $selectedSubjectsInput = $request->input('selected_subjects', []);
        $selectedSubjects = [];
        
        // Handle both JSON string and array formats
        if (is_string($selectedSubjectsInput)) {
            $decoded = json_decode($selectedSubjectsInput, true);
            if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
                $selectedSubjects = $decoded;
            }
        } elseif (is_array($selectedSubjectsInput)) {
            $selectedSubjects = $selectedSubjectsInput;
        }

        // Delete all old pending purchases for this course to prevent accumulation
        Purchase::where('user_id', $user->id)
            ->where('item_type', 'course')
            ->where('item_id', $course->id)
            ->where('payment_status', 'pending')
            ->delete();

        // Create new purchase (similar to enrollNow but return summary instead of proceeding to payment)
        $batch = $course->activeBatches()->first();
        if (!$batch) {
            return response()->json([
                'success' => false,
                'message' => 'No active batch available for this course',
            ], 400);
        }

        // Calculate price and items
        $totalPrice = 0;
        $items = [];
        $itemTitles = [];
        $enrollmentSubjects = [];

        if ($course->type === 'with_subjects' && !empty($selectedSubjects)) {
            $batchSubjects = $batch->subjects()->orderBy('order')->get();

            foreach ($selectedSubjects as $subjectData) {
                $subject = null;
                if (isset($subjectData['subject_id'])) {
                    $subject = \App\Models\Subject::find($subjectData['subject_id']);
                } elseif (isset($subjectData['subject_index'])) {
                    $subject = $batchSubjects->get($subjectData['subject_index']);
                } elseif (isset($subjectData['subject_name'])) {
                    $subject = $batchSubjects->firstWhere('name', $subjectData['subject_name']);
                }

                if ($subject && $subject->batch_id === $batch->id) {
                    $subjectPrice = $subject->price;
                    $bookPrice = $subjectData['book_price'] ?? 0;
                    $itemTotal = $subjectPrice + $bookPrice;
                    $totalPrice += $itemTotal;

                    $items[] = [
                        'item_type' => 'course_subject',
                        'item_id' => $subject->id,
                        'item_title' => $subject->name,
                        'price' => $itemTotal,
                        'quantity' => 1,
                        'total' => $itemTotal,
                        'metadata' => [
                            'subject_id' => $subject->id,
                            'book_version' => $subjectData['book_version'] ?? null,
                            'book_price' => $bookPrice,
                            'subject_price' => $subjectPrice,
                        ],
                    ];

                    $itemTitles[] = $subject->name;
                    $enrollmentSubjects[] = [
                        'subject_id' => $subject->id,
                        'book_version' => $subjectData['book_version'] ?? null,
                        'subject_price' => $subjectPrice,
                        'book_price' => $bookPrice,
                    ];
                }
            }
        } else {
            // Simple course
            $items[] = [
                'item_type' => 'course',
                'item_id' => $course->id,
                'item_title' => $course->title,
                'price' => 0,
                'quantity' => 1,
                'total' => 0,
                'metadata' => [],
            ];
            $itemTitles[] = $course->title;
        }

        // Add enrollment metadata
        $enrollmentMetadata = [
            'course_id' => $course->id,
            'batch_id' => $batch->id,
            'selected_subjects' => $enrollmentSubjects,
        ];

        if (!empty($items)) {
            $items[0]['metadata']['_enrollment_data'] = $enrollmentMetadata;
        }

        // Get user's temporary password from session to store in purchase
        $tempPassword = Session::get('user_temp_password_' . $user->id);
        
        // Store password in purchase metadata (in first item's metadata)
        if ($tempPassword && !empty($items)) {
            if (!isset($items[0]['metadata'])) {
                $items[0]['metadata'] = [];
            }
            $items[0]['metadata']['_user_temp_password'] = $tempPassword;
        }

        // Create purchase
        $purchase = Purchase::create([
            'user_id' => $user->id,
            'item_type' => 'course',
            'item_id' => $course->id,
            'item_title' => implode(', ', $itemTitles) ?: $course->title,
            'items' => $items,
            'subtotal' => $totalPrice,
            'discount' => 0,
            'tax' => 0,
            'total' => $totalPrice,
            'payment_method' => 'card',
            'payment_status' => 'pending',
            'status' => 'pending',
            'purchased_at' => now(),
        ]);

        // Return purchase summary
        return $this->getPurchaseSummary($purchase->id);
    }

    /**
     * Cancel/delete a pending purchase
     */
    public function cancelPurchase($purchaseId)
    {
        $user = Auth::user();
        $purchase = Purchase::where('id', $purchaseId)
            ->where('user_id', $user->id)
            ->where('payment_status', 'pending')
            ->first();

        if (!$purchase) {
            return response()->json([
                'success' => false,
                'message' => 'Purchase not found or already processed',
            ], 404);
        }

        $purchase->delete();

        return response()->json([
            'success' => true,
            'message' => 'Pending purchase cancelled successfully',
        ]);
    }

    /**
     * Remove item (subject or book) from purchase
     */
    public function removeItem($purchaseId, Request $request)
    {
        $user = Auth::user();
        $purchase = Purchase::where('id', $purchaseId)
            ->where('user_id', $user->id)
            ->where('payment_status', 'pending')
            ->first();

        if (!$purchase) {
            return response()->json([
                'success' => false,
                'message' => 'Purchase not found or already processed',
            ], 404);
        }

        $type = $request->input('type'); // 'subject' or 'book'
        $subjectId = $request->input('subject_id');
        $bookVersion = $request->input('book_version');

        if (!$type || !$subjectId) {
            return response()->json([
                'success' => false,
                'message' => 'Missing required parameters',
            ], 400);
        }

        $items = $purchase->items ?? [];
        $updatedItems = [];
        $totalPrice = 0;
        $updatedEnrollmentSubjects = [];
        $hasEnrollmentData = false;
        $enrollmentDataItemIndex = null;

        // First pass: find enrollment data and update it
        foreach ($items as $index => $item) {
            if (isset($item['metadata']['_enrollment_data']['selected_subjects'])) {
                $hasEnrollmentData = true;
                $enrollmentDataItemIndex = $index;
                $selectedSubjects = $item['metadata']['_enrollment_data']['selected_subjects'];
                
                foreach ($selectedSubjects as $subjData) {
                    if ($subjData['subject_id'] == $subjectId) {
                        if ($type === 'subject') {
                            // Skip this subject entirely
                            continue;
                        } elseif ($type === 'book' && isset($subjData['book_version']) && $subjData['book_version'] === $bookVersion) {
                            // Remove only the book
                            $subjData['book_price'] = 0;
                            $subjData['book_version'] = null;
                            $updatedEnrollmentSubjects[] = $subjData;
                        } else {
                            // Keep as is
                            $updatedEnrollmentSubjects[] = $subjData;
                        }
                    } else {
                        // Keep other subjects
                        $updatedEnrollmentSubjects[] = $subjData;
                    }
                }
                break;
            }
        }

        // Second pass: update items
        foreach ($items as $index => $item) {
            if ($item['item_type'] === 'course_subject' && isset($item['metadata']['subject_id']) && $item['metadata']['subject_id'] == $subjectId) {
                // This is the subject to process
                $itemSubjectPrice = $item['metadata']['subject_price'] ?? 0;
                $itemBookPrice = $item['metadata']['book_price'] ?? 0;
                $itemBookVersion = $item['metadata']['book_version'] ?? null;

                if ($type === 'subject') {
                    // Remove entire subject (both subject and book)
                    // Skip this item entirely
                    continue;
                } elseif ($type === 'book' && $itemBookVersion === $bookVersion) {
                    // Remove only the book, keep the subject
                    $item['price'] = $itemSubjectPrice;
                    $item['total'] = $itemSubjectPrice;
                    $item['metadata']['book_price'] = 0;
                    $item['metadata']['book_version'] = null;
                    $totalPrice += $itemSubjectPrice;
                } else {
                    // Keep the item as is
                    $totalPrice += $item['price'] ?? 0;
                }
            } else {
                // Keep other items
                $totalPrice += $item['price'] ?? 0;
            }
            
            // Update enrollment data if this is the item with enrollment metadata
            if ($hasEnrollmentData && $index === $enrollmentDataItemIndex) {
                $item['metadata']['_enrollment_data']['selected_subjects'] = $updatedEnrollmentSubjects;
            }
            
            $updatedItems[] = $item;
        }

        // Update purchase
        $purchase->items = $updatedItems;
        $purchase->subtotal = $totalPrice;
        $purchase->total = $totalPrice; // Assuming no discount/tax for now
        
        // Update item_title
        $itemTitles = [];
        foreach ($updatedItems as $item) {
            if (isset($item['item_title'])) {
                $itemTitles[] = $item['item_title'];
            }
        }
        $purchase->item_title = implode(', ', $itemTitles);
        
        $purchase->save();

        // Return updated purchase summary
        return $this->getPurchaseSummary($purchaseId);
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
