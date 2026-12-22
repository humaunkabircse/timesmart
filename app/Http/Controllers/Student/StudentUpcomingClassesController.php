<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Enrollment;
use App\Models\ClassRoutine;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class StudentUpcomingClassesController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        // Get all enrollments for the student
        $enrollments = Enrollment::with(['course', 'batch', 'enrollmentSubjects'])
            ->where('user_id', $user->id)
            ->where('admission_status', 'active')
            ->get();

        // Get batch IDs from enrollments
        $batchIds = $enrollments->pluck('batch_id')->toArray();

        // Get enrolled subject IDs from all enrollments
        $enrolledSubjectIds = $enrollments->flatMap(function ($enrollment) {
            return $enrollment->enrollmentSubjects->pluck('subject_id');
        })->unique()->filter()->toArray();

        // Get upcoming class routines from enrolled batches, filtered by enrolled subjects
        $upcomingRoutinesQuery = ClassRoutine::with(['batch.course', 'subject'])
            ->whereIn('batch_id', $batchIds)
            ->where(function ($query) {
                $query->where('class_date', '>', Carbon::today())
                    ->orWhere(function ($q) {
                        $q->where('class_date', '=', Carbon::today())
                            ->where('end_time', '>', Carbon::now()->format('H:i:s'));
                    });
            });

        // Include routines for enrolled subjects OR batch-level routines (subject_id is null)
        if (!empty($enrolledSubjectIds)) {
            $upcomingRoutinesQuery->where(function ($query) use ($enrolledSubjectIds) {
                $query->whereIn('subject_id', $enrolledSubjectIds)
                    ->orWhereNull('subject_id');
            });
        } else {
            $upcomingRoutinesQuery->whereNull('subject_id');
        }

        $upcomingRoutines = $upcomingRoutinesQuery
            ->orderBy('class_date')
            ->orderBy('start_time')
            ->get();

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

        // Get batch subjects pivot data
        $batchSubjects = \DB::table('batch_subjects')
            ->whereIn('batch_id', $batchIds)
            ->get()
            ->keyBy(function ($item) {
                return $item->batch_id . '_' . $item->subject_id;
            });

        // Prepare upcoming classes data
        $upcomingClasses = $upcomingRoutines->map(function ($routine) use ($batchSubjects) {
            $batch = $routine->batch;
            $course = $batch ? $batch->course : null;
            $subject = $routine->subject;

            // Get pivot info
            $pivotKey = ($batch ? $batch->id : 0) . '_' . ($subject ? $subject->id : 0);
            $pivot = $batchSubjects->get($pivotKey);

            $subjectImage = ($pivot && $pivot->image) ? asset('storage/' . $pivot->image) : ($subject ? ($subject->image ? asset('storage/' . $subject->image) : null) : null);

            return [
                'id' => $routine->id,
                'course_id' => $course ? $course->id : null,
                'course_title' => $course ? $course->title : 'Unknown Course',
                'course_image' => $subjectImage ?? ($course && $course->image ? asset('storage/' . $course->image) : 'https://images.unsplash.com/photo-1454165804606-c3d57bc86b40?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80'),
                'class_date' => $routine->class_date->format('Y-m-d'),
                'start_time' => Carbon::parse($routine->start_time)->format('h:i A'),
                'end_time' => $routine->end_time ? Carbon::parse($routine->end_time)->format('h:i A') : null,
                'instructions' => $routine->instructions ?? 'TBA',
                'instructor_title' => '',
                'meeting_link' => $routine->status === 'cancelled' ? null : $routine->class_link,
                'video_link' => $routine->status === 'cancelled' ? null : $routine->video_link,
                'status' => $routine->status ?? 'scheduled',
                'cancellation_reason' => $routine->cancellation_reason,
            ];
        });

        return Inertia::render('Student/UpcomingClasses', [
            'upcoming_classes' => $upcomingClasses,
            'routine_settings' => $routineSettings,
        ]);
    }
}
