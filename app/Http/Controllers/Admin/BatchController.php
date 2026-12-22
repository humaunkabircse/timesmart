<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Batch;
use App\Models\BatchSubjectMaterial;
use App\Models\Course;
use App\Models\Subject;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;

class BatchController extends Controller implements HasMiddleware
{
    /**
     * Get the middleware that should be assigned to the controller.
     */
    public static function middleware(): array
    {
        return [
            new Middleware('permission:view batch', only: ['index', 'show']),
            new Middleware('permission:create batch', only: ['create', 'store']),
            new Middleware('permission:edit batch', only: ['edit', 'update']),
            new Middleware('permission:delete batch', only: ['destroy']),
        ];
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $courseId = $request->get('course');
        $course = null;

        if ($courseId) {
            $course = Course::findOrFail($courseId);
            $batches = Batch::where('course_id', $courseId)
                ->with(['course', 'subjects', 'enrollments'])
                ->orderBy('created_at', 'desc')
                ->get();
        } else {
            $batches = Batch::with(['course', 'subjects', 'enrollments'])
                ->orderBy('created_at', 'desc')
                ->get();
        }

        return view('admin.batches.index', compact('batches', 'course'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Request $request)
    {
        $courseId = $request->get('course');
        $copyBatchId = $request->get('copy_batch');
        $course = null;
        $courses = Course::where('is_active', true)->orderBy('title')->get();
        $copyBatch = null;
        $prefillData = [];
        $prefillSubjects = [];
        $prefillCourseId = old('course_id');

        if ($courseId) {
            $course = Course::findOrFail($courseId);
        }

        if ($copyBatchId) {
            $copyBatch = Batch::with(['subjects' => function ($query) {
                $query->orderByPivot('order');
            }])->findOrFail($copyBatchId);

            if ($course && (int) $course->id !== (int) $copyBatch->course_id) {
                abort(404);
            }

            $prefillCourseId = $course ? $course->id : $copyBatch->course_id;
            $prefillData = [
                'name' => $copyBatch->name . ' (Copy)',
                'description' => $copyBatch->description,
                'admin_open_date' => optional($copyBatch->admin_open_date)->format('Y-m-d'),
                'admin_closing_date' => optional($copyBatch->admin_closing_date)->format('Y-m-d'),
                'class_start_date' => optional($copyBatch->class_start_date)->format('Y-m-d'),
                'class_end_date' => optional($copyBatch->class_end_date)->format('Y-m-d'),
                'max_students' => $copyBatch->max_students,
                'order' => $copyBatch->order,
                'is_active' => $copyBatch->is_active,
            ];

            $prefillSubjects = $copyBatch->subjects->map(function ($subject, $index) {
                return [
                    'subject_id' => (string) $subject->id,
                    'price' => $subject->pivot->price ?? '',
                    'order' => $subject->pivot->order ?? $index,
                    'is_active' => (bool) $subject->pivot->is_active,
                ];
            })->values()->toArray();
        }

        $allSubjects = Subject::where('is_active', true)->orderBy('name')->get();

        return view('admin.batches.create', compact(
            'courses',
            'course',
            'allSubjects',
            'copyBatch',
            'prefillData',
            'prefillSubjects',
            'prefillCourseId'
        ));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'course_id' => 'required|exists:courses,id',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'admin_open_date' => 'nullable|date',
            'admin_closing_date' => 'nullable|date|after_or_equal:admin_open_date',
            'class_start_date' => 'nullable|date',
            'class_end_date' => 'nullable|date|after_or_equal:class_start_date',
            'max_students' => 'nullable|integer|min:1',
            'order' => 'nullable|integer|min:0',
            'is_active' => 'nullable|boolean',
            'subjects' => 'nullable|array',
            'subjects.*.subject_id' => 'required_with:subjects|exists:subjects,id',
            'subjects.*.price' => 'nullable|numeric|min:0',
            'subjects.*.order' => 'nullable|integer|min:0',
            'subjects.*.is_active' => 'nullable|boolean',
            'subjects.*.image' => 'nullable|string',
            'copy_batch_id' => 'nullable|exists:batches,id',
        ]);

        // Handle boolean
        $validated['is_active'] = $request->input('is_active', '0') === '1' || $request->input('is_active') === 1;
        $validated['current_students'] = 0;

        $batch = Batch::create($validated);

        // Handle pivot subjects
        if ($request->has('subjects') && is_array($request->subjects)) {
            $syncData = [];
            foreach ($request->subjects as $subjectData) {
                if (!empty($subjectData['subject_id'])) {
                    $pivotData = [
                        'price' => $subjectData['price'] ?? 0,
                        'order' => $subjectData['order'] ?? 0,
                        'is_active' => isset($subjectData['is_active']) && $subjectData['is_active'] === '1',
                    ];

                    // Handle image upload
                    if (!empty($subjectData['image'])) {
                        $pivotData['image'] = $this->handleImageUpload($subjectData['image'], 'batch_subjects');
                    }

                    $syncData[$subjectData['subject_id']] = $pivotData;
                }
            }
            $batch->subjects()->sync($syncData);
        }

        if ($request->filled('copy_batch_id')) {
            $this->copyBatchMaterials((int) $request->input('copy_batch_id'), $batch);
        }

        $course = Course::find($validated['course_id']);

        return redirect()->route('admin.batches.index', ['course' => $course->id])
            ->with('success', 'Batch created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Batch $batch)
    {
        $batch->load(['course', 'subjects', 'enrollments']);
        return view('admin.batches.show', compact('batch'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Batch $batch)
    {
        $courses = Course::where('is_active', true)->orderBy('title')->get();
        $allSubjects = Subject::where('is_active', true)->orderBy('name')->get();
        $batch->load([
            'subjects' => function ($query) {
                $query->orderByPivot('order');
            },
            'subjects.materials' => function ($query) {
                $query->orderBy('order');
            }
        ]);
        return view('admin.batches.edit', compact('batch', 'courses', 'allSubjects'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Batch $batch)
    {
        $validated = $request->validate([
            'course_id' => 'required|exists:courses,id',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'admin_open_date' => 'nullable|date',
            'admin_closing_date' => 'nullable|date|after_or_equal:admin_open_date',
            'class_start_date' => 'nullable|date',
            'class_end_date' => 'nullable|date|after_or_equal:class_start_date',
            'max_students' => 'nullable|integer|min:1',
            'order' => 'nullable|integer|min:0',
            'is_active' => 'nullable|boolean',
            'subjects' => 'nullable|array',
            'subjects.*.subject_id' => 'required_with:subjects|exists:subjects,id',
            'subjects.*.price' => 'nullable|numeric|min:0',
            'subjects.*.image' => 'nullable|string',
            'subjects.*.order' => 'nullable|integer|min:0',
            'subjects.*.is_active' => 'nullable|boolean',
            'subjects.*.books' => 'nullable|array',
            'subjects.*.books.*.id' => 'nullable|exists:batch_subject_materials,id',
            'subjects.*.books.*.book_version' => 'required_with:subjects.*.books|in:bangla_book,english_book,no_book',
            'subjects.*.books.*.title' => 'nullable|string|max:255',
            'subjects.*.books.*.description' => 'nullable|string',
            'subjects.*.books.*.price' => 'nullable|numeric|min:0',
            'subjects.*.books.*.is_active' => 'nullable|boolean',
            'deleted_books' => 'nullable|array',
            'deleted_books.*' => 'exists:batch_subject_materials,id',
        ]);

        // Ensure course_id cannot be changed
        $validated['course_id'] = $batch->course_id;

        // Handle boolean
        $validated['is_active'] = $request->input('is_active', '0') === '1' || $request->input('is_active') === 1;

        $batch->update($validated);

        // Handle subject updates and sync via pivot table
        if ($request->has('subjects') && is_array($request->subjects)) {
            $syncData = [];
            foreach ($request->subjects as $subjectData) {
                if (!empty($subjectData['subject_id'])) {
                    $pivotData = [
                        'price' => $subjectData['price'] ?? 0,
                        'order' => $subjectData['order'] ?? 0,
                        'is_active' => isset($subjectData['is_active']) && $subjectData['is_active'] === '1',
                    ];

                    // Find existing pivot record for image handling
                    $existingSubject = $batch->subjects()->where('subjects.id', $subjectData['subject_id'])->first();
                    $existingImage = $existingSubject ? $existingSubject->pivot->image : null;

                    // Handle image upload/update
                    if (!empty($subjectData['image'])) {
                        // Delete old image if exists
                        if ($existingImage && Storage::disk('public')->exists($existingImage)) {
                            Storage::disk('public')->delete($existingImage);
                        }
                        $pivotData['image'] = $this->handleImageUpload($subjectData['image'], 'batch_subjects');
                    } elseif (isset($subjectData['image']) && $subjectData['image'] === '') {
                        // Remove image
                        if ($existingImage && Storage::disk('public')->exists($existingImage)) {
                            Storage::disk('public')->delete($existingImage);
                        }
                        $pivotData['image'] = null;
                    } else {
                        // Keep current image
                        $pivotData['image'] = $existingImage;
                    }

                    $syncData[$subjectData['subject_id']] = $pivotData;

                    // Handle books for this subject (BatchSubjectMaterial still uses foreign keys)
                    if (isset($subjectData['books']) && is_array($subjectData['books'])) {
                        $subject = Subject::find($subjectData['subject_id']);
                        $this->handleSubjectBooks($batch, $subject, $subjectData['books']);
                    }
                }
            }
            $batch->subjects()->sync($syncData);
        } else {
            // If no subjects are provided, detach all
            $batch->subjects()->detach();
        }

        // Handle book deletions
        if ($request->has('deleted_books') && is_array($request->deleted_books)) {
            BatchSubjectMaterial::whereIn('id', $request->deleted_books)
                ->where('batch_id', $batch->id)
                ->delete();
        }

        return redirect()->route('admin.batches.index', ['course' => $batch->course_id])
            ->with('success', 'Batch updated successfully.');
    }

    /**
     * Copy subject book/material rows from a source batch into a newly created batch.
     */
    private function copyBatchMaterials(int $sourceBatchId, Batch $targetBatch): void
    {
        $sourceBatch = Batch::find($sourceBatchId);
        if (!$sourceBatch || (int) $sourceBatch->course_id !== (int) $targetBatch->course_id) {
            return;
        }

        $targetSubjectIds = $targetBatch->subjects()->pluck('subjects.id')->all();
        if (empty($targetSubjectIds)) {
            return;
        }

        BatchSubjectMaterial::where('batch_id', $sourceBatchId)
            ->whereIn('subject_id', $targetSubjectIds)
            ->orderBy('order')
            ->get()
            ->each(function (BatchSubjectMaterial $material) use ($targetBatch) {
                BatchSubjectMaterial::updateOrCreate(
                    [
                        'batch_id' => $targetBatch->id,
                        'subject_id' => $material->subject_id,
                        'book_version' => $material->book_version,
                    ],
                    [
                        'title' => $material->title,
                        'description' => $material->description,
                        'file_path' => $material->file_path,
                        'file_type' => $material->file_type,
                        'price' => $material->price,
                        'order' => $material->order,
                        'is_active' => $material->is_active,
                    ]
                );
            });
    }

    /**
     * Handle books for batch subjects
     */
    private function handleSubjectBooks(Batch $batch, Subject $subject, array $books)
    {
        $bookIds = [];
        $processedVersions = [];

        foreach ($books as $bookIndex => $bookData) {
            // Skip if book_version is empty
            if (empty($bookData['book_version'])) {
                continue;
            }

            $bookVersion = $bookData['book_version'];

            // Skip duplicates
            if (in_array($bookVersion, $processedVersions)) {
                continue;
            }

            $bookDataArray = [
                'batch_id' => $batch->id,
                'subject_id' => $subject->id,
                'book_version' => $bookVersion,
                'title' => $bookData['title'] ?? '',
                'description' => $bookData['description'] ?? null,
                'price' => (float) ($bookData['price'] ?? 0),
                'is_active' => isset($bookData['is_active']) && $bookData['is_active'] === '1',
                'order' => $bookIndex + 1,
            ];

            // Check if book ID is provided for update
            if (isset($bookData['id']) && !empty($bookData['id'])) {
                $book = BatchSubjectMaterial::find($bookData['id']);
                if ($book && $book->batch_id === $batch->id && $book->subject_id === $subject->id) {
                    $book->update($bookDataArray);
                    $bookIds[] = $book->id;
                    $processedVersions[] = $bookVersion;
                    continue;
                }
            }

            // Check if book with this version already exists
            $existingBook = BatchSubjectMaterial::where('batch_id', $batch->id)
                ->where('subject_id', $subject->id)
                ->where('book_version', $bookVersion)
                ->first();

            if ($existingBook) {
                $existingBook->update($bookDataArray);
                $bookIds[] = $existingBook->id;
            } else {
                $book = BatchSubjectMaterial::create($bookDataArray);
                $bookIds[] = $book->id;
            }

            $processedVersions[] = $bookVersion;
        }

        // Delete books not in the list (only if we have book IDs to keep)
        if (!empty($bookIds)) {
            BatchSubjectMaterial::where('batch_id', $batch->id)
                ->where('subject_id', $subject->id)
                ->whereNotIn('id', $bookIds)
                ->delete();
        }
    }

    /**
     * Handle image upload from base64 cropped image
     */
    private function handleImageUpload($imageData, $directory = 'subjects')
    {
        if (empty($imageData)) {
            return null;
        }

        // Check if it's base64 data
        if (preg_match('/^data:image\/(\w+);base64,/', $imageData, $matches)) {
            $imageType = strtolower($matches[1]);
            $imageData = substr($imageData, strpos($imageData, ',') + 1);
            $imageData = base64_decode($imageData);

            // Validate image type
            if (in_array($imageType, ['jpeg', 'jpg', 'png', 'webp'])) {
                // Ensure directory exists
                $storageDirectory = $directory;
                if (!Storage::disk('public')->exists($storageDirectory)) {
                    Storage::disk('public')->makeDirectory($storageDirectory);
                }

                // Generate filename
                $fileName = 'subject_' . time() . '_' . uniqid() . '.' . ($imageType === 'jpeg' ? 'jpg' : $imageType);
                $filePath = $storageDirectory . '/' . $fileName;

                // Save to storage
                Storage::disk('public')->put($filePath, $imageData);

                return $filePath;
            }
        }

        return null;
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Batch $batch)
    {
        $courseId = $batch->course_id;
        $batch->delete();

        return redirect()->route('admin.batches.index', ['course' => $courseId])
            ->with('success', 'Batch deleted successfully.');
    }
}
