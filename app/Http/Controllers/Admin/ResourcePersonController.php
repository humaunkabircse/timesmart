<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ResourcePerson;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;

class ResourcePersonController extends Controller implements HasMiddleware
{
    public static function middleware(): array
    {
        return [
            new Middleware('permission:view resource person', only: ['index']),
            new Middleware('permission:create resource person', only: ['create', 'store', 'uploadCroppedImage']),
            new Middleware('permission:edit resource person', only: ['edit', 'update', 'uploadCroppedImage']),
            new Middleware('permission:delete resource person', only: ['destroy']),
        ];
    }
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $resourcePersons = ResourcePerson::orderBy('order')->orderBy('created_at', 'desc')->get();
        return view('admin.resource-persons.index', compact('resourcePersons'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.resource-persons.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Conditional validation: image can be a file OR a string path
        $rules = [
            'name' => 'required|string|max:255',
            'designation' => 'nullable|string|max:255',
            'company' => 'nullable|string|max:255',
            'short_description' => 'nullable|string',
            'order' => 'nullable|integer|min:0',
            'is_active' => 'nullable|boolean',
        ];

        // Only validate as image if it's a file upload
        if ($request->hasFile('image')) {
            $rules['image'] = 'nullable|image|mimes:jpeg,jpg,png,gif,webp|max:2048';
        } else {
            // If it's a string path from cropper, just validate it's a string
            $rules['image'] = 'nullable|string';
        }

        $validated = $request->validate($rules);

        // Handle image upload
        if ($request->hasFile('image')) {
            $directory = 'resource-persons';
            if (!Storage::disk('public')->exists($directory)) {
                Storage::disk('public')->makeDirectory($directory);
            }
            $validated['image'] = $request->file('image')->store($directory, 'public');
        } elseif ($request->filled('image')) {
            // Image path from cropper
            $validated['image'] = $request->input('image');
        }

        // Handle boolean checkbox - map is_active to status
        $validated['status'] = $request->has('is_active') ? (bool) $request->input('is_active') : true;
        unset($validated['is_active']);

        ResourcePerson::create($validated);

        return redirect()->route('admin.resource-persons.index')
            ->with('success', 'Resource Person created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(ResourcePerson $resourcePerson)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(ResourcePerson $resourcePerson)
    {
        return view('admin.resource-persons.edit', compact('resourcePerson'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, ResourcePerson $resourcePerson)
    {
        // Conditional validation: image can be a file OR a string path
        $rules = [
            'name' => 'required|string|max:255',
            'designation' => 'nullable|string|max:255',
            'company' => 'nullable|string|max:255',
            'short_description' => 'nullable|string',
            'order' => 'nullable|integer|min:0',
            'is_active' => 'nullable|boolean',
        ];

        // Only validate as image if it's a file upload
        if ($request->hasFile('image')) {
            $rules['image'] = 'nullable|image|mimes:jpeg,jpg,png,gif,webp|max:2048';
        } else {
            // If it's a string path from cropper, just validate it's a string
            $rules['image'] = 'nullable|string';
        }

        $validated = $request->validate($rules);

        // Handle image upload
        if ($request->hasFile('image')) {
            // Delete old image
            if ($resourcePerson->image && Storage::disk('public')->exists($resourcePerson->image)) {
                Storage::disk('public')->delete($resourcePerson->image);
            }

            $directory = 'resource-persons';
            if (!Storage::disk('public')->exists($directory)) {
                Storage::disk('public')->makeDirectory($directory);
            }
            $validated['image'] = $request->file('image')->store($directory, 'public');
        } elseif ($request->filled('image')) {
            // Image path from cropper - delete old if different
            if ($resourcePerson->image && $resourcePerson->image !== $request->input('image') && Storage::disk('public')->exists($resourcePerson->image)) {
                Storage::disk('public')->delete($resourcePerson->image);
            }
            $validated['image'] = $request->input('image');
        } else {
            // If image is empty and not being updated, keep the existing one
            unset($validated['image']);
        }

        // Handle boolean checkbox - map is_active to status
        $validated['status'] = $request->has('is_active') ? (bool) $request->input('is_active') : false;
        unset($validated['is_active']);

        $resourcePerson->update($validated);

        return redirect()->back()->with('success', 'Resource Person updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(ResourcePerson $resourcePerson)
    {
        // Delete image
        if ($resourcePerson->image && Storage::disk('public')->exists($resourcePerson->image)) {
            Storage::disk('public')->delete($resourcePerson->image);
        }

        $resourcePerson->delete();

        return redirect()->route('admin.resource-persons.index')
            ->with('success', 'Resource Person deleted successfully.');
    }

    /**
     * Upload cropped image
     */
    public function uploadCroppedImage(Request $request)
    {
        $request->validate([
            'cropped_image' => 'required|image|mimes:jpeg,jpg,png|max:2048',
        ]);

        try {
            $directory = 'resource-persons';
            if (!Storage::disk('public')->exists($directory)) {
                Storage::disk('public')->makeDirectory($directory);
            }

            $file = $request->file('cropped_image');
            $filename = 'resource_person_' . time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            $path = $file->storeAs($directory, $filename, 'public');

            return response()->json([
                'success' => true,
                'path' => $path,
                'url' => asset('storage/' . $path),
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error uploading image: ' . $e->getMessage(),
            ], 500);
        }
    }
}
