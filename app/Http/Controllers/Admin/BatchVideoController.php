<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Batch;
use App\Models\Subject;
use App\Models\BatchVideo;
use Illuminate\Http\Request;

use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;

class BatchVideoController extends Controller implements HasMiddleware
{
    public static function middleware(): array
    {
        return [
            new Middleware('permission:view video', only: ['index']),
            new Middleware('permission:create video', only: ['create', 'store']),
            new Middleware('permission:edit video', only: ['edit', 'update']),
            new Middleware('permission:delete video', only: ['destroy']),
        ];
    }
    /**
     * Display a listing of videos for a batch.
     */
    public function index(Batch $batch)
    {
        $videos = $batch->videos()
            ->with('subject')
            ->orderBy('order')
            ->get();

        $subjects = $batch->subjects()->orderBy('order')->get();

        return view('admin.batches.videos.index', compact('batch', 'videos', 'subjects'));
    }

    /**
     * Show the form for creating a new video.
     */
    public function create(Batch $batch)
    {
        $subjects = $batch->subjects()->orderBy('order')->get();
        return view('admin.batches.videos.create', compact('batch', 'subjects'));
    }

    /**
     * Store a newly created video.
     */
    public function store(Request $request, Batch $batch)
    {
        $validated = $request->validate([
            'subject_id' => 'nullable|exists:subjects,id',
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'video_link' => 'required|string|max:500',
            'video_type' => 'nullable|string|max:50',
            'duration' => 'nullable|integer|min:0',
            'order' => 'nullable|integer|min:0',
            'is_active' => 'nullable|boolean',
        ]);

        // Validate subject belongs to batch if provided
        if ($validated['subject_id']) {
            if (!$batch->subjects()->where('subjects.id', $validated['subject_id'])->exists()) {
                return back()->withInput()->with('error', 'Selected subject does not belong to this batch.');
            }
        }

        // Auto-detect video type if not provided
        if (empty($validated['video_type'])) {
            $link = $validated['video_link'];
            if (strpos($link, 'youtube.com') !== false || strpos($link, 'youtu.be') !== false) {
                $validated['video_type'] = 'youtube';
            } elseif (strpos($link, 'vimeo.com') !== false) {
                $validated['video_type'] = 'vimeo';
            } else {
                $validated['video_type'] = 'direct';
            }
        }

        $validated['batch_id'] = $batch->id;
        $validated['is_active'] = $request->input('is_active', '0') === '1' || $request->input('is_active') === 1;

        BatchVideo::create($validated);

        return redirect()->route('admin.batches.videos.index', $batch)
            ->with('success', 'Video added successfully.');
    }

    /**
     * Show the form for editing the specified video.
     */
    public function edit(Batch $batch, BatchVideo $video)
    {
        if ($video->batch_id !== $batch->id) {
            abort(404);
        }

        $subjects = $batch->subjects()->orderBy('order')->get();
        return view('admin.batches.videos.edit', compact('batch', 'video', 'subjects'));
    }

    /**
     * Update the specified video.
     */
    public function update(Request $request, Batch $batch, BatchVideo $video)
    {
        if ($video->batch_id !== $batch->id) {
            abort(404);
        }

        $validated = $request->validate([
            'subject_id' => 'nullable|exists:subjects,id',
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'video_link' => 'required|string|max:500',
            'video_type' => 'nullable|string|max:50',
            'duration' => 'nullable|integer|min:0',
            'order' => 'nullable|integer|min:0',
            'is_active' => 'nullable|boolean',
        ]);

        // Validate subject belongs to batch if provided
        if ($validated['subject_id']) {
            if (!$batch->subjects()->where('subjects.id', $validated['subject_id'])->exists()) {
                return back()->withInput()->with('error', 'Selected subject does not belong to this batch.');
            }
        }

        // Auto-detect video type if not provided
        if (empty($validated['video_type'])) {
            $link = $validated['video_link'];
            if (strpos($link, 'youtube.com') !== false || strpos($link, 'youtu.be') !== false) {
                $validated['video_type'] = 'youtube';
            } elseif (strpos($link, 'vimeo.com') !== false) {
                $validated['video_type'] = 'vimeo';
            } else {
                $validated['video_type'] = 'direct';
            }
        }

        $validated['is_active'] = $request->input('is_active', '0') === '1' || $request->input('is_active') === 1;

        $video->update($validated);

        return redirect()->route('admin.batches.videos.index', $batch)
            ->with('success', 'Video updated successfully.');
    }

    /**
     * Remove the specified video.
     */
    public function destroy(Batch $batch, BatchVideo $video)
    {
        if ($video->batch_id !== $batch->id) {
            abort(404);
        }

        $video->delete();

        return redirect()->route('admin.batches.videos.index', $batch)
            ->with('success', 'Video deleted successfully.');
    }
}

