<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Batch;
use App\Models\ClassRoutine;
use Illuminate\Http\Request;

use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;

class ClassRoutineController extends Controller implements HasMiddleware
{
    public static function middleware(): array
    {
        return [
            new Middleware('permission:view class routine', only: ['index']),
            new Middleware('permission:create class routine', only: ['create', 'store']),
            new Middleware('permission:edit class routine', only: ['edit', 'update']),
            new Middleware('permission:delete class routine', only: ['destroy']),
        ];
    }
    /**
     * Display a listing of routines for a batch.
     */
    public function index(Batch $batch)
    {
        $routines = $batch->classRoutines()
            ->with('subject')
            ->orderBy('class_date', 'desc')
            ->orderBy('start_time')
            ->get();

        $subjects = $batch->subjects()->orderBy('order')->get();

        return view('admin.batches.routines.index', compact('batch', 'routines', 'subjects'));
    }

    /**
     * Show the form for creating a new routine.
     */
    public function create(Request $request, Batch $batch)
    {
        $subjects = $batch->subjects()->orderBy('order')->get();

        $prefillSetting = null;
        if ($request->prefill_type === 'week') {
            if ($request->setting_id) {
                $prefillSetting = \App\Models\BatchRoutineSetting::where('batch_id', $batch->id)
                    ->where('id', $request->setting_id)
                    ->first();
            } else {
                $prefillSetting = \App\Models\BatchRoutineSetting::where('batch_id', $batch->id)
                    ->where('subject_id', $request->subject_id)
                    ->first();
            }
        }

        return view('admin.batches.routines.create', compact('batch', 'subjects', 'prefillSetting'));
    }

    /**
     * Store a newly created routine.
     */
    public function store(Request $request, Batch $batch)
    {
        $validated = $request->validate([
            'routine_type' => 'required|in:date,week',
            'subject_id' => [
                'nullable',
                'exists:subjects,id',
                function ($attribute, $value, $fail) use ($batch) {
                    if ($value && !$batch->subjects()->where('subjects.id', $value)->exists()) {
                        $fail('The selected subject does not belong to this batch.');
                    }
                },
            ],
            // By Date fields
            'class_date' => 'required_if:routine_type,date|nullable|date',
            // By Week fields
            'class_start_date' => 'required_if:routine_type,week|nullable|date',
            'class_end_date' => 'required_if:routine_type,week|nullable|date|after_or_equal:class_start_date',
            'days' => 'required_if:routine_type,week|nullable|array',
            'days.*' => 'in:Saturday,Sunday,Monday,Tuesday,Wednesday,Thursday,Friday',

            'start_time' => 'required|date_format:H:i',
            'end_time' => [
                'nullable',
                'date_format:H:i',
                function ($attribute, $value, $fail) use ($request) {
                    if ($request->start_time && $value) {
                        if (strtotime($value) <= strtotime($request->start_time)) {
                            $fail('The end time must be after the start time.');
                        }
                    }
                },
            ],
            'class_link' => 'nullable|url|max:500',
            'video_link' => 'nullable|url|max:500',
            'instructions' => 'nullable|string|max:255',
            'status' => 'nullable|in:scheduled,ongoing,completed,cancelled',
            'cancellation_reason' => [
                'nullable',
                'string',
                'max:500',
                function ($attribute, $value, $fail) use ($request) {
                    if ($request->status === 'cancelled' && empty(trim($value))) {
                        $fail('The cancellation reason is required when the status is cancelled.');
                    }
                },
            ],
        ]);

        $status = $request->status ?? 'scheduled';

        if ($request->routine_type === 'date') {
            ClassRoutine::create([
                'batch_id' => $batch->id,
                'subject_id' => $request->subject_id,
                'class_date' => $request->class_date,
                'start_time' => $request->start_time,
                'end_time' => $request->end_time,
                'class_link' => $request->class_link,
                'video_link' => $request->video_link,
                'instructions' => $request->instructions,
                'status' => $status,
                'cancellation_reason' => $request->cancellation_reason,
            ]);
        } else {
            // Save Settings
            if ($request->setting_id) {
                $setting = \App\Models\BatchRoutineSetting::findOrFail($request->setting_id);

                // Track old subject to clean up generated routines if subject changed
                $oldSubjectId = $setting->subject_id;

                $setting->update([
                    'subject_id' => $request->subject_id,
                    'start_date' => $request->class_start_date,
                    'end_date' => $request->class_end_date,
                    'days' => $request->days,
                    'start_time' => $request->start_time,
                    'end_time' => $request->end_time,
                    'class_link' => $request->class_link,
                    'video_link' => $request->video_link,
                    'instructions' => $request->instructions,
                ]);

                // Delete upcoming classes for BOTH old and new subject (if changed)
                $targetSubjectIds = array_unique([$oldSubjectId, $request->subject_id]);
                $batch->classRoutines()
                    ->whereIn('subject_id', $targetSubjectIds)
                    ->where('class_date', '>=', now()->toDateString())
                    ->delete();
            } else {
                $setting = \App\Models\BatchRoutineSetting::updateOrCreate(
                    [
                        'batch_id' => $batch->id,
                        'subject_id' => $request->subject_id,
                    ],
                    [
                        'start_date' => $request->class_start_date,
                        'end_date' => $request->class_end_date,
                        'days' => $request->days,
                        'start_time' => $request->start_time,
                        'end_time' => $request->end_time,
                        'class_link' => $request->class_link,
                        'video_link' => $request->video_link,
                        'instructions' => $request->instructions,
                    ]
                );

                // Delete upcoming classes for this subject
                $batch->classRoutines()
                    ->where('subject_id', $request->subject_id)
                    ->where('class_date', '>=', now()->toDateString())
                    ->delete();
            }

            // Generate Classes
            $startDate = new \DateTime($request->class_start_date);
            $endDate = new \DateTime($request->class_end_date);
            $interval = new \DateInterval('P1D');
            $dateRange = new \DatePeriod($startDate, $interval, $endDate->modify('+1 day'));

            foreach ($dateRange as $date) {
                $dayName = $date->format('l');
                if (in_array($dayName, $request->days)) {
                    ClassRoutine::create([
                        'batch_id' => $batch->id,
                        'subject_id' => $request->subject_id,
                        'class_date' => $date->format('Y-m-d'),
                        'start_time' => $request->start_time,
                        'end_time' => $request->end_time,
                        'class_link' => $request->class_link,
                        'video_link' => $request->video_link,
                        'instructions' => $request->instructions,
                        'status' => 'scheduled',
                    ]);
                }
            }
        }

        return redirect()->route('admin.batches.routines.index', $batch)
            ->with('success', 'Class routine logic processed successfully.');
    }

