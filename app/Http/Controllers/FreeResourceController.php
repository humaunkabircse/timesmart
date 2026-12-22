<?php

namespace App\Http\Controllers;

use App\Models\FreeResource;
use App\Models\FreeResourceItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\Response;
use Inertia\Inertia;

class FreeResourceController extends Controller
{
    /**
     * Get all active free resources for frontend
     */
    public function index()
    {
        $freeResources = FreeResource::with('activeItems')
            ->where('is_active', true)
            ->orderBy('order', 'asc')
            ->get()
            ->map(function ($resource) {
                $data = [
                    'id' => $resource->id,
                    'title' => $resource->title,
                    'description' => $resource->description,
                    'resource_type' => $resource->resource_type ?? 'youtube',
                    'duration' => $resource->duration,
                    'views' => $resource->views,
                    'instructor' => $resource->instructor,
                    'is_downloadable' => $resource->is_downloadable ?? true,
                    'items' => $resource->activeItems->map(function ($item) {
                        return [
                            'id' => $item->id,
                            'item_type' => $item->item_type,
                            'title' => $item->title,
                            'description' => $item->description,
                            'file_url' => $item->file_url,
                            'youtube_url' => $item->youtube_url,
                            'resource_link' => $item->resource_link,
                            'thumbnail_url' => $item->thumbnail_url,
                        ];
                    }),
                ];

                // Add resource-specific data
                if ($resource->resource_type === 'youtube' && $resource->youtube_url) {
                    $data['embedId'] = $resource->youtube_url; // Frontend expects embedId
                } elseif ($resource->file_path) {
                    // For PDFs, use view-only URL instead of direct file URL
                    if ($resource->resource_type === 'pdf') {
                        $data['file_url'] = route('free-resources.view-pdf', $resource->id);
                    } else {
                        $data['file_url'] = $resource->file_url;
                    }
                    $data['file_size'] = $resource->file_size;
                    $data['file_extension'] = $resource->file_extension;
                }

                // Add thumbnail URL if available
                if ($resource->thumbnail_url) {
                    $data['thumbnail_url'] = $resource->thumbnail_url;
                }

                return $data;
            });

        return response()->json($freeResources);
    }

    /**
     * Show a single free resource details page
     */
    public function show(FreeResource $freeResource)
    {
        // Only show active resources
        if (!$freeResource->is_active) {
            abort(404);
        }

        // Load active items
        $freeResource->load('activeItems');

        $data = [
            'id' => $freeResource->id,
            'title' => $freeResource->title,
            'description' => $freeResource->description,
            'duration' => $freeResource->duration,
            'views' => $freeResource->views,
            'instructor' => $freeResource->instructor,
            'is_downloadable' => $freeResource->is_downloadable ?? true,
            'show_description_on_details_page' => $freeResource->show_description_on_details_page,
            'items' => $freeResource->activeItems->map(function ($item) use ($freeResource) {
                return [
                    'id' => $item->id,
                    'item_type' => $item->item_type,
                    'title' => $item->title,
                    'description' => $item->description,
                    'file_url' => $item->file_url,
                    'resource_link' => $item->resource_link,
                    'thumbnail_url' => $item->thumbnail_url,
                    'is_downloadable' => $item->is_downloadable ?? true, // Use item's is_downloadable
                    'view_url' => route('free-resources.items.view', ['freeResource' => $freeResource->id, 'item' => $item->id]),
                    'download_url' => route('free-resources.items.download', ['freeResource' => $freeResource->id, 'item' => $item->id]),
                    'pdf_viewer_url' => $item->item_type === 'pdf' ? route('free-resources.items.view-pdf', ['freeResource' => $freeResource->id, 'item' => $item->id]) : null,
                ];
            }),
        ];

        // Add thumbnail URL if available
        if ($freeResource->thumbnail_url) {
            $data['thumbnail_url'] = $freeResource->thumbnail_url;
        }

        // Add youtube_url if available (for backward compatibility)
        if ($freeResource->youtube_url) {
            $data['youtube_url'] = $freeResource->youtube_url;
        }

        return Inertia::render('FreeResourceDetails', [
            'resource' => $data,
        ]);
    }

