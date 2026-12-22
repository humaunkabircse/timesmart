<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Advertisement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;

class AdvertisementController extends Controller implements HasMiddleware
{
    public static function middleware(): array
    {
        return [
            new Middleware('permission:view advertisement', only: ['index']),
            new Middleware('permission:create advertisement', only: ['create', 'store']),
            new Middleware('permission:edit advertisement', only: ['edit', 'update']),
            new Middleware('permission:delete advertisement', only: ['destroy']),
        ];
    }
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $advertisements = Advertisement::latest()->get();
        return view('admin.advertisements.index', compact('advertisements'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.advertisements.create');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Advertisement $advertisement)
    {
        return view('admin.advertisements.edit', compact('advertisement'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'nullable|string|max:255',
            'text' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'link' => 'nullable|url',
            'is_active' => 'nullable|boolean',
            'display_duration' => 'nullable|integer|min:1|max:30',
        ]);

        // Handle boolean from form data - checkbox sends "1" when checked, "0" when unchecked (via hidden input)
        $validated['is_active'] = $request->input('is_active', '0') === '1' || $request->input('is_active') === 1;

        // Convert seconds to milliseconds for storage
        if ($request->has('display_duration')) {
            $validated['display_duration'] = $request->input('display_duration') * 1000;
        }

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('advertisements', 'public');
        }

        $advertisement = Advertisement::create($validated);

        return redirect()->route('admin.advertisements.index')->with('success', 'Advertisement created successfully');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Advertisement $advertisement)
    {
        $validated = $request->validate([
            'title' => 'nullable|string|max:255',
            'text' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'link' => 'nullable|url',
            'is_active' => 'nullable|boolean',
            'display_duration' => 'nullable|integer|min:1|max:30',
        ]);

        // Handle boolean from form data
        $validated['is_active'] = $request->input('is_active', '0') === '1' || $request->input('is_active') === 1;

        // Convert seconds to milliseconds for storage
        if ($request->has('display_duration')) {
            $validated['display_duration'] = $request->input('display_duration') * 1000;
        }

        if ($request->hasFile('image')) {
            // Delete old image
            if ($advertisement->image) {
                Storage::disk('public')->delete($advertisement->image);
            }
            $validated['image'] = $request->file('image')->store('advertisements', 'public');
        } else {
            // Keep existing image if no new one uploaded
            unset($validated['image']);
        }

        $advertisement->update($validated);

        return redirect()->route('admin.advertisements.index')->with('success', 'Advertisement updated successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Advertisement $advertisement)
    {
        // Delete image file if exists
        if ($advertisement->image) {
            Storage::disk('public')->delete($advertisement->image);
        }

        $advertisement->delete();

        return redirect()->route('admin.advertisements.index')->with('success', 'Advertisement deleted successfully');
    }
}

