<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\FreeResource;
use App\Models\FreeResourceItem;
use App\Services\YouTubeService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;

class FreeResourceController extends Controller implements HasMiddleware
{
    public static function middleware(): array
    {
        return [
            new Middleware('permission:view free resource', only: ['index', 'show', 'showItem', 'fetchVideoDetails']),
            new Middleware('permission:create free resource', only: ['create', 'store', 'storeItem', 'uploadCroppedThumbnail']),
            new Middleware('permission:edit free resource', only: ['edit', 'update', 'updateItem', 'uploadCroppedThumbnail']),
            new Middleware('permission:delete free resource', only: ['destroy', 'destroyItem']),
        ];
    }
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $freeResources = FreeResource::orderBy('created_at', 'desc')->get();
        return view('admin.free-resources.index', compact('freeResources'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.free-resources.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Increase PHP upload limits for file uploads
        @ini_set('upload_max_filesize', '100M');
        @ini_set('post_max_size', '110M');
        @ini_set('max_execution_time', '300');
        @ini_set('memory_limit', '256M');

        // Check if PHP rejected the upload due to size limits
        $contentLength = $request->header('Content-Length');
        if ($contentLength) {
            $postMaxSize = ini_get('post_max_size');
            // Convert post_max_size to bytes (handles formats like "8M", "100M", etc.)
            $postMaxSizeBytes = $this->convertToBytes($postMaxSize);
            if ((int) $contentLength > $postMaxSizeBytes) {
                return back()->withErrors(['file' => "The file is too large. Maximum allowed size is {$postMaxSize}. Please reduce the file size and try again."])->withInput();
            }
        }

        // Check $_FILES for PHP upload errors
        if (isset($_FILES['file']) && $_FILES['file']['error'] !== UPLOAD_ERR_OK) {
            $errorCode = $_FILES['file']['error'];
            $errorMessages = [
                UPLOAD_ERR_INI_SIZE => 'The file exceeds the maximum file size allowed by PHP (currently: ' . ini_get('upload_max_filesize') . ').',
                UPLOAD_ERR_FORM_SIZE => 'The file exceeds the maximum file size specified in the form.',
                UPLOAD_ERR_PARTIAL => 'The file was only partially uploaded.',
                UPLOAD_ERR_NO_FILE => 'No file was uploaded.',
                UPLOAD_ERR_NO_TMP_DIR => 'Missing a temporary folder on the server.',
                UPLOAD_ERR_CANT_WRITE => 'Failed to write the file to disk.',
                UPLOAD_ERR_EXTENSION => 'A PHP extension stopped the file upload.',
            ];
            $errorMessage = $errorMessages[$errorCode] ?? 'The file failed to upload. PHP error code: ' . $errorCode;
            return back()->withErrors(['file' => $errorMessage])->withInput();
        }

        // Only check thumbnail_image errors if a file was actually uploaded
        // UPLOAD_ERR_NO_FILE means no file was selected, which is fine for optional thumbnails
        if (isset($_FILES['thumbnail_image']) && $_FILES['thumbnail_image']['error'] !== UPLOAD_ERR_OK && $_FILES['thumbnail_image']['error'] !== UPLOAD_ERR_NO_FILE) {
            $errorCode = $_FILES['thumbnail_image']['error'];
            $errorMessages = [
                UPLOAD_ERR_INI_SIZE => 'The thumbnail image exceeds the maximum file size allowed by PHP (currently: ' . ini_get('upload_max_filesize') . ').',
                UPLOAD_ERR_FORM_SIZE => 'The thumbnail image exceeds the maximum file size specified in the form.',
                UPLOAD_ERR_PARTIAL => 'The thumbnail image was only partially uploaded.',
                UPLOAD_ERR_NO_TMP_DIR => 'Missing a temporary folder on the server.',
                UPLOAD_ERR_CANT_WRITE => 'Failed to write the thumbnail image to disk.',
                UPLOAD_ERR_EXTENSION => 'A PHP extension stopped the thumbnail image upload.',
            ];
            $errorMessage = $errorMessages[$errorCode] ?? 'The thumbnail image failed to upload. PHP error code: ' . $errorCode;
            return back()->withErrors(['thumbnail_image' => $errorMessage])->withInput();
        }

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'thumbnail_image' => 'nullable|string', // Path from cropper upload
            'is_active' => 'nullable|boolean',
            'show_description_on_details_page' => 'nullable|boolean',
        ]);