    /**
     * Increment view count for a resource (for non-YouTube resources)
     */
    public function incrementViews(FreeResource $freeResource)
    {
        // Only increment views for non-YouTube resources (YouTube views come from YouTube API)
        if ($freeResource->resource_type !== 'youtube') {
            $currentViews = (int) ($freeResource->views ?? 0);
            $freeResource->update(['views' => (string) ($currentViews + 1)]);
            
            return response()->json([
                'success' => true,
                'views' => $freeResource->views,
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => 'Views for YouTube videos are tracked by YouTube.',
        ], 400);
    }

    /**
     * Convert Bootstrap color classes to Tailwind color classes for Vue components
     */
    private static function convertBootstrapToTailwind($bootstrapClass)
    {
        $colorMap = [
            'bg-primary' => 'bg-blue-500/90',
            'bg-secondary' => 'bg-gray-500/90',
            'bg-success' => 'bg-green-500/90',
            'bg-danger' => 'bg-red-500/90',
            'bg-warning' => 'bg-yellow-500/90',
            'bg-info' => 'bg-cyan-500/90',
            'bg-dark' => 'bg-gray-900/90',
            'bg-light' => 'bg-gray-100/90',
            'bg-primary-subtle' => 'bg-blue-200/90',
            'bg-success-subtle' => 'bg-green-200/90',
            'bg-danger-subtle' => 'bg-red-200/90',
            'bg-warning-subtle' => 'bg-yellow-200/90',
            'bg-info-subtle' => 'bg-cyan-200/90',
        ];

        return $colorMap[$bootstrapClass] ?? $bootstrapClass; // Return original if not found (for backward compatibility)
    }

    /**
     * Serve PDF file with enhanced security headers (streaming to prevent direct download)
     */
    public function viewPdf(FreeResource $freeResource)
    {
        // Only allow PDF resources
        if ($freeResource->resource_type !== 'pdf' || !$freeResource->file_path) {
            abort(404);
        }

        // Check if file exists
        if (!Storage::disk('public')->exists($freeResource->file_path)) {
            abort(404);
        }

        $filePath = Storage::disk('public')->path($freeResource->file_path);
        $fileName = basename($freeResource->file_path);
        $fileSize = filesize($filePath);

        // If not downloadable, use stricter headers
        $contentDisposition = ($freeResource->is_downloadable ?? true) 
            ? 'inline; filename="' . $fileName . '"'
            : 'inline'; // No filename to prevent download

        // Stream the file in chunks to prevent direct download
        $response = response()->stream(function() use ($filePath) {
            $handle = fopen($filePath, 'rb');
            while (!feof($handle)) {
                echo fread($handle, 8192); // 8KB chunks
                flush();
            }
            fclose($handle);
        }, 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => $contentDisposition,
            'Content-Length' => $fileSize,
            'Accept-Ranges' => 'bytes',
            'X-Content-Type-Options' => 'nosniff',
            'X-Frame-Options' => 'SAMEORIGIN',
            'X-Download-Options' => 'noopen', // Prevent download in IE/Edge
            'Content-Security-Policy' => "default-src 'self'; script-src 'self' 'unsafe-inline' 'unsafe-eval' https://cdnjs.cloudflare.com; style-src 'self' 'unsafe-inline';",
            'Cache-Control' => 'no-cache, no-store, must-revalidate, private',
            'Pragma' => 'no-cache',
            'Expires' => '0',
            // Prevent browser from caching PDF
            'Last-Modified' => gmdate('D, d M Y H:i:s', time()) . ' GMT',
        ]);

        return $response;
    }

    /**
     * Serve PDF as blob for PDF.js viewer (prevents direct URL access)
     */
    public function viewPdfBlob(FreeResource $freeResource)
    {
        // Only allow PDF resources
        if ($freeResource->resource_type !== 'pdf' || !$freeResource->file_path) {
            abort(404);
        }

        // Check if file exists
        if (!Storage::disk('public')->exists($freeResource->file_path)) {
            abort(404);
        }

        $filePath = Storage::disk('public')->path($freeResource->file_path);
        $fileContent = file_get_contents($filePath);

        // If not downloadable, use stricter headers
        $contentDisposition = ($freeResource->is_downloadable ?? true) 
            ? 'inline'
            : 'inline'; // No filename to prevent download

        return response($fileContent, 200)
            ->header('Content-Type', 'application/pdf')
            ->header('Content-Disposition', $contentDisposition)
            ->header('X-Content-Type-Options', 'nosniff')
            ->header('Cache-Control', 'no-cache, no-store, must-revalidate, private')
            ->header('Pragma', 'no-cache')
            ->header('Expires', '0');
    }

    /**
     * Show full-page PDF viewer
     */
    public function viewPdfFullPage(FreeResource $freeResource)
    {
        // Only allow PDF resources
        if ($freeResource->resource_type !== 'pdf' || !$freeResource->file_path) {
            abort(404);
        }

        // Check if file exists
        if (!Storage::disk('public')->exists($freeResource->file_path)) {
            abort(404);
        }

        $pdfUrl = route('free-resources.view-pdf', $freeResource);

        return view('free-resources.pdf-viewer', [
            'freeResource' => $freeResource,
            'pdfUrl' => $pdfUrl,
        ]);
    }

