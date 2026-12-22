<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Enrollment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;
use Carbon\Carbon;

class StudentCourseController extends Controller
{
    /**
     * Calculate course progress based on materials, videos, and routines
     */
    private function calculateProgress($enrollment)
    {
        $batch = $enrollment->batch;
        if (!$batch) {
            return 0;
        }

        $totalItems = 0;
        $completedItems = 0;

        // Count materials
        $materials = $batch->subjectMaterials()->where('is_active', true)->get();
        $totalItems += $materials->count();

        // Count videos
        $videos = $batch->activeVideos()->get();
        $totalItems += $videos->count();

        // Count routines (completed routines count as progress)
        $routines = $batch->classRoutines()->get();
        $totalItems += $routines->count();
        $completedRoutines = $routines->filter(function ($routine) {
            return $routine->class_date < Carbon::today() ||
                ($routine->class_date->isToday() && Carbon::parse($routine->end_time)->isPast());
        });
        $completedItems += $completedRoutines->count();

        if ($totalItems === 0) {
            return 0;
        }

        return min(100, round(($completedItems / $totalItems) * 100));
    }

    public function index(Request $request)
    {
        $user = Auth::user();

        // Get current batch from session
        $currentBatchId = $request->session()->get('current_batch_id');

        // Get all enrollments for the student
        $enrollmentsQuery = Enrollment::with(['course', 'batch'])
            ->where('user_id', $user->id)
            ->where('admission_status', 'active');

        if ($currentBatchId) {
            $enrollmentsQuery->where('batch_id', $currentBatchId);
        }

        $enrollments = $enrollmentsQuery->orderBy('enrolled_at', 'desc')->get();

        // Prepare courses data
        $courses = $enrollments->map(function ($enrollment) {
            $course = $enrollment->course;
            $progress = $this->calculateProgress($enrollment);

            return [
                'id' => $enrollment->id,
                'course_id' => $course->id,
                'title' => $course->title,
                'image' => $course->image ? asset('storage/' . $course->image) : 'https://images.unsplash.com/photo-1454165804606-c3d57bc86b40?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80',
                'progress' => $progress,
                'status' => $enrollment->status,
                'enrolled_at' => $enrollment->enrolled_at->format('Y-m-d'),
                'batch_name' => $enrollment->batch->name ?? 'N/A',
            ];
        });

        return Inertia::render('Student/MyCourses', [
            'courses' => $courses,
        ]);
    }