    /**
     * Show the form for editing the specified routine.
     */
    public function edit(Batch $batch, ClassRoutine $routine)
    {
        if ($routine->batch_id !== $batch->id) {
            abort(404);
        }

        $subjects = $batch->subjects()->orderBy('order')->get();
        return view('admin.batches.routines.edit', compact('batch', 'routine', 'subjects'));
    }

    /**
     * Update the specified routine.
     */
    public function update(Request $request, Batch $batch, ClassRoutine $routine)
    {
        if ($routine->batch_id !== $batch->id) {
            abort(404);
        }

        $validated = $request->validate([
            'subject_id' => [
                'nullable',
                'exists:subjects,id',
                function ($attribute, $value, $fail) use ($batch) {
                    if ($value && !$batch->subjects()->where('subjects.id', $value)->exists()) {
                        $fail('The selected subject does not belong to this batch.');
                    }
                },
            ],
            'class_date' => 'required|date',
            'start_time' => 'required|date_format:H:i',
            'end_time' => [
                'nullable',
                'date_format:H:i',
                function ($attribute, $value, $fail) use ($request) {
                    if ($request->start_time && $value) {
                        if (strtotime($value) <= strtotime($request->start_time)) {
                            $fail('The end time must be after the start time.');
                        }
                    }
                },
            ],
            'class_link' => 'nullable|url|max:500',
            'video_link' => 'nullable|url|max:500',
            'instructions' => 'nullable|string|max:255',
            'status' => 'nullable|in:scheduled,ongoing,completed,cancelled',
            'cancellation_reason' => [
                'nullable',
                'string',
                'max:500',
                function ($attribute, $value, $fail) use ($request) {
                    if ($request->status === 'cancelled' && empty(trim($value))) {
                        $fail('The cancellation reason is required when the status is cancelled.');
                    }
                },
            ],
        ]);

        $routine->update($validated);

        return redirect()->route('admin.batches.routines.index', $batch)
            ->with('success', 'Class routine updated successfully.');
    }

    /**
     * Remove the specified routine.
     */
    public function destroy(Batch $batch, ClassRoutine $routine)
    {
        if ($routine->batch_id !== $batch->id) {
            abort(404);
        }

        $routine->delete();

        return redirect()->route('admin.batches.routines.index', $batch)
            ->with('success', 'Class routine deleted successfully.');
    }
}