    /**
     * View a specific item file (with download restrictions)
     */
    public function viewItem(FreeResource $freeResource, FreeResourceItem $item)
    {
        // Only show active resources
        if (!$freeResource->is_active) {
            abort(404);
        }

        // Ensure item belongs to resource and is active
        if ($item->free_resource_id !== $freeResource->id || !$item->is_active) {
            abort(404);
        }

        // Check if item has a file
        if (!$item->file_path || !Storage::disk('public')->exists($item->file_path)) {
            abort(404);
        }

        $filePath = Storage::disk('public')->path($item->file_path);
        $fileName = basename($item->file_path);
        $fileSize = filesize($filePath);

        // Determine content type based on item type
        $contentTypes = [
            'pdf' => 'application/pdf',
            'image' => mime_content_type($filePath) ?: 'image/jpeg',
            'audio' => mime_content_type($filePath) ?: 'audio/mpeg',
        ];
        $contentType = $contentTypes[$item->item_type] ?? 'application/octet-stream';

        // If not downloadable, use stricter headers
        $isDownloadable = $item->is_downloadable ?? true;
        $contentDisposition = $isDownloadable 
            ? 'inline; filename="' . $fileName . '"'
            : 'inline'; // No filename to prevent download

        // Stream the file in chunks
        $response = response()->stream(function() use ($filePath) {
            $handle = fopen($filePath, 'rb');
            while (!feof($handle)) {
                echo fread($handle, 8192); // 8KB chunks
                flush();
            }
            fclose($handle);
        }, 200, [
            'Content-Type' => $contentType,
            'Content-Disposition' => $contentDisposition,
            'Content-Length' => $fileSize,
            'Accept-Ranges' => 'bytes',
            'X-Content-Type-Options' => 'nosniff',
            'X-Frame-Options' => 'SAMEORIGIN',
            'X-Download-Options' => $isDownloadable ? 'open' : 'noopen',
            'Access-Control-Allow-Origin' => '*',
            'Access-Control-Allow-Methods' => 'GET, HEAD, OPTIONS',
            'Access-Control-Allow-Headers' => 'Range, Content-Range, Content-Type',
            'Cache-Control' => 'no-cache, no-store, must-revalidate, private',
            'Pragma' => 'no-cache',
            'Expires' => '0',
        ]);

        return $response;
    }

    /**
     * Download a specific item file (only if downloadable)
     */
    public function downloadItem(FreeResource $freeResource, FreeResourceItem $item)
    {
        // Only show active resources
        if (!$freeResource->is_active) {
            abort(404);
        }

        // Ensure item belongs to resource and is active
        if ($item->free_resource_id !== $freeResource->id || !$item->is_active) {
            abort(404);
        }

        // Check if item is downloadable
        if (!($item->is_downloadable ?? true)) {
            abort(403, 'Download is not allowed for this item');
        }

        // Check if item has a file
        if (!$item->file_path || !Storage::disk('public')->exists($item->file_path)) {
            abort(404);
        }

        $filePath = Storage::disk('public')->path($item->file_path);
        $fileName = $item->title ?: basename($item->file_path);
        
        // Add extension if not present
        $extension = pathinfo($item->file_path, PATHINFO_EXTENSION);
        if ($extension && !str_ends_with($fileName, '.' . $extension)) {
            $fileName .= '.' . $extension;
        }

        return Storage::disk('public')->download($item->file_path, $fileName);
    }

    /**
     * View PDF item in full page viewer
     */
    public function viewItemPdf(FreeResource $freeResource, FreeResourceItem $item)
    {
        // Only show active resources
        if (!$freeResource->is_active) {
            abort(404);
        }

        // Ensure item belongs to resource and is active
        if ($item->free_resource_id !== $freeResource->id || !$item->is_active) {
            abort(404);
        }

        // Only allow PDF items
        if ($item->item_type !== 'pdf' || !$item->file_path) {
            abort(404);
        }

        // Check if file exists
        if (!Storage::disk('public')->exists($item->file_path)) {
            abort(404);
        }

        $pdfUrl = route('free-resources.items.view', ['freeResource' => $freeResource->id, 'item' => $item->id]);

        return view('free-resources.pdf-viewer', [
            'freeResource' => $freeResource,
            'item' => $item,
            'pdfUrl' => $pdfUrl,
            'isDownloadable' => $item->is_downloadable ?? true,
        ]);
    }
}
