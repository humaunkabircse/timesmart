<?php

namespace App\Http\Controllers;

use App\Models\Course;
use Inertia\Inertia;

class RoutineController extends Controller
{
    public function index()
    {
        $courses = Course::where('is_active', true)
            ->with([
                'batches' => function ($query) {
                    $query->where('is_active', true)
                        ->orderBy('order', 'desc');
                }
            ])
            ->orderBy('order')
            ->get();

        $courseRoutines = $courses->map(function ($course) {
            // Get the latest active batch
            $latestBatch = $course->batches->first();

            if (!$latestBatch) {
                return null;
            }

            // Get routine settings (may be empty when only date-based routines exist)
            $settings = \App\Models\BatchRoutineSetting::where('batch_id', $latestBatch->id)
                ->with('subject')
                ->get();

            $routines = $settings->map(function ($setting) {
                $subjectName = $setting->subject ? $setting->subject->name : 'Batch Level';
                $subjectCode = $setting->subject ? $setting->subject->code : '';
                $displayName = trim(($subjectCode ? $subjectCode . ' ' : '') . $subjectName);

                return [
                    'id'         => $setting->id,
                    'subject'    => $displayName,
                    'days'       => is_array($setting->days) ? implode(', ', $setting->days) : $setting->days,
                    'days_array' => $setting->days,
                    'time'       => \Carbon\Carbon::parse($setting->start_time)->format('h:i A') .
                        ($setting->end_time ? ' - ' . \Carbon\Carbon::parse($setting->end_time)->format('h:i A') : ''),
                ];
            });

            // --- Next 7 days class routines (today inclusive) ---
            $today   = \Carbon\Carbon::today();
            $endDate = \Carbon\Carbon::today()->addDays(6);

            $classRoutines = \App\Models\ClassRoutine::where('batch_id', $latestBatch->id)
                ->whereBetween('class_date', [$today->toDateString(), $endDate->toDateString()])
                ->with('subject')
                ->orderBy('class_date')
                ->orderBy('start_time')
                ->get();

            // Build a map: subject_id => scheduled days (from BatchRoutineSettings)
            $scheduledDaysMap = $settings->keyBy('subject_id')->map(fn($s) => $s->days ?? []);

            $cancelledClasses = [];
            $specialClasses   = [];

            foreach ($classRoutines as $cr) {
                $subjectName = $cr->subject ? $cr->subject->name : 'Batch Level';
                $subjectCode = $cr->subject ? $cr->subject->code : '';
                $displayName = trim(($subjectCode ? $subjectCode . ' ' : '') . $subjectName);

                $timeStr = \Carbon\Carbon::parse($cr->start_time)->format('h:i A');
                if ($cr->end_time) {
                    $timeStr .= ' - ' . \Carbon\Carbon::parse($cr->end_time)->format('h:i A');
                }

                $row = [
                    'date'    => $cr->class_date->format('d M Y') . ' (' . $cr->class_date->format('l') . ')',
                    'subject' => $displayName,
                    'time'    => $timeStr,
                ];

                if ($cr->status === 'cancelled') {
                    $cancelledClasses[] = $row;
                } else {
                    // If this class date's day-of-week is NOT in the regular weekly days for the subject,
                    // it is a special (extra) class added outside the weekly schedule.
                    // When there are no weekly settings, all non-cancelled classes are special.
                    $dayName       = $cr->class_date->format('l'); // e.g. "Saturday"
                    $scheduledDays = $scheduledDaysMap->get($cr->subject_id, []);
                    if (!in_array($dayName, $scheduledDays)) {
                        $specialClasses[] = $row;
                    }
                }
            }

            // Nothing to show: no weekly schedule and no date-based classes in the window
            if ($routines->isEmpty() && empty($cancelledClasses) && empty($specialClasses)) {
                return null;
            }

            return [
                'id'               => $course->id,
                'title'            => $course->title,
                'batch_name'       => $latestBatch->name,
                'settings'         => $routines,
                'cancelledClasses' => $cancelledClasses,
                'specialClasses'   => $specialClasses,
            ];
        })->filter()->values();

        return Inertia::render('Routines', [
            'courseRoutines' => $courseRoutines,
        ]);
    }
}