    public function show($id)
    {
        $user = Auth::user();

        // Get enrollment with all relationships
        $enrollment = Enrollment::with([
            'course',
            'batch',
            'enrollmentSubjects.subject',
            'purchase'
        ])
            ->where('id', $id)
            ->where('user_id', $user->id)
            ->where('admission_status', 'active')
            ->firstOrFail();

        $course = $enrollment->course;
        $batch = $enrollment->batch;
        $progress = $this->calculateProgress($enrollment);

        // Get purchased subjects
        $purchasedSubjects = $enrollment->enrollmentSubjects->map(function ($enrollmentSubject) {
            $subject = $enrollmentSubject->subject;
            $bookVersion = $enrollmentSubject->selected_book_version;

            // Get book material if available
            $bookMaterial = null;
            if ($bookVersion && $bookVersion !== 'no_book') {
                $bookMaterial = \App\Models\BatchSubjectMaterial::where('batch_id', $enrollmentSubject->enrollment->batch_id)
                    ->where('subject_id', $subject->id)
                    ->where('book_version', $bookVersion)
                    ->where('is_active', true)
                    ->first();
            }

            return [
                'id' => $subject->id,
                'name' => $subject->name,
                'description' => $subject->description,
                'book_version' => $bookVersion,
                'book_version_label' => $bookVersion === 'english_book' ? 'English' : ($bookVersion === 'bangla_book' ? 'Bangla' : 'No Book'),
                'book_material' => $bookMaterial ? [
                    'id' => $bookMaterial->id,
                    'title' => $bookMaterial->title,
                    'file_path' => $bookMaterial->file_path ? asset('storage/' . $bookMaterial->file_path) : null,
                    'file_type' => $bookMaterial->file_type,
                ] : null,
                'price_paid' => (float) $enrollmentSubject->price_paid,
            ];
        });

        // Get purchased subject IDs for filtering
        $purchasedSubjectIds = $purchasedSubjects->pluck('id')->toArray();

        // Get all subject materials (not just purchased ones)
        $subjectMaterials = \App\Models\BatchSubjectMaterial::where('batch_id', $batch->id)
            ->where('is_active', true)
            ->with('subject')
            ->orderBy('order')
            ->get()
            ->map(function ($material) {
                return [
                    'id' => $material->id,
                    'subject_name' => $material->subject->name ?? 'N/A',
                    'book_version' => $material->book_version,
                    'book_version_label' => $material->book_version === 'english_book' ? 'English' : ($material->book_version === 'bangla_book' ? 'Bangla' : 'No Book'),
                    'title' => $material->title,
                    'description' => $material->description,
                    'file_path' => $material->file_path ? asset('storage/' . $material->file_path) : null,
                    'file_type' => $material->file_type,
                ];
            });

        // Get class routines - filter by purchased subjects
        // Show routines where subject_id is in purchased subjects OR subject_id is null (for courses without subjects)
        $routinesQuery = \App\Models\ClassRoutine::where('batch_id', $batch->id)
            ->with('subject');

        if (!empty($purchasedSubjectIds)) {
            $routinesQuery->where(function ($query) use ($purchasedSubjectIds) {
                $query->whereIn('subject_id', $purchasedSubjectIds)
                    ->orWhereNull('subject_id');
            });
        } else {
            // If no purchased subjects, only show routines without subject_id
            $routinesQuery->whereNull('subject_id');
        }

        $routines = $routinesQuery->orderBy('class_date')
            ->orderBy('start_time')
            ->get()
            ->map(function ($routine) {
                $isCancelled = $routine->status === 'cancelled';

                return [
                    'id' => $routine->id,
                    'subject_id' => $routine->subject_id,
                    'subject_name' => $routine->subject->name ?? 'General',
                    'class_date' => $routine->class_date->format('Y-m-d'),
                    'start_time' => $routine->start_time,
                    'end_time' => $routine->end_time,
                    'instructions' => $routine->instructions ?? 'TBA',
                    'class_link' => $isCancelled ? null : $routine->class_link,
                    'video_link' => $isCancelled ? null : $routine->video_link,
                    'status' => $routine->status ?? 'scheduled',
                    'cancellation_reason' => $routine->cancellation_reason,
                ];
            });

        // Get videos - filter by purchased subjects
        // Show videos where subject_id is in purchased subjects OR subject_id is null (for courses without subjects)
        $videosQuery = \App\Models\BatchVideo::where('batch_id', $batch->id)
            ->where('is_active', true)
            ->with('subject');

        if (!empty($purchasedSubjectIds)) {
            $videosQuery->where(function ($query) use ($purchasedSubjectIds) {
                $query->whereIn('subject_id', $purchasedSubjectIds)
                    ->orWhereNull('subject_id');
            });
        } else {
            // If no purchased subjects, only show videos without subject_id
            $videosQuery->whereNull('subject_id');
        }

        $videos = $videosQuery->orderBy('order')
            ->get()
            ->map(function ($video) {
                return [
                    'id' => $video->id,
                    'subject_id' => $video->subject_id,
                    'subject_name' => $video->subject->name ?? 'General',
                    'title' => $video->title,
                    'description' => $video->description,
                    'video_url' => $video->video_link,
                    'video_type' => $video->video_type,
                    'duration' => $video->duration,
                ];
            });

        // Get courier status from purchase
        $courierStatus = null;
        $courierSlip = null;
        if ($enrollment->purchase) {
            $courierStatus = $enrollment->purchase->shipping_status ?? 'pending';
            if ($enrollment->purchase->courier_slip) {
                $courierSlip = asset('storage/' . $enrollment->purchase->courier_slip);
            }
        } elseif ($enrollment->courier_slip) {
            $courierSlip = asset('storage/' . $enrollment->courier_slip);
        }

        $courseData = [
            'course' => [
                'id' => $enrollment->id,
                'course_id' => $course->id,
                'title' => $course->title,
                'image' => $course->image ? asset('storage/' . $course->image) : 'https://images.unsplash.com/photo-1454165804606-c3d57bc86b40?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80',
                'progress' => $progress,
                'status' => $enrollment->status,
                'enrolled_at' => $enrollment->enrolled_at->format('Y-m-d'),
                'description' => $course->description,
                'batch_name' => $batch->name ?? 'N/A',
            ],
            'purchased_subjects' => $purchasedSubjects,
            'subject_materials' => $subjectMaterials,
            'routines' => $routines,
            'videos' => $videos,
            'courier_status' => $courierStatus,
            'courier_slip' => $courierSlip,
        ];

        return Inertia::render('Student/CourseDetails', $courseData);
    }
}
