<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\SubjectRequest;
use App\Models\Subject;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;

class SubjectController extends Controller implements HasMiddleware
{
    /**
     * Get the middleware that should be assigned to the controller.
     */
    public static function middleware(): array
    {
        return [
            new Middleware('permission:view subject', only: ['index', 'datatable', 'show']),
            new Middleware('permission:create subject', only: ['create', 'store']),
            new Middleware('permission:edit subject', only: ['edit', 'update', 'uploadCroppedImage']),
            new Middleware('permission:delete subject', only: ['destroy']),
        ];
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('admin.subjects.index');
    }

    public function datatable(Request $request)
    {
        $draw = $request->get('draw');
        $start = $request->get('start', 0);
        $length = $request->get('length', 10);
        $search = $request->get('search')['value'] ?? '';

        // Handle ordering
        $orderColumn = 0;
        $orderDir = 'asc';
        if ($request->has('order') && !empty($request->get('order'))) {
            $orderColumn = $request->get('order')[0]['column'] ?? 0;
            $orderDir = $request->get('order')[0]['dir'] ?? 'asc';
        }

        // Column mapping
        $columns = ['image', 'code', 'name', 'description', 'is_active'];
        $orderBy = $columns[$orderColumn] ?? 'code';

        // Build query
        $query = Subject::query();

        // Apply search
        if (!empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('code', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            });
        }

        // Get count
        $recordsTotal = Subject::count();
        $recordsFiltered = $query->count();

        // Apply ordering and pagination
        $subjects = $query->orderBy($orderBy, $orderDir)
            ->skip($start)
            ->take($length)
            ->get();

        // Format data
        $data = $subjects->map(function ($subject) {
            $imageHtml = $subject->image
                ? '<img src="' . asset('storage/' . $subject->image) . '" alt="' . $subject->name . '" class="img-thumbnail" style="height: 50px; width: 50px; object-fit: cover;">'
                : '<div class="bg-light d-flex align-items-center justify-content-center border rounded" style="height: 50px; width: 50px;"><i class="ri-image-line text-muted fs-24"></i></div>';

            $statusHtml = $subject->is_active
                ? '<span class="badge bg-success">Active</span>'
                : '<span class="badge bg-secondary">Inactive</span>';

            $actionsHtml = '
                <a href="' . route('admin.subjects.edit', $subject) . '" class="btn btn-sm btn-primary me-1">
                    <i class="ri-edit-line"></i> Edit
                </a>
                <button type="button" class="btn btn-sm btn-danger" data-bs-toggle="modal"
                    data-bs-target="#deleteSubjectModal" data-subject-id="' . $subject->id . '"
                    data-subject-name="' . $subject->name . '">
                    <i class="ri-delete-bin-line"></i> Delete
                </button>
            ';

            return [
                'image' => $imageHtml,
                'code' => '<div class="fw-semibold">' . $subject->code . '</div>',
                'name' => '<div class="fw-semibold">' . $subject->name . '</div>',
                'description' => '<div class="text-truncate" style="max-width: 250px;" title="' . ($subject->description ?? '') . '">' . ($subject->description ?? 'N/A') . '</div>',
                'is_active' => $statusHtml,
                'actions' => $actionsHtml,
            ];
        });

        return response()->json([
            'draw' => intval($draw),
            'recordsTotal' => $recordsTotal,
            'recordsFiltered' => $recordsFiltered,
            'data' => $data,
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.subjects.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(SubjectRequest $request)
    {
        $validated = $request->validated();

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('subjects', 'public');
        } elseif ($request->filled('image')) {
            $validated['image'] = $request->input('image');
        }

        $validated['is_active'] = $request->input('is_active') === '1' || $request->input('is_active') === 1;

        $subject = Subject::create($validated);
        $subject->updateSeo($request->all());

        return redirect()->route('admin.subjects.index')->with('success', 'Subject created successfully');
    }

    /**
     * Display the specified resource.
     */
    public function show(Subject $subject)
    {
        return view('admin.subjects.show', compact('subject'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Subject $subject)
    {
        return view('admin.subjects.edit', compact('subject'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(SubjectRequest $request, Subject $subject)
    {
        $validated = $request->validated();

        if ($request->hasFile('image')) {
            // Delete old image
            if ($subject->image && Storage::disk('public')->exists($subject->image)) {
                Storage::disk('public')->delete($subject->image);
            }
            $validated['image'] = $request->file('image')->store('subjects', 'public');
        } elseif ($request->filled('image')) {
            // Image path from cropper - delete old if different
            if ($subject->image && $subject->image !== $request->input('image') && Storage::disk('public')->exists($subject->image)) {
                Storage::disk('public')->delete($subject->image);
            }
            $validated['image'] = $request->input('image');
        } else {
            // If image is empty and not being updated, keep the existing one
            unset($validated['image']);
        }

        $validated['is_active'] = $request->input('is_active') === '1' || $request->input('is_active') === 1;

        $subject->update($validated);
        $subject->updateSeo($request->all());

        return redirect()->route('admin.subjects.index')->with('success', 'Subject updated successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Subject $subject)
    {
        if ($subject->image) {
            Storage::disk('public')->delete($subject->image);
        }

        $subject->delete();

        return redirect()->route('admin.subjects.index')->with('success', 'Subject deleted successfully');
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
            $path = $request->file('cropped_image')->store('subjects', 'public');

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
     * Check if the subject code is unique via AJAX
     */
    public function checkCodeUniqueness(Request $request)
    {
        $code = $request->get('code');
        $id = $request->get('id');

        $query = Subject::where('code', $code);

        if ($id) {
            $query->where('id', '!=', $id);
        }

        $exists = $query->exists();

        return response()->json([
            'unique' => !$exists
        ]);
    }
}
