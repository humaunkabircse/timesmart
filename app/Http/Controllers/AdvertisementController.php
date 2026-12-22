<?php

namespace App\Http\Controllers;

use App\Models\Advertisement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AdvertisementController extends Controller
{
    /**
     * Get active advertisement for display
     */
    public function getActive()
    {
        $advertisement = Advertisement::where('is_active', true)
            ->latest()
            ->first();

        if ($advertisement) {
            return response()->json([
                'id' => $advertisement->id,
                'title' => $advertisement->title,
                'text' => $advertisement->text,
                'image' => $advertisement->image_url,
                'link' => $advertisement->link,
                'display_duration' => $advertisement->display_duration,
            ]);
        }

        return response()->json(null);
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $advertisements = Advertisement::latest()->get()->map(function ($ad) {
            return [
                'id' => $ad->id,
                'title' => $ad->title,
                'text' => $ad->text,
                'image' => $ad->image,
                'image_url' => $ad->image_url,
                'link' => $ad->link,
                'is_active' => $ad->is_active,
                'display_duration' => $ad->display_duration,
                'created_at' => $ad->created_at,
                'updated_at' => $ad->updated_at,
            ];
        });
        return response()->json($advertisements);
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
            'display_duration' => 'nullable|integer|min:1000|max:30000',
        ]);

        // Handle boolean from form data
        if ($request->has('is_active')) {
            $isActive = $request->input('is_active');
            $validated['is_active'] = filter_var($isActive, FILTER_VALIDATE_BOOLEAN, FILTER_NULL_ON_FAILURE) ?? ($isActive === '1' || $isActive === 1);
        }

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('advertisements', 'public');
        }

        $advertisement = Advertisement::create($validated);

        return response()->json($advertisement, 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Advertisement $advertisement)
    {
        return response()->json($advertisement);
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
            'display_duration' => 'nullable|integer|min:1000|max:30000',
        ]);

        // Handle boolean from form data
        if ($request->has('is_active')) {
            $isActive = $request->input('is_active');
            $validated['is_active'] = filter_var($isActive, FILTER_VALIDATE_BOOLEAN, FILTER_NULL_ON_FAILURE) ?? ($isActive === '1' || $isActive === 1);
        }

        if ($request->hasFile('image')) {
            // Delete old image
            if ($advertisement->image) {
                Storage::disk('public')->delete($advertisement->image);
            }
            $validated['image'] = $request->file('image')->store('advertisements', 'public');
        }

        $advertisement->update($validated);

        return response()->json($advertisement);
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

        return response()->json(['message' => 'Advertisement deleted successfully']);
    }
}
