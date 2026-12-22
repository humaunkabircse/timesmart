<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;

class ServiceController extends Controller implements HasMiddleware
{
    public static function middleware(): array
    {
        return [
            new Middleware('permission:view service', only: ['index']),
            new Middleware('permission:create service', only: ['create', 'store', 'storeField', 'storeFileRequirement', 'uploadCroppedImage']),
            new Middleware('permission:edit service', only: ['edit', 'update', 'updateField', 'updateFileRequirement', 'uploadCroppedImage']),
            new Middleware('permission:delete service', only: ['destroy', 'destroyField', 'destroyFileRequirement']),
        ];
    }
    public function index()
    {
        $services = Service::orderBy('order')->orderBy('created_at', 'desc')->get();
        return view('admin.services.index', compact('services'));
    }

    public function create()
    {
        return view('admin.services.create');
    }

    public function store(Request $request)
    {
        // Conditional validation: image can be a file OR a string path
        $rules = [
            'name' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255|unique:services',
            'description' => 'nullable|string',
            'short_description' => 'nullable|string|max:500',
            'price' => 'required|numeric|min:0',
            'order' => 'nullable|integer|min:0',
            'is_active' => 'nullable|boolean',
            'requires_payment' => 'nullable|boolean',
            'requires_courier_charge' => 'nullable|boolean',
            'instructions' => 'nullable|string',
            'show_description' => 'nullable|boolean',
        ];

        // Only validate as image if it's a file upload
        if ($request->hasFile('image')) {
            $rules['image'] = 'nullable|image|mimes:jpeg,jpg,png,gif,webp|max:2048';
        } else {
            // If it's a string path from cropper, just validate it's a string
            $rules['image'] = 'nullable|string';
        }

        $validated = $request->validate($rules);

        if (empty($validated['slug'])) {
            $validated['slug'] = Str::slug($validated['name']);
        }

        // Handle image upload
        if ($request->hasFile('image')) {
            $directory = 'services';
            if (!Storage::disk('public')->exists($directory)) {
                Storage::disk('public')->makeDirectory($directory);
            }
            $validated['image'] = $request->file('image')->store($directory, 'public');
        } elseif ($request->filled('image')) {
            // Image path from cropper
            $validated['image'] = $request->input('image');
        }

        // Handle boolean checkboxes - if not present in request, set to false
        $validated['is_active'] = $request->has('is_active') ? (bool) $request->input('is_active') : false;
        $validated['requires_payment'] = $request->has('requires_payment') ? (bool) $request->input('requires_payment') : false;
        $validated['requires_courier_charge'] = $request->has('requires_courier_charge') ? (bool) $request->input('requires_courier_charge') : false;
        $validated['show_description'] = $request->has('show_description') ? (bool) $request->input('show_description') : true;

        $service = Service::create($validated);
        $service->updateSeo($request->all());

        // Handle fields if provided
        if ($request->has('fields') && is_array($request->fields)) {
            foreach ($request->fields as $fieldData) {
                if (!empty($fieldData['label']) && !empty($fieldData['name'])) {
                    $service->fields()->create([
                        'label' => $fieldData['label'],
                        'name' => $fieldData['name'],
                        'type' => $fieldData['type'] ?? 'text',
                        'placeholder' => $fieldData['placeholder'] ?? null,
                        'help_text' => $fieldData['help_text'] ?? null,
                        'is_required' => isset($fieldData['is_required']) && $fieldData['is_required'] == '1',
                        'order' => $fieldData['order'] ?? 0,
                        'show_description' => $request->has('show_description') ? (bool) $request->input('show_description') : true,
                    ]);
                }
            }
        }

        // Handle file requirements if provided
        if ($request->has('file_requirements') && is_array($request->file_requirements)) {
            foreach ($request->file_requirements as $reqData) {
                if (!empty($reqData['label']) && !empty($reqData['name'])) {
                    $service->fileRequirements()->create([
                        'label' => $reqData['label'],
                        'name' => $reqData['name'],
                        'description' => $reqData['description'] ?? null,
                        'allowed_types' => $reqData['allowed_types'] ?? null,
                        'max_size' => !empty($reqData['max_size']) ? (int) $reqData['max_size'] : null,
                        'is_required' => isset($reqData['is_required']) && $reqData['is_required'] == '1',
                        'allow_multiple' => isset($reqData['allow_multiple']) && $reqData['allow_multiple'] == '1',
                        'order' => $reqData['order'] ?? 0,
                    ]);
                }
            }
        }

        return redirect()->route('admin.services.edit', $service)
            ->with('success', 'Service created successfully.');
    }

    public function edit(Service $service)
    {
        $service->load(['fields', 'fileRequirements']);
        return view('admin.services.edit', compact('service'));
    }