        // Handle thumbnail image (from cropper upload - already saved, just use the path)
        if ($request->filled('thumbnail_image')) {
            $validated['thumbnail_image'] = $request->input('thumbnail_image');
        }

        // Handle boolean from form data
        $validated['is_active'] = (bool) ($request->has('is_active') && ($request->input('is_active') === '1' || $request->input('is_active') === 1 || $request->input('is_active') === true));
        $validated['show_description_on_details_page'] = (bool) ($request->has('show_description_on_details_page') && ($request->input('show_description_on_details_page') === '1' || $request->input('show_description_on_details_page') === 1 || $request->input('show_description_on_details_page') === true));
        $validated['order'] = $request->input('order', 0);
        $freeResource = FreeResource::create($validated);

        // Handle resource items if provided
        if ($request->filled('resource_items')) {
            $itemsData = json_decode($request->input('resource_items'), true);

            if (is_array($itemsData)) {
                foreach ($itemsData as $itemData) {
                    $itemValidated = [
                        'free_resource_id' => $freeResource->id,
                        'item_type' => $itemData['item_type'],
                        'title' => $itemData['title'] ?? null,
                        'description' => $itemData['description'] ?? null,
                        'resource_link' => $itemData['resource_link'] ?? null,
                        'order' => $itemData['order'] ?? 0,
                        'is_active' => $itemData['is_active'] ?? true,
                        'is_downloadable' => $itemData['is_downloadable'] ?? true,
                    ];

                    // Handle file upload from base64 data
                    if (isset($itemData['file_data']) && !empty($itemData['file_data'])) {
                        try {
                            // Extract base64 data
                            if (preg_match('/^data:([^;]+);base64,(.+)$/', $itemData['file_data'], $matches)) {
                                $fileData = base64_decode($matches[2]);
                                $mimeType = $matches[1];

                                // Determine extension from mime type
                                $extensions = [
                                    'application/pdf' => 'pdf',
                                    'image/jpeg' => 'jpg',
                                    'image/png' => 'png',
                                    'image/gif' => 'gif',
                                    'image/webp' => 'webp',
                                    'audio/mpeg' => 'mp3',
                                    'audio/wav' => 'wav',
                                    'audio/ogg' => 'ogg',
                                ];
                                $extension = $extensions[$mimeType] ?? 'file';

                                // Generate filename
                                $filename = 'item_' . time() . '_' . uniqid() . '.' . $extension;
                                $directory = 'free-resources/items/' . $itemData['item_type'] . 's';

                                if (!Storage::disk('public')->exists($directory)) {
                                    Storage::disk('public')->makeDirectory($directory);
                                }

                                $filePath = $directory . '/' . $filename;
                                Storage::disk('public')->put($filePath, $fileData);

                                $itemValidated['file_path'] = $filePath;
                            }
                        } catch (\Exception $e) {
                            \Log::error('Error saving item file', ['error' => $e->getMessage()]);
                            // Continue without file if there's an error
                        }
                    }

                    FreeResourceItem::create($itemValidated);
                }
            }
        }

