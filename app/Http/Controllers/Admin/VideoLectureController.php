<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Subject;
use App\Models\VideoLecture;
use App\Models\VideoLectureSubject;
use App\Models\VideoLectureVersion;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class VideoLectureController extends Controller implements HasMiddleware
{
    public static function middleware(): array
    {
        return [
            new Middleware('permission:view video lecture', only: ['index', 'show']),
            new Middleware('permission:create video lecture', only: ['create', 'store', 'uploadCroppedImage']),
            new Middleware('permission:edit video lecture', only: ['edit', 'update', 'uploadCroppedImage']),
            new Middleware('permission:delete video lecture', only: ['destroy']),
        ];
    }

    public function index()
    {
        $videoLectures = VideoLecture::withCount('lectureSubjects')
            ->orderBy('order')
            ->orderBy('created_at', 'desc')
            ->get();

        return view('admin.video-lectures.index', compact('videoLectures'));
    }

    public function create()
    {
        $subjects = Subject::where('is_active', true)->orderBy('name')->get();

        return view('admin.video-lectures.create', compact('subjects'));
    }

    public function store(Request $request)
    {
        $rules = [
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'features' => 'nullable|string',
            'order' => 'nullable|integer|min:0',
            'button_text' => 'nullable|string|max:100',
            'subjects' => 'nullable|string',
        ];

        if ($request->hasFile('thumbnail')) {
            $rules['thumbnail'] = 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048';
        } else {
            $rules['thumbnail'] = 'nullable|string';
        }

        $validated = $request->validate($rules);

        $validated['is_active'] = $request->has('is_active') && $request->input('is_active') == '1';
        $validated['show_hero_section'] = $request->has('show_hero_section')
            && $request->input('show_hero_section') == '1';
        $validated['show_price_on_homepage'] = $request->has('show_price_on_homepage')
            && $request->input('show_price_on_homepage') == '1';
        $validated['order'] = (int) $request->input('order', 0);
        $validated['button_text'] = $request->input('button_text') ?: 'Buy Now';
        $validated['slug'] = $this->uniqueSlug($validated['title']);

        $features = json_decode($request->input('features', '[]'), true);
        $validated['features'] = is_array($features)
            ? array_values(array_filter(array_map('trim', $features)))
            : [];

        if ($request->hasFile('thumbnail')) {
            $directory = 'video-lectures/thumbnails';
            if (!Storage::disk('public')->exists($directory)) {
                Storage::disk('public')->makeDirectory($directory);
            }
            $validated['thumbnail'] = $request->file('thumbnail')->store($directory, 'public');
        } elseif ($request->filled('thumbnail')) {
            $validated['thumbnail'] = $request->input('thumbnail');
        }

        DB::transaction(function () use ($validated, $request) {
            $lecture = VideoLecture::create($validated);
            $lecture->updateSeo($request->all());
            $this->syncSubjects($lecture, $request->input('subjects'));
        });

        return redirect()->route('admin.video-lectures.index')
            ->with('success', 'Video lecture created successfully.');
    }

    public function show(VideoLecture $videoLecture)
    {
        $videoLecture->load(['lectureSubjects.subject', 'lectureSubjects.versions']);

        return view('admin.video-lectures.show', compact('videoLecture'));
    }

    public function edit(VideoLecture $videoLecture)
    {
        $videoLecture->load(['lectureSubjects.subject', 'lectureSubjects.versions']);
        $subjects = Subject::where('is_active', true)->orderBy('name')->get();

        return view('admin.video-lectures.edit', compact('videoLecture', 'subjects'));
    }

    public function update(Request $request, VideoLecture $videoLecture)
    {
        $rules = [
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'features' => 'nullable|string',
            'order' => 'nullable|integer|min:0',
            'button_text' => 'nullable|string|max:100',
            'subjects' => 'nullable|string',
        ];

        if ($request->hasFile('thumbnail')) {
            $rules['thumbnail'] = 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048';
        } else {
            $rules['thumbnail'] = 'nullable|string';
        }

        $validated = $request->validate($rules);

        $validated['is_active'] = $request->has('is_active') && $request->input('is_active') == '1';
        $validated['show_hero_section'] = $request->has('show_hero_section')
            && $request->input('show_hero_section') == '1';
        $validated['show_price_on_homepage'] = $request->has('show_price_on_homepage')
            && $request->input('show_price_on_homepage') == '1';
        $validated['order'] = (int) $request->input('order', 0);
        $validated['button_text'] = $request->input('button_text') ?: 'Buy Now';

        if ($videoLecture->title !== $validated['title']) {
            $validated['slug'] = $this->uniqueSlug($validated['title'], $videoLecture->id);
        }

        $features = json_decode($request->input('features', '[]'), true);
        $validated['features'] = is_array($features)
            ? array_values(array_filter(array_map('trim', $features)))
            : [];

        if ($request->hasFile('thumbnail')) {
            if ($videoLecture->thumbnail && Storage::disk('public')->exists($videoLecture->thumbnail)) {
                Storage::disk('public')->delete($videoLecture->thumbnail);
            }
            $directory = 'video-lectures/thumbnails';
            if (!Storage::disk('public')->exists($directory)) {
                Storage::disk('public')->makeDirectory($directory);
            }
            $validated['thumbnail'] = $request->file('thumbnail')->store($directory, 'public');
        } elseif ($request->filled('thumbnail')) {
            $newPath = $request->input('thumbnail');
            if ($videoLecture->thumbnail && $videoLecture->thumbnail !== $newPath
                && Storage::disk('public')->exists($videoLecture->thumbnail)) {
                Storage::disk('public')->delete($videoLecture->thumbnail);
            }
            $validated['thumbnail'] = $newPath;
        } elseif ($request->input('thumbnail') === '') {
            if ($videoLecture->thumbnail && Storage::disk('public')->exists($videoLecture->thumbnail)) {
                Storage::disk('public')->delete($videoLecture->thumbnail);
            }
            $validated['thumbnail'] = null;
        } else {
            unset($validated['thumbnail']);
        }

        DB::transaction(function () use ($videoLecture, $validated, $request) {
            $videoLecture->update($validated);
            $videoLecture->updateSeo($request->all());
            $this->syncSubjects($videoLecture, $request->input('subjects'));
        });

        return redirect()->route('admin.video-lectures.index')
            ->with('success', 'Video lecture updated successfully.');
    }

    public function destroy(VideoLecture $videoLecture)
    {
        $videoLecture->delete();

        return redirect()->route('admin.video-lectures.index')
            ->with('success', 'Video lecture deleted successfully.');
    }

    public function uploadCroppedImage(Request $request)
    {
        $request->validate([
            'cropped_image' => 'required|image|mimes:jpeg,png,jpg|max:5120',
        ]);

        try {
            $directory = 'video-lectures/thumbnails';
            if (!Storage::disk('public')->exists($directory)) {
                Storage::disk('public')->makeDirectory($directory);
            }
            $path = $request->file('cropped_image')->store($directory, 'public');

            return response()->json([
                'success' => true,
                'path' => $path,
                'url' => Storage::url($path),
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 500);
        }
    }

    private function uniqueSlug(string $title, ?int $ignoreId = null): string
    {
        $slug = Str::slug($title);
        $original = $slug;
        $counter = 1;

        while (
            VideoLecture::where('slug', $slug)
                ->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))
                ->exists()
        ) {
            $slug = $original . '-' . $counter++;
        }

        return $slug;
    }

    private function syncSubjects(VideoLecture $lecture, ?string $subjectsJson): void
    {
        $subjects = json_decode($subjectsJson ?? '[]', true);
        if (!is_array($subjects)) {
            return;
        }

        $keptIds = [];

        foreach ($subjects as $index => $subjectData) {
            $subjectId = (int) ($subjectData['subject_id'] ?? 0);
            if ($subjectId <= 0) {
                continue;
            }

            $lectureSubject = null;
            if (!empty($subjectData['id'])) {
                $lectureSubject = VideoLectureSubject::where('id', $subjectData['id'])
                    ->where('video_lecture_id', $lecture->id)
                    ->first();
            }

            if (!$lectureSubject) {
                $lectureSubject = VideoLectureSubject::firstOrNew([
                    'video_lecture_id' => $lecture->id,
                    'subject_id' => $subjectId,
                ]);
            }

            $lectureSubject->fill([
                'video_lecture_id' => $lecture->id,
                'subject_id' => $subjectId,
                'sample_youtube_url' => $subjectData['sample_youtube_url'] ?? null,
                'order' => $subjectData['order'] ?? $index,
                'is_active' => !empty($subjectData['is_active']),
            ]);
            $lectureSubject->save();
            $keptIds[] = $lectureSubject->id;

            foreach (['ongoing', 'completed'] as $versionType) {
                $versionData = $subjectData['versions'][$versionType] ?? null;
                if (!$versionData) {
                    continue;
                }

                $isActive = !empty($versionData['is_active']);
                VideoLectureVersion::updateOrCreate(
                    [
                        'video_lecture_subject_id' => $lectureSubject->id,
                        'version_type' => $versionType,
                    ],
                    [
                        'drive_link' => $versionData['drive_link'] ?? null,
                        'price' => $isActive ? (float) ($versionData['price'] ?? 0) : 0,
                        'is_active' => $isActive,
                    ]
                );
            }
        }

        $toDelete = $lecture->lectureSubjects()
            ->when(!empty($keptIds), fn ($q) => $q->whereNotIn('id', $keptIds))
            ->get();

        foreach ($toDelete as $lectureSubject) {
            $lectureSubject->delete();
        }
    }
}
