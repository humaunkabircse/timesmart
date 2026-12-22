<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Slide;
use App\Models\SiteSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;

class SlideController extends Controller implements HasMiddleware
{
    public static function middleware(): array
    {
        return [
            new Middleware('permission:view slide', only: ['index', 'datatable', 'show', 'getAll']),
            new Middleware('permission:create slide', only: ['create', 'store']),
            new Middleware('permission:edit slide', only: ['edit', 'update']),
            new Middleware('permission:delete slide', only: ['destroy']),
        ];
    }
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('admin.slides.index');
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
        $columns = ['order', 'title', 'is_active'];
        $orderBy = $columns[$orderColumn] ?? 'order';

        // Build query
        $query = Slide::query();

        // Apply search
        if (!empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('subtitle', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            });
        }

        // Get total count before filtering
        $recordsTotal = Slide::count();
        $recordsFiltered = $query->count();

        // Apply ordering and pagination
        $slides = $query->orderBy($orderBy, $orderDir)
            ->skip($start)
            ->take($length)
            ->get();

        // Format data for DataTables
        $data = $slides->map(function ($slide) {
            $preview = $slide->background_image_url
                ? '<img src="' . $slide->background_image_url . '" alt="Preview" class="img-thumbnail" style="max-height: 60px; max-width: 120px; object-fit: cover;" />'
                : '<span class="text-muted">No image</span>';

            $titleHtml = '<div class="fw-semibold">' . ($slide->title ?: 'No Title') . '</div>';
            if ($slide->subtitle) {
                $titleHtml .= '<div class="text-muted small">' . $slide->subtitle . '</div>';
            }

            $statusBadge = $slide->is_active
                ? '<span class="badge bg-success">Active</span>'
                : '<span class="badge bg-secondary">Inactive</span>';

            $actions = '<div class="d-flex gap-1">';
            $actions .= '<a href="' . route('admin.slides.edit', $slide) . '" class="btn btn-sm btn-primary" title="Edit"><i class="ri-edit-line"></i></a>';
            $actions .= '<button type="button" class="btn btn-sm btn-danger delete-slide-btn" data-slide-id="' . $slide->id . '" data-slide-title="' . ($slide->title ?: 'Untitled Slide') . '" title="Delete"><i class="ri-delete-bin-line"></i></button>';
            $actions .= '</div>';

            return [
                'order' => $slide->order,
                'title' => $titleHtml,
                'preview' => $preview,
                'status' => $statusBadge,
                'actions' => $actions,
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
        return view('admin.slides.create');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Slide $slide)
    {
        return view('admin.slides.edit', compact('slide'));
    }

    /**
     * Get all slides for API
     */
    public function getAll()
    {
        $slides = Slide::orderBy('order')->get()->map(function ($slide) {
            return [
                'id' => $slide->id,
                'title' => $slide->title,
                'subtitle' => $slide->subtitle,
                'description' => $slide->description,
                'background_image' => $slide->background_image,
                'background_image_url' => $slide->background_image_url,
                'link' => $slide->link,
                'button_text' => $slide->button_text,
                'button_link' => $slide->button_link,
                'button2_text' => $slide->button2_text,
                'button2_link' => $slide->button2_link,
                'is_active' => $slide->is_active,
                'order' => $slide->order,
                'created_at' => $slide->created_at,
                'updated_at' => $slide->updated_at,
            ];
        });
        return response()->json($slides);
    }

    /**
     * Get active slides for frontend
     */
    public function getActive()
    {
        $slides = Slide::where('is_active', true)
            ->orderBy('order')
            ->get()
            ->map(function ($slide) {
                return [
                    'id' => $slide->id,
                    'title' => $slide->title,
                    'subtitle' => $slide->subtitle,
                    'description' => $slide->description,
                    'background_image_url' => $slide->background_image_url,
                    'link' => $slide->link,
                    'button_text' => $slide->button_text,
                    'button_link' => $slide->button_link,
                    'button2_text' => $slide->button2_text,
                    'button2_link' => $slide->button2_link,
                ];
            });

        // Get slider speed setting (in seconds, convert to milliseconds)
        $sliderSpeed = SiteSetting::getValue('home_hero_slider_speed', '5');
        $sliderSpeedMs = floatval($sliderSpeed) * 1000; // Convert seconds to milliseconds

        $sideButtons = json_decode(SiteSetting::getValue('home_hero_side_buttons', '[]'), true) ?? [];

        return response()->json([
            'slides' => $slides,
            'speed' => $sliderSpeedMs, // Speed in milliseconds
            'side_buttons' => is_array($sideButtons) ? $sideButtons : [],
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'nullable|string|max:255',
            'subtitle' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'background_image' => 'nullable|string', // Base64 encoded image from cropper
            'link' => 'nullable|string|max:255',
            'button_text' => 'nullable|string|max:255',
            'button_link' => 'nullable|string|max:255',
            'button2_text' => 'nullable|string|max:255',
            'button2_link' => 'nullable|string|max:255',
            'is_active' => 'nullable|boolean',
            'order' => 'nullable|integer|min:0',
        ]);

        // Handle boolean from form data - checkbox sends "1" when checked, "0" when unchecked (via hidden input)
        $validated['is_active'] = $request->input('is_active', '0') === '1' || $request->input('is_active') === 1;

        // Handle base64 image from cropper
        if ($request->has('background_image') && $request->background_image) {
            $imageData = $request->background_image;

            // Check if it's base64 data
            if (preg_match('/^data:image\/(\w+);base64,/', $imageData, $type)) {
                $imageData = substr($imageData, strpos($imageData, ',') + 1);
                $imageData = base64_decode($imageData);
                $type = strtolower($type[1]);

                if (!in_array($type, ['jpg', 'jpeg', 'png', 'gif', 'webp'])) {
                    return response()->json(['error' => 'Invalid image type'], 422);
                }

                $filename = 'slides/' . uniqid() . '.' . $type;
                Storage::disk('public')->put($filename, $imageData);
                $validated['background_image'] = $filename;
            } else {
                // If it's already a path, keep it
                $validated['background_image'] = $imageData;
            }
        }

        $slide = Slide::create($validated);

        return redirect()->route('admin.slides.index')->with('success', 'Slide created successfully');
    }

    /**
     * Display the specified resource.
     */
    public function show(Slide $slide)
    {
        return response()->json([
            'id' => $slide->id,
            'title' => $slide->title,
            'subtitle' => $slide->subtitle,
            'description' => $slide->description,
            'background_image' => $slide->background_image,
            'background_image_url' => $slide->background_image_url,
            'link' => $slide->link,
            'button_text' => $slide->button_text,
            'button_link' => $slide->button_link,
            'button2_text' => $slide->button2_text,
            'button2_link' => $slide->button2_link,
            'is_active' => $slide->is_active,
            'order' => $slide->order,
            'created_at' => $slide->created_at,
            'updated_at' => $slide->updated_at,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Slide $slide)
    {
        $validated = $request->validate([
            'title' => 'nullable|string|max:255',
            'subtitle' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'background_image' => 'nullable|string', // Base64 encoded image from cropper
            'link' => 'nullable|string|max:255',
            'button_text' => 'nullable|string|max:255',
            'button_link' => 'nullable|string|max:255',
            'button2_text' => 'nullable|string|max:255',
            'button2_link' => 'nullable|string|max:255',
            'is_active' => 'nullable|boolean',
            'order' => 'nullable|integer|min:0',
        ]);

        // Handle boolean from form data - checkbox sends "1" when checked, "0" when unchecked (via hidden input)
        $validated['is_active'] = $request->input('is_active', '0') === '1' || $request->input('is_active') === 1;

        // Handle base64 image from cropper
        if ($request->has('background_image') && $request->background_image) {
            $imageData = $request->background_image;

            // Check if it's base64 data
            if (preg_match('/^data:image\/(\w+);base64,/', $imageData, $type)) {
                // Delete old image
                if ($slide->background_image) {
                    Storage::disk('public')->delete($slide->background_image);
                }

                $imageData = substr($imageData, strpos($imageData, ',') + 1);
                $imageData = base64_decode($imageData);
                $type = strtolower($type[1]);

                if (!in_array($type, ['jpg', 'jpeg', 'png', 'gif', 'webp'])) {
                    return response()->json(['error' => 'Invalid image type'], 422);
                }

                $filename = 'slides/' . uniqid() . '.' . $type;
                Storage::disk('public')->put($filename, $imageData);
                $validated['background_image'] = $filename;
            } else {
                // If it's already a path, keep it
                $validated['background_image'] = $imageData;
            }
        } else {
            // If no new image provided, keep the existing one
            unset($validated['background_image']);
        }

        $slide->update($validated);

        return redirect()->route('admin.slides.index')->with('success', 'Slide updated successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Slide $slide)
    {
        // Delete image file if exists
        if ($slide->background_image) {
            Storage::disk('public')->delete($slide->background_image);
        }

        $slide->delete();

        return redirect()->route('admin.slides.index')->with('success', 'Slide deleted successfully');
    }
}