    public function update(Request $request, Service $service)
    {
        // Conditional validation: image can be a file OR a string path
        $rules = [
            'name' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255|unique:services,slug,' . $service->id,
            'description' => 'nullable|string',
            'short_description' => 'nullable|string|max:500',
            'price' => 'required|numeric|min:0',
            'order' => 'nullable|integer|min:0',
            'is_active' => 'nullable|boolean',
            'requires_payment' => 'nullable|boolean',
            'requires_courier_charge' => 'nullable|boolean',
            'instructions' => 'nullable|string',
            'show_description' => 'nullable|boolean',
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
            if ($service->image && Storage::disk('public')->exists($service->image)) {
                Storage::disk('public')->delete($service->image);
            }

            $directory = 'services';
            if (!Storage::disk('public')->exists($directory)) {
                Storage::disk('public')->makeDirectory($directory);
            }
            $validated['image'] = $request->file('image')->store($directory, 'public');
        } elseif ($request->filled('image')) {
            // Image path from cropper - delete old if different
            if ($service->image && $service->image !== $request->input('image') && Storage::disk('public')->exists($service->image)) {
                Storage::disk('public')->delete($service->image);
            }
            $validated['image'] = $request->input('image');
        } else {
            // If image is empty and not being updated, keep the existing one
            unset($validated['image']);
        }

        // Handle boolean checkboxes - if not present in request, set to false
        $validated['is_active'] = $request->has('is_active') ? (bool) $request->input('is_active') : false;
        $validated['requires_payment'] = $request->has('requires_payment') ? (bool) $request->input('requires_payment') : false;
        $validated['requires_courier_charge'] = $request->has('requires_courier_charge') ? (bool) $request->input('requires_courier_charge') : false;
        $validated['show_description'] = $request->has('show_description') ? (bool) $request->input('show_description') : false;
        $service->update($validated);
        $service->updateSeo($request->all());

        return redirect()->back()->with('success', 'Service updated successfully.');
    }

    public function destroy(Service $service)
    {
        // Delete image
        if ($service->image && Storage::disk('public')->exists($service->image)) {
            Storage::disk('public')->delete($service->image);
        }

        $service->delete();

        return redirect()->route('admin.services.index')
            ->with('success', 'Service deleted successfully.');
    }

    // Field management methods
    public function storeField(Request $request, Service $service)
    {
        $validated = $request->validate([
            'label' => 'required|string|max:255',
            'name' => 'required|string|max:255|regex:/^[a-z_]+$/',
            'type' => 'required|in:text,textarea,email,number,select,checkbox,radio,date',
            'options' => 'nullable|array',
            'placeholder' => 'nullable|string|max:255',
            'help_text' => 'nullable|string',
            'is_required' => 'nullable|boolean',
            'validation_rules' => 'nullable|string',
            'order' => 'nullable|integer|min:0',
        ]);

        $service->fields()->create($validated);

        return redirect()->back()->with('success', 'Field added successfully.');
    }

    public function updateField(Request $request, Service $service, $fieldId)
    {
        $field = $service->fields()->findOrFail($fieldId);

        $validated = $request->validate([
            'label' => 'required|string|max:255',
            'name' => 'required|string|max:255|regex:/^[a-z_]+$/',
            'type' => 'required|in:text,textarea,email,number,select,checkbox,radio,date',
            'options' => 'nullable|array',
            'placeholder' => 'nullable|string|max:255',
            'help_text' => 'nullable|string',
            'is_required' => 'nullable|boolean',
            'validation_rules' => 'nullable|string',
            'order' => 'nullable|integer|min:0',
        ]);

        $field->update($validated);

        return redirect()->back()->with('success', 'Field updated successfully.');
    }

    public function destroyField(Service $service, $fieldId)
    {
        $field = $service->fields()->findOrFail($fieldId);
        $field->delete();

        return redirect()->back()->with('success', 'Field deleted successfully.');
    }

    // File requirement management methods
    public function storeFileRequirement(Request $request, Service $service)
    {
        $validated = $request->validate([
            'label' => 'required|string|max:255',
            'name' => 'required|string|max:255|regex:/^[a-z_]+$/',
            'description' => 'nullable|string',
            'allowed_types' => 'nullable|string',
            'max_size' => 'nullable|integer|min:1',
            'is_required' => 'nullable|boolean',
            'allow_multiple' => 'nullable|boolean',
            'order' => 'nullable|integer|min:0',
        ]);

        $service->fileRequirements()->create($validated);

        return redirect()->back()->with('success', 'File requirement added successfully.');
    }

    public function updateFileRequirement(Request $request, Service $service, $requirementId)
    {
        $requirement = $service->fileRequirements()->findOrFail($requirementId);

        $validated = $request->validate([
            'label' => 'required|string|max:255',
            'name' => 'required|string|max:255|regex:/^[a-z_]+$/',
            'description' => 'nullable|string',
            'allowed_types' => 'nullable|string',
            'max_size' => 'nullable|integer|min:1',
            'is_required' => 'nullable|boolean',
            'allow_multiple' => 'nullable|boolean',
            'order' => 'nullable|integer|min:0',
        ]);

        $requirement->update($validated);

        return redirect()->back()->with('success', 'File requirement updated successfully.');
    }

    public function destroyFileRequirement(Service $service, $requirementId)
    {
        $requirement = $service->fileRequirements()->findOrFail($requirementId);
        $requirement->delete();

        return redirect()->back()->with('success', 'File requirement deleted successfully.');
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
            $directory = 'services';
            if (!Storage::disk('public')->exists($directory)) {
                Storage::disk('public')->makeDirectory($directory);
            }

            $file = $request->file('cropped_image');
            $filename = 'service_' . time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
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

