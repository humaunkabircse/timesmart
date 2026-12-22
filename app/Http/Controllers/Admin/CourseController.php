<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\CourseRequest;
use App\Models\Batch;
use App\Models\BatchSubjectMaterial;
use App\Models\Course;
use App\Models\Subject;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;

class CourseController extends Controller implements HasMiddleware
{
    public static function middleware(): array
    {
        return [
            new Middleware('permission:view course', only: ['index', 'show']),
            new Middleware('permission:create course', only: ['create', 'store']),
            new Middleware('permission:edit course', only: ['edit', 'update', 'uploadCroppedImage']),
            new Middleware('permission:delete course', only: ['destroy']),
        ];
    }
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $courses = Course::withCount('batches')
            ->orderBy('order', 'asc')
            ->orderBy('created_at', 'desc')
            ->get();

        return view('admin.courses.index', compact('courses'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.courses.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(CourseRequest $request)
    {
        $validated = $request->validated();

        // Generate slug
        $validated['slug'] = Str::slug($validated['title']);

        // Ensure unique slug
        $originalSlug = $validated['slug'];
        $counter = 1;
        while (Course::where('slug', $validated['slug'])->exists()) {
            $validated['slug'] = $originalSlug . '-' . $counter;
            $counter++;
        }

        // Handle image upload
        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('courses', 'public');
        }

        // Handle boolean
        $validated['is_active'] = $request->input('is_active', '0') === '1' || $request->input('is_active') === 1;
        $validated['show_hero_section'] = $request->input('show_hero_section', '1') === '1' || $request->input('show_hero_section') === 1;
        $validated['show_price'] = $request->has('show_price') ? ($request->input('show_price') === '1' || $request->input('show_price') === 1) : true;

        // Handle order - default to 0 if not provided
        $validated['order'] = $request->input('order', 0);

        DB::transaction(function () use (&$course, $validated, $request) {
            $course = Course::create($validated);
            $course->updateSeo($request->all());
        });

        return redirect()->route('admin.courses.index')->with('success', 'Course created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Course $course)
    {
        $course->load([
            'batches' => function ($query) {
                $query->orderBy('order')->orderBy('created_at', 'desc');
            },
            'batches.subjects'
        ]);
        return view('admin.courses.show', compact('course'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Course $course)
    {
        return view('admin.courses.edit', compact('course'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(CourseRequest $request, Course $course)
    {
        $validated = $request->validated();

        // Generate slug if title changed
        if ($course->title !== $validated['title']) {
            $validated['slug'] = Str::slug($validated['title']);
            $originalSlug = $validated['slug'];
            $counter = 1;
            while (Course::where('slug', $validated['slug'])->where('id', '!=', $course->id)->exists()) {
                $validated['slug'] = $originalSlug . '-' . $counter;
                $counter++;
            }
        }

        // Handle image upload
        if ($request->hasFile('image')) {
            // Delete old image
            if ($course->image) {
                Storage::disk('public')->delete($course->image);
            }
            $validated['image'] = $request->file('image')->store('courses', 'public');
        }

        // Handle boolean
        $validated['is_active'] = $request->input('is_active', '0') === '1' || $request->input('is_active') === 1;
        $validated['show_hero_section'] = $request->input('show_hero_section', '0') === '1' || $request->input('show_hero_section') === 1;
        $validated['show_price'] = $request->has('show_price') ? ($request->input('show_price') === '1' || $request->input('show_price') === 1) : false;

        // Handle order - default to existing order or 0 if not provided
        $validated['order'] = $request->input('order', $course->order ?? 0);

        DB::transaction(function () use ($course, $validated, $request) {
            $course->update($validated);
            $course->updateSeo($request->all());
        });

        return redirect()->route('admin.courses.index')->with('success', 'Course updated successfully');
    }




    /**
     * Upload cropped image
     */
    public function uploadCroppedImage(Request $request)
    {
        $request->validate([
            'cropped_image' => 'required|image|mimes:jpeg,png,jpg|max:5120',
        ]);

        try {
            $path = $request->file('cropped_image')->store('courses', 'public');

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

    /**
     * Get file library (images and files)
     */
    public function getFileLibrary(Request $request)
    {
        $type = $request->get('type', 'all'); // 'images', 'files', 'all'
        $files = [];

        if ($type === 'images' || $type === 'all') {
            // Get all images from storage
            $imagePaths = Storage::disk('public')->allFiles('batch-images');
            $imagePaths = array_merge($imagePaths, Storage::disk('public')->allFiles('courses'));
            $imagePaths = array_merge($imagePaths, Storage::disk('public')->allFiles('subject-books'));

            foreach ($imagePaths as $path) {
                $extension = strtolower(pathinfo($path, PATHINFO_EXTENSION));
                if (in_array($extension, ['jpg', 'jpeg', 'png', 'gif', 'webp'])) {
                    $files[] = [
                        'path' => $path,
                        'url' => Storage::url($path),
                        'name' => basename($path),
                        'type' => 'image',
                        'size' => Storage::disk('public')->size($path),
                    ];
                }
            }
        }

        if ($type === 'files' || $type === 'all') {
            // Get all files (PDFs, docs, etc.)
            $filePaths = Storage::disk('public')->allFiles('batch-contents');
            $filePaths = array_merge($filePaths, Storage::disk('public')->allFiles('subject-books'));

            foreach ($filePaths as $path) {
                $extension = strtolower(pathinfo($path, PATHINFO_EXTENSION));
                if (in_array($extension, ['pdf', 'doc', 'docx', 'txt', 'mp4', 'avi', 'mov'])) {
                    $files[] = [
                        'path' => $path,
                        'url' => Storage::url($path),
                        'name' => basename($path),
                        'type' => 'file',
                        'extension' => $extension,
                        'size' => Storage::disk('public')->size($path),
                    ];
                }
            }
        }

        return response()->json($files);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Course $course)
    {
        // Delete image
        if ($course->image) {
            Storage::disk('public')->delete($course->image);
        }

        $course->delete();

        return redirect()->route('admin.courses.index')->with('success', 'Course deleted successfully');
    }
}