        return redirect()->route('admin.free-resources.index')->with('success', 'Free resource created successfully');
    }

    /**
     * Display the specified resource.
     */
    public function show(FreeResource $freeResource)
    {
        return response()->json([
            'id' => $freeResource->id,
            'title' => $freeResource->title,
            'description' => $freeResource->description,
            'youtube_url' => $freeResource->youtube_url,
            'category' => $freeResource->category,
            'duration' => $freeResource->duration,
            'views' => $freeResource->views,
            'instructor' => $freeResource->instructor,
            'is_active' => $freeResource->is_active,
            'show_description_on_details_page' => $freeResource->show_description_on_details_page,
            'order' => $freeResource->order,
            'created_at' => $freeResource->created_at,
            'updated_at' => $freeResource->updated_at,
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(FreeResource $freeResource)
    {
        $freeResource->load('items');
        return view('admin.free-resources.edit', compact('freeResource'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, FreeResource $freeResource)
    {
        // Increase PHP upload limits for file uploads
        ini_set('upload_max_filesize', '100M');
        ini_set('post_max_size', '110M');
        ini_set('max_execution_time', '300');
        ini_set('memory_limit', '256M');

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'thumbnail_image' => 'nullable|string', // Path from cropper upload
            'is_active' => 'nullable|boolean',
            'show_description_on_details_page' => 'nullable|boolean',
        ]);

        // Handle thumbnail image (from cropper upload - already saved, just use the path)
        if ($request->filled('thumbnail_image')) {
            // Delete old thumbnail if exists and new one is different
            if ($freeResource->thumbnail_image && $freeResource->thumbnail_image !== $request->input('thumbnail_image') && Storage::disk('public')->exists($freeResource->thumbnail_image)) {
                Storage::disk('public')->delete($freeResource->thumbnail_image);
            }
            $validated['thumbnail_image'] = $request->input('thumbnail_image');
        } elseif ($request->has('thumbnail_image') && $request->input('thumbnail_image') === '') {
            // If thumbnail_image is empty string, delete old thumbnail
            if ($freeResource->thumbnail_image && Storage::disk('public')->exists($freeResource->thumbnail_image)) {
                Storage::disk('public')->delete($freeResource->thumbnail_image);
            }
            $validated['thumbnail_image'] = null;
        }

        // Handle boolean from form data
        $validated['is_active'] = (bool) ($request->has('is_active') && ($request->input('is_active') === '1' || $request->input('is_active') === 1 || $request->input('is_active') === true));
        $validated['show_description_on_details_page'] = (bool) ($request->has('show_description_on_details_page') && ($request->input('show_description_on_details_page') === '1' || $request->input('show_description_on_details_page') === 1 || $request->input('show_description_on_details_page') === true));
        $validated['order'] = $request->input('order', $freeResource->order);

        $freeResource->update($validated);

        return redirect()->route('admin.free-resources.index')->with('success', 'Free resource updated successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(FreeResource $freeResource)
    {
        // File deletion is handled in model's boot method
        $freeResource->delete();

        return redirect()->route('admin.free-resources.index')->with('success', 'Free resource deleted successfully');
    }

    /**
     * Convert PHP ini size format (e.g., "8M", "100M") to bytes
     */
    private function convertToBytes($size)
    {
        $size = trim($size);
        $last = strtolower($size[strlen($size) - 1]);
        $size = (int) $size;

        switch ($last) {
            case 'g':
            case 'G':
                $size *= 1024;
            case 'm':
            case 'M':
                $size *= 1024;
            case 'k':
            case 'K':
                $size *= 1024;
        }

        return $size;
    }

    /**
     * Get allowed file extensions for each resource type
     */
    private function getAllowedExtensions($resourceType)
    {
        return match ($resourceType) {
            'pdf' => ['pdf'],
            'image' => ['jpg', 'jpeg', 'png', 'gif', 'webp', 'svg'],
            'audio' => ['mp3', 'wav', 'ogg', 'm4a'],
            'video' => ['mp4', 'avi', 'mov', 'wmv', 'flv', 'webm'],
            default => [],
        };
    }

    /**
     * Fetch video details from YouTube API
     */
    public function fetchVideoDetails(Request $request)
    {
        $request->validate([
            'video_id' => 'required|string',
        ]);

        $videoDetails = YouTubeService::getVideoDetails($request->video_id);

        if ($videoDetails) {
            return response()->json([
                'success' => true,
                'video' => $videoDetails,
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => 'Unable to fetch video details. Please check the video URL or ID.',
        ], 400);
    }

    /**
     * Upload cropped thumbnail image
     */
    public function uploadCroppedThumbnail(Request $request)
    {
        $request->validate([
            'image' => 'required|string', // Base64 encoded image
        ]);

        try {
            // Decode base64 image
            $imageData = $request->input('image');
            if (preg_match('/^data:image\/(\w+);base64,/', $imageData, $type)) {
                $imageData = substr($imageData, strpos($imageData, ',') + 1);
                $type = strtolower($type[1]); // jpg, png, gif

                if (!in_array($type, ['jpg', 'jpeg', 'png', 'gif', 'webp'])) {
                    return response()->json(['success' => false, 'message' => 'Invalid image type'], 400);
                }

                $imageData = base64_decode($imageData);

                if ($imageData === false) {
                    return response()->json(['success' => false, 'message' => 'Failed to decode image'], 400);
                }

                // Generate unique filename
                $filename = 'thumbnail_' . time() . '_' . uniqid() . '.' . $type;
                $directory = 'free-resources/thumbnails';

                if (!Storage::disk('public')->exists($directory)) {
                    Storage::disk('public')->makeDirectory($directory);
                }

                $path = $directory . '/' . $filename;
                Storage::disk('public')->put($path, $imageData);

                return response()->json([
                    'success' => true,
                    'path' => $path,
                    'url' => asset('storage/' . $path),
                ]);
            }

            return response()->json(['success' => false, 'message' => 'Invalid image format'], 400);
        } catch (\Exception $e) {
            \Log::error('Thumbnail upload error', ['error' => $e->getMessage()]);
            return response()->json(['success' => false, 'message' => 'Error uploading thumbnail: ' . $e->getMessage()], 500);
        }
    }

    /**
     * Store a new resource item
     */
    public function storeItem(Request $request, FreeResource $freeResource)
    {
        $validated = $request->validate([
            'item_type' => 'required|in:pdf,image,audio,link',
            'title' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'file' => 'required_if:item_type,pdf,image,audio|nullable|file|max:10240', // 10MB max
            'resource_link' => 'required_if:item_type,link|nullable|url|max:500',
            'thumbnail_image' => 'nullable|image|mimes:jpeg,jpg,png,gif,webp|max:2048',
            'order' => 'nullable|integer|min:0',
            'is_active' => 'nullable|boolean',
            'is_downloadable' => 'nullable|boolean',
        ]);

        // Handle file upload
        if ($request->hasFile('file')) {
            $file = $request->file('file');
            $itemType = $request->input('item_type');

            $allowedExtensions = $this->getAllowedExtensions($itemType);
            $request->validate([
                'file' => 'mimes:' . implode(',', $allowedExtensions),
            ]);

            $directory = 'free-resources/items/' . $itemType . 's';
            if (!Storage::disk('public')->exists($directory)) {
                Storage::disk('public')->makeDirectory($directory);
            }

            $filePath = $file->store($directory, 'public');
            $validated['file_path'] = $filePath;
        }

        // Handle thumbnail image upload
        if ($request->hasFile('thumbnail_image')) {
            $thumbnail = $request->file('thumbnail_image');
            $directory = 'free-resources/items/thumbnails';
            if (!Storage::disk('public')->exists($directory)) {
                Storage::disk('public')->makeDirectory($directory);
            }
            $thumbnailPath = $thumbnail->store($directory, 'public');
            $validated['thumbnail_image'] = $thumbnailPath;
        }

        $validated['free_resource_id'] = $freeResource->id;
        $validated['is_active'] = (bool) ($request->has('is_active') && $request->input('is_active') === '1');
        $validated['is_downloadable'] = (bool) ($request->has('is_downloadable') && ($request->input('is_downloadable') === '1' || $request->input('is_downloadable') === 1 || $request->input('is_downloadable') === true));
        $validated['order'] = $request->input('order', 0);

        unset($validated['file']);

        $item = FreeResourceItem::create($validated);

        return response()->json([
            'success' => true,
            'item' => $item,
            'message' => 'Resource item created successfully',
        ]);
    }

    /**
     * Update a resource item
     */
    public function updateItem(Request $request, FreeResource $freeResource, FreeResourceItem $item)
    {
        // Ensure item belongs to resource
        if ($item->free_resource_id !== $freeResource->id) {
            abort(404);
        }

        $validated = $request->validate([
            'item_type' => 'required|in:pdf,image,audio,link',
            'title' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'file' => 'nullable|file|max:10240',
            'resource_link' => 'required_if:item_type,link|nullable|url|max:500',
            'thumbnail_image' => 'nullable|image|mimes:jpeg,jpg,png,gif,webp|max:2048',
            'order' => 'nullable|integer|min:0',
            'is_active' => 'nullable|boolean',
            'is_downloadable' => 'nullable|boolean',
        ]);

        // Handle file upload
        if ($request->hasFile('file')) {
            // Delete old file
            if ($item->file_path && Storage::disk('public')->exists($item->file_path)) {
                Storage::disk('public')->delete($item->file_path);
            }

            $file = $request->file('file');
            $itemType = $request->input('item_type');

            $allowedExtensions = $this->getAllowedExtensions($itemType);
            $request->validate([
                'file' => 'mimes:' . implode(',', $allowedExtensions),
            ]);

            $directory = 'free-resources/items/' . $itemType . 's';
            $filePath = $file->store($directory, 'public');
            $validated['file_path'] = $filePath;
        } elseif ($request->input('item_type') !== $item->item_type) {
            // If item type changed, clear file_path
            if ($item->file_path && Storage::disk('public')->exists($item->file_path)) {
                Storage::disk('public')->delete($item->file_path);
            }
            $validated['file_path'] = null;
        }

        // Handle thumbnail image upload
        if ($request->hasFile('thumbnail_image')) {
            // Delete old thumbnail
            if ($item->thumbnail_image && Storage::disk('public')->exists($item->thumbnail_image)) {
                Storage::disk('public')->delete($item->thumbnail_image);
            }

            $thumbnail = $request->file('thumbnail_image');
            $directory = 'free-resources/items/thumbnails';
            $thumbnailPath = $thumbnail->store($directory, 'public');
            $validated['thumbnail_image'] = $thumbnailPath;
        }

        $validated['is_active'] = (bool) ($request->has('is_active') && $request->input('is_active') === '1');
        $validated['is_downloadable'] = (bool) ($request->has('is_downloadable') && ($request->input('is_downloadable') === '1' || $request->input('is_downloadable') === 1 || $request->input('is_downloadable') === true));
        $validated['order'] = $request->input('order', $item->order);

        unset($validated['file']);

        $item->update($validated);

        return response()->json([
            'success' => true,
            'item' => $item,
            'message' => 'Resource item updated successfully',
        ]);
    }

    /**
     * Show a resource item (for editing)
     */
    public function showItem(FreeResource $freeResource, FreeResourceItem $item)
    {
        // Ensure item belongs to resource
        if ($item->free_resource_id !== $freeResource->id) {
            abort(404);
        }

        return response()->json([
            'success' => true,
            'item' => [
                'id' => $item->id,
                'item_type' => $item->item_type,
                'title' => $item->title,
                'description' => $item->description,
                'resource_link' => $item->resource_link,
                'file_path' => $item->file_path,
                'order' => $item->order,
                'is_active' => $item->is_active,
                'is_downloadable' => $item->is_downloadable,
            ],
        ]);
    }

    /**
     * Delete a resource item
     */
    public function destroyItem(FreeResource $freeResource, FreeResourceItem $item)
    {
        // Ensure item belongs to resource
        if ($item->free_resource_id !== $freeResource->id) {
            abort(404);
        }

        $item->delete();

        return response()->json([
            'success' => true,
            'message' => 'Resource item deleted successfully',
        ]);
    }
}
