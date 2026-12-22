<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Enrollment;
use App\Models\ClassRoutine;
use App\Models\Purchase;
use App\Support\HandnotePurchase;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;

class StudentDashboardController extends Controller
{


    public function index(Request $request)
    {
        $user = Auth::user();

        // Process any completed purchases that don't have active enrollments
        // This handles cases where purchases were completed but enrollments weren't created/activated
        $this->processCompletedPurchases($user);

        // Get current batch from session
        $currentBatchId = $request->session()->get('current_batch_id');

        // Get enrollments for the student, filtered by current batch if set
        // Only show active admissions (created after successful payment)
        $enrollmentsQuery = Enrollment::with(['course', 'batch', 'enrollmentSubjects'])
            ->where('user_id', $user->id)
            ->where('admission_status', 'active');

        if ($currentBatchId) {
            $enrollmentsQuery->where('batch_id', $currentBatchId);
        }

        $enrollments = $enrollmentsQuery->orderBy('enrolled_at', 'desc')->get();

        // If no active admissions, student can still access dashboard but won't see course content
        // Admissions are created automatically when payment is successful

        // Get enrolled subject IDs from all enrollments
        $enrolledSubjectIds = $enrollments->flatMap(function ($enrollment) {
            return $enrollment->enrollmentSubjects->pluck('subject_id');
        })->unique()->filter()->toArray();

        // Get upcoming classes from enrolled batches, filtered by enrolled subjects
        // Filter to only the latest course (first one because of orderBy 'desc')
        $latestEnrollment = $enrollments->first();
        $batchIds = $latestEnrollment ? [$latestEnrollment->batch_id] : [];
        // query for today's classes
        // Include routines for enrolled subjects OR batch-level routines (subject_id is null)
        $todaysClassesQuery = ClassRoutine::with(['batch.course', 'subject'])
            ->whereIn('batch_id', $batchIds)
            ->where('class_date', Carbon::today());

        if (!empty($enrolledSubjectIds)) {
            $todaysClassesQuery->where(function ($query) use ($enrolledSubjectIds) {
                $query->whereIn('subject_id', $enrolledSubjectIds)
                    ->orWhereNull('subject_id');
            });
        } else {
            $todaysClassesQuery->whereNull('subject_id');
        }

        $todaysClasses = $todaysClassesQuery
            ->orderBy('start_time')
            ->get();

        // query for upcoming classes
        // Include routines for enrolled subjects OR batch-level routines (subject_id is null)
        $upcomingClassesQuery = ClassRoutine::with(['batch.course', 'subject'])
            ->whereIn('batch_id', $batchIds)
            ->where('class_date', '>', Carbon::today());

        if (!empty($enrolledSubjectIds)) {
            $upcomingClassesQuery->where(function ($query) use ($enrolledSubjectIds) {
                $query->whereIn('subject_id', $enrolledSubjectIds)
                    ->orWhereNull('subject_id');
            });
        } else {
            $upcomingClassesQuery->whereNull('subject_id');
        }

        $upcomingClasses = $upcomingClassesQuery
            ->orderBy('class_date')
            ->orderBy('start_time')
            ->limit(5)
            ->get();





        // Get enrollments with courier slips for display
        $enrollmentsWithCourierSlips = $enrollments->filter(function ($enrollment) {
            return !empty($enrollment->courier_slip);
        })->map(function ($enrollment) {
            $course = $enrollment->course;
            $fileExtension = strtolower(pathinfo($enrollment->courier_slip, PATHINFO_EXTENSION));

            return [
                'id' => $enrollment->id,
                'course_title' => $course->title ?? 'N/A',
                'batch_name' => $enrollment->batch->name ?? 'N/A',
                'courier_slip_url' => asset('storage/' . $enrollment->courier_slip),
                'courier_slip_filename' => basename($enrollment->courier_slip),
                'is_image' => in_array($fileExtension, ['jpg', 'jpeg', 'png', 'gif']),
                'is_pdf' => $fileExtension === 'pdf',
            ];
        })->values(); // Reset array keys

        // Helper to format routines
        $formatRoutine = function ($routines) use ($batchIds) {
            // Get batch subjects pivot data for these batches to get their specific images/names if needed
            $batchSubjects = \DB::table('batch_subjects')
                ->whereIn('batch_id', $batchIds)
                ->get()
                ->keyBy(function ($item) {
                    return $item->batch_id . '_' . $item->subject_id;
                });

            return $routines->map(function ($routine) use ($batchSubjects) {
                $batch = $routine->batch;
                $course = $batch ? $batch->course : null;
                $subject = $routine->subject;

                $timeString = Carbon::parse($routine->start_time)->format('g:i A');
                if ($routine->end_time) {
                    $timeString .= ' - ' . Carbon::parse($routine->end_time)->format('g:i A');
                }

                $isCancelled = $routine->status === 'cancelled';
                $isSpecial = !$subject;

                // Get pivot info
                $pivotKey = ($batch ? $batch->id : 0) . '_' . ($subject ? $subject->id : 0);
                $pivot = $batchSubjects->get($pivotKey);

                return [
                    'id' => $routine->id,
                    'course_title' => $course ? $course->title : 'Unknown Course',
                    'date' => $routine->class_date->format('Y-m-d'),
                    'class_date' => $routine->class_date->format('Y-m-d'),
                    'start_time' => $routine->start_time,
                    'end_time' => $routine->end_time,
                    'time' => $timeString,
                    'subject_name' => $subject ? $subject->name : 'Special Class',
                    'is_special' => $isSpecial,
                    'subject_image' => ($pivot && $pivot->image) ? asset('storage/' . $pivot->image) : ($subject ? ($subject->image ? asset('storage/' . $subject->image) : null) : null),
                    'instructions' => $routine->instructions ?: null,
                    'meeting_link' => $isCancelled ? null : $routine->class_link,
                    'class_link' => $isCancelled ? null : $routine->class_link,
                    'video_link' => $isCancelled ? null : $routine->video_link,
                    'status' => $routine->status ?? 'scheduled',
                    'cancellation_reason' => $routine->cancellation_reason,
                ];
            });
        };

        // Get Weekly Routine Settings (enrolled subjects only, or batch-level)
        $routineSettingsQuery = \App\Models\BatchRoutineSetting::with('subject')
            ->whereIn('batch_id', $batchIds);

        if (!empty($enrolledSubjectIds)) {
            $routineSettingsQuery->where(function ($query) use ($enrolledSubjectIds) {
                $query->whereIn('subject_id', $enrolledSubjectIds)
                    ->orWhereNull('subject_id');
            });
        } else {
            $routineSettingsQuery->whereNull('subject_id');
        }

        $routineSettings = $routineSettingsQuery
            ->get()
            ->map(function ($setting) {
                return [
                    'id' => $setting->id,
                    'batch_id' => $setting->batch_id,
                    'subject_name' => $setting->subject ? $setting->subject->name : 'Batch Level',
                    'days' => $setting->days,
                    'start_time' => Carbon::parse($setting->start_time)->format('g:i A'),
                    'end_time' => $setting->end_time ? Carbon::parse($setting->end_time)->format('g:i A') : null,
                    'class_link' => $setting->class_link,
                    'video_link' => $setting->video_link,
                    'instructions' => $setting->instructions,
                ];
            });

        // Get purchased handnotes
        // Check ALL completed purchases, not just those with item_type 'handnote' or 'mixed'
        // because some purchases might have mixed content but be categorized differently
        $purchases = Purchase::where('user_id', $user->id)->get();
        $purchasedHandnotes = collect();
        $completedPurchases = $purchases->where('payment_status', 'completed');

        foreach ($completedPurchases as $purchase) {
            // Check if purchase has items array
            if (!$purchase->items || !is_array($purchase->items)) {
                continue;
            }

            foreach ($purchase->items as $item) {
                // Items can use either `item_type`/`item_id`/`item_title` (cart flow)
                // or `type`/`id`/`name` (Buy Now flow). Support both.
                $itemType = $item['item_type'] ?? $item['type'] ?? null;
                $itemId = $item['item_id'] ?? $item['id'] ?? null;
                $itemTitle = $item['item_title'] ?? $item['name'] ?? null;

                $isHandnoteItem = in_array($itemType, [
                    'handnote-book',
                    'soft-copy-handnote',
                    'print-copy-handnote',
                    'handnote',
                ], true) || (is_string($itemType) && strpos($itemType, 'handnote') !== false);

                if ($isHandnoteItem) {
                    $metadata = $item['metadata'] ?? [];

                    // Determine book type from item_type or metadata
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

        $data = [
            'upcoming_classes' => $formatRoutine($upcomingClasses),
            'todays_classes' => $formatRoutine($todaysClasses),
            'routine_settings' => $routineSettings,
            'has_active_admissions' => $enrollments->isNotEmpty(),
            'current_batch_id' => $currentBatchId,
            'courier_slips' => $enrollmentsWithCourierSlips,
            'purchased_handnotes' => $purchasedHandnotes->values()->all(),
        ];

        return Inertia::render('Student/Dashboard', $data);
    }

    /**
     * Process completed purchases to ensure enrollments are created/activated
     * This handles cases where purchases were completed but enrollments weren't properly created
     */
    private function processCompletedPurchases($user)
    {
        // Get all completed purchases for course/mixed items
        $completedPurchases = Purchase::where('user_id', $user->id)
            ->where('payment_status', 'completed')
            ->whereIn('item_type', ['course', 'mixed'])
            ->get();

        foreach ($completedPurchases as $purchase) {
            // Check if there are any active enrollments for this purchase
            $hasActiveEnrollment = Enrollment::where('purchase_id', $purchase->id)
                ->where('admission_status', 'active')
                ->exists();

            // If no active enrollment exists, try to create/activate one
            if (!$hasActiveEnrollment) {
                $this->createOrActivateEnrollment($purchase);
            }
        }
    }

    /**
     * Create or activate enrollment for a completed purchase
     */
    private function createOrActivateEnrollment(Purchase $purchase)
    {
        try {
            $items = $purchase->items ?? [];
            if (empty($items)) {
                return;
            }

            // First, check for existing enrollments linked to this purchase
            $existingEnrollments = Enrollment::where('purchase_id', $purchase->id)
                ->where('admission_status', '!=', 'active')
                ->get();

            if ($existingEnrollments->isNotEmpty()) {
                foreach ($existingEnrollments as $enrollment) {
                    $enrollment->update([
                        'admission_status' => 'active',
                        'payment_status' => 'completed',
                        'status' => 'active',
                    ]);
                    Log::info('Enrollment activated in dashboard', [
                        'enrollment_id' => $enrollment->id,
                        'purchase_id' => $purchase->id,
                    ]);
                }
                return;
            }

            // Process each item to find course items
            foreach ($items as $item) {
                $itemType = $item['type'] ?? $item['item_type'] ?? null;
                $courseId = $item['id'] ?? $item['item_id'] ?? null;

                if ($itemType === 'course' && $courseId) {
                    $course = \App\Models\Course::find($courseId);
                    if (!$course) {
                        continue;
                    }

                    $batch = $course->activeBatches()->first();
                    if (!$batch) {
                        continue;
                    }

                    // Check if enrollment already exists (by user and batch)
                    $existingEnrollment = Enrollment::where('user_id', $purchase->user_id)
                        ->where('batch_id', $batch->id)
                        ->first();

                    if ($existingEnrollment) {
                        // Update existing enrollment
                        $existingEnrollment->update([
                            'purchase_id' => $purchase->id,
                            'admission_status' => 'active',
                            'payment_status' => 'completed',
                            'status' => 'active',
                            'total_price' => $purchase->total,
                        ]);
                        Log::info('Existing enrollment activated in dashboard', [
                            'enrollment_id' => $existingEnrollment->id,
                            'purchase_id' => $purchase->id,
                        ]);
                    } else {
                        // Create new enrollment
                        $enrollment = Enrollment::create([
                            'user_id' => $purchase->user_id,
                            'course_id' => $courseId,
                            'batch_id' => $batch->id,
                            'purchase_id' => $purchase->id,
                            'total_price' => $purchase->total,
                            'status' => 'active',
                            'admission_status' => 'active',
                            'payment_status' => 'completed',
                            'enrolled_at' => $purchase->purchased_at ?? now(),
                        ]);

                        // Increment course students count
                        $course->increment('students');

                        Log::info('New enrollment created in dashboard', [
                            'enrollment_id' => $enrollment->id,
                            'purchase_id' => $purchase->id,
                            'course_id' => $courseId,
                            'batch_id' => $batch->id,
                        ]);
                    }

                    // Check for enrollment data in metadata to create enrollment subjects
                    $metadata = $item['metadata'] ?? [];
                    if (isset($metadata['_enrollment_data']['selected_subjects'])) {
                        $selectedSubjects = $metadata['_enrollment_data']['selected_subjects'];
                        $enrollment = Enrollment::where('user_id', $purchase->user_id)
                            ->where('batch_id', $batch->id)
                            ->first();

                        if ($enrollment) {
                            foreach ($selectedSubjects as $subjectData) {
                                $subjectId = $subjectData['subject_id'] ?? null;
                                if ($subjectId) {
                                    $existingSubject = \App\Models\EnrollmentSubject::where('enrollment_id', $enrollment->id)
                                        ->where('subject_id', $subjectId)
                                        ->first();

                                    if (!$existingSubject) {
                                        \App\Models\EnrollmentSubject::create([
                                            'enrollment_id' => $enrollment->id,
                                            'subject_id' => $subjectId,
                                            'selected_book_version' => $this->normalizeBookVersion($subjectData['book_version'] ?? null),
                                            'price_paid' => ($subjectData['subject_price'] ?? 0) + ($subjectData['book_price'] ?? 0),
                                        ]);
                                    }
                                }
                            }
                        }
                    }
                }
            }
        } catch (\Exception $e) {
            Log::error('Error processing completed purchase in dashboard', [
                'purchase_id' => $purchase->id,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);
        }
    }

    /**
     * Normalize book version value to match database enum values
     */
    private function normalizeBookVersion(?string $bookVersion): ?string
    {
        if (empty($bookVersion)) {
            return null;
        }

        $normalized = strtolower(str_replace(' ', '_', trim($bookVersion)));

        $mapping = [
            'bangla_book' => 'bangla_book',
            'english_book' => 'english_book',
            'no_book' => 'no_book',
            'bangla' => 'bangla_book',
            'english' => 'english_book',
            'no' => null,
        ];

        if (in_array($normalized, ['bangla_book', 'english_book', 'no_book'])) {
            return $normalized === 'no_book' ? null : $normalized;
        }

        if (isset($mapping[$normalized])) {
            $result = $mapping[$normalized];
            return $result === null ? null : $result;
        }

        if (stripos($normalized, 'bangla') !== false) {
            return 'bangla_book';
        }
        if (stripos($normalized, 'english') !== false) {
            return 'english_book';
        }

        return null;
    }
}
