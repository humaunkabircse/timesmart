<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Page;
use App\Models\Course;
use App\Models\FreeResource;
use App\Models\Handnote;
use App\Models\Service;
use App\Models\SiteSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Storage;

use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;

class NavigationController extends Controller implements HasMiddleware
{
    public static function middleware(): array
    {
        return [
            new Middleware('permission:view navigation', only: ['index']),
            new Middleware('permission:edit navigation', only: ['update']),
        ];
    }
    /**
     * Display the navigation management page
     */
    public function index()
    {
        $menuJson = SiteSetting::getValue('frontend_navigation', '[]');
        $menuItems = json_decode($menuJson, true) ?? [];

        // Get available pages
        $pages = Page::where('is_active', true)
            ->orderBy('title')
            ->get()
            ->map(function ($page) {
                return [
                    'id' => $page->id,
                    'title' => $page->title,
                    'slug' => $page->slug,
                    'url' => '/' . $page->slug,
                ];
            });

        // Common frontend routes
        // Dynamically discover common frontend routes
        $routes = \Illuminate\Support\Facades\Route::getRoutes();
        $commonRoutes = [];
        $excludedPrefixes = ['admin', 'student', 'api', '_', 'sanctum', 'storage', 'livewire', 'dev'];
        $excludedUris = [
            // 'login',
            // 'register',
            // 'logout',
            'password/reset',
            'password/confirm',
            'email/verify',
            'email/resend',
            'migrate',
            'clear-cache',
            'up',
            'add-link',
            'payment/success',
            'payment/fail',
            'payment/cancel',
            'payment/ipn',
            'cart',
            'checkout',
            'purchase-summary'
        ];

        foreach ($routes as $route) {
            if (!in_array('GET', $route->methods()))
                continue;

            $uri = $route->uri();

            // Skip if has parameters
            if (str_contains($uri, '{'))
                continue;

            // Check prefixes
            foreach ($excludedPrefixes as $prefix) {
                if (str_starts_with($uri, $prefix))
                    continue 2;
            }

            // Check specific exclusions
            if (in_array($uri, $excludedUris) || str_starts_with($uri, 'password/') || str_starts_with($uri, 'payment/'))
                continue;

            // Determine title
            $title = $uri === '/' ? 'Home' : ucwords(str_replace(['-', '_'], ' ', $uri));

            // Ensure unique items (though routes should be unique by definition)
            $commonRoutes[] = [
                'title' => $title,
                'url' => '/' . ($uri === '/' ? '' : $uri),
                'type' => 'route',
            ];
        }

        // Sort by title
        usort($commonRoutes, fn($a, $b) => strcmp($a['title'], $b['title']));

        // Get detail routes for courses
        $courseDetailRoutes = Course::where('is_active', true)
            ->orderBy('title')
            ->get()
            ->map(function ($course) {
                return [
                    'title' => $course->title . ' (Detail)',
                    'url' => '/courses/' . $course->id,
                    'type' => 'route',
                ];
            })
            ->toArray();

        // Get detail routes for free resources
        $freeResourceDetailRoutes = FreeResource::where('is_active', true)
            ->orderBy('title')
            ->get()
            ->map(function ($resource) {
                return [
                    'title' => $resource->title . ' (Detail)',
                    'url' => '/free-resources/' . $resource->id,
                    'type' => 'route',
                ];
            })
            ->toArray();

        // Get detail routes for handnotes
        $handnoteDetailRoutes = Handnote::where('is_active', true)
            ->orderBy('title')
            ->get()
            ->map(function ($handnote) {
                return [
                    'title' => $handnote->title . ' (Detail)',
                    'url' => '/handnotes/' . $handnote->id,
                    'type' => 'route',
                ];
            })
            ->toArray();

        // Get detail routes for services
        $serviceDetailRoutes = Service::where('is_active', true)
            ->orderBy('name')
            ->get()
            ->map(function ($service) {
                return [
                    'title' => $service->name . ' (Detail)',
                    'url' => '/services/' . $service->id,
                    'type' => 'route',
                ];
            })
            ->toArray();

        $routineDetailRoutes = [];

        // Get routes for question bank categories
        $questionBankCategoryRoutes = \App\Models\QuestionBankCategory::where('is_active', true)
            ->orderBy('order')
            ->orderBy('name')
            ->get()
            ->map(function ($category) {
                return [
                    'title' => 'Question Bank: ' . $category->name,
                    'url' => '/question-bank', // Currently only main page supports filtering by JS, but linking to main page is better than nothing
                    'type' => 'route',
                ];
            })
            ->toArray();

        return view('admin.navigation.index', compact(
            'menuItems',
            'pages',
            'commonRoutes',
            'courseDetailRoutes',
            'freeResourceDetailRoutes',
            'handnoteDetailRoutes',
            'serviceDetailRoutes',
            'routineDetailRoutes',
            'questionBankCategoryRoutes'
        ));
    }

    /**
     * Update navigation menu
     */
    public function update(Request $request)
    {
        $validated = $request->validate([
            'menu_items' => 'required|array|min:1',
            'menu_items.*.id' => 'required|string',
            'menu_items.*.title' => 'required|string|max:255',
            'menu_items.*.url' => 'required|string|max:500',
            'menu_items.*.type' => 'required|string|in:page,custom',
            'menu_items.*.parent_id' => 'nullable|string',
            'menu_items.*.order' => 'required|integer',
        ]);

        // Normalize parent_id: convert empty strings to null
        foreach ($validated['menu_items'] as &$item) {
            if (isset($item['parent_id']) && $item['parent_id'] === '') {
                $item['parent_id'] = null;
            }
        }
        unset($item);

        // Debug: Log received data
        Log::info('Navigation menu items received:', $validated['menu_items']);

        // Build hierarchical menu structure
        $menuItems = $this->buildMenuStructure($validated['menu_items']);

        // Debug: Log built structure
        Log::info('Navigation menu structure built:', $menuItems);

        // Save to site settings
        SiteSetting::setValue('frontend_navigation', json_encode($menuItems));

        return redirect()->route('admin.navigation.index')
            ->with('success', 'Navigation menu updated successfully');
    }

    /**
     * Build hierarchical menu structure from flat array
     */
    private function buildMenuStructure(array $items)
    {
        // Sort by order
        usort($items, function ($a, $b) {
            return $a['order'] <=> $b['order'];
        });

        // Build tree structure
        $tree = [];
        $indexed = [];

        // First pass: create indexed array (handle duplicates by keeping the last one)
        $seenIds = [];
        foreach ($items as $item) {
            $itemId = $item['id'];

            // If duplicate ID found, log warning but continue
            if (isset($seenIds[$itemId])) {
                Log::warning('Duplicate menu item ID found', ['id' => $itemId, 'title' => $item['title']]);
            }
            $seenIds[$itemId] = true;

            $indexed[$itemId] = [
                'id' => $itemId,
                'title' => $item['title'],
                'url' => $item['url'],
                'type' => $item['type'],
                'children' => []
            ];
        }

        // Second pass: add all children to their parents using references
        // This ensures that nested children are properly preserved
        foreach ($items as $item) {
            $parentId = $item['parent_id'] ?? null;
            if ($parentId === '') {
                $parentId = null;
            }

            $itemId = $item['id'];

            // Skip if this item's ID was overwritten by a duplicate
            if (!isset($indexed[$itemId])) {
                continue;
            }

            // If this item has a parent, add it to parent's children array using reference
            if (!empty($parentId) && isset($indexed[$parentId])) {
                // Use reference so changes to nested children propagate
                $indexed[$parentId]['children'][] = &$indexed[$itemId];
            }
        }

        // Third pass: add only top-level items to tree
        // Since children are already added to parents in indexed array,
        // adding a parent will include all its nested children
        foreach ($items as $item) {
            $parentId = $item['parent_id'] ?? null;
            if ($parentId === '') {
                $parentId = null;
            }

            $itemId = $item['id'];

            // Skip if this item's ID was overwritten by a duplicate
            if (!isset($indexed[$itemId])) {
                continue;
            }

            // Debug: Log each item being processed
            Log::debug('Processing menu item', [
                'id' => $itemId,
                'title' => $item['title'],
                'parent_id' => $parentId,
                'has_parent_in_indexed' => isset($indexed[$parentId]),
                'children_count' => count($indexed[$itemId]['children'] ?? [])
            ]);

            // Only add top-level items (items without parents) to the tree
            if (empty($parentId) || !isset($indexed[$parentId])) {
                // Check if this item is already in the tree as a child
                $alreadyInTree = false;
                foreach ($tree as $treeItem) {
                    if ($this->itemExistsInTree($treeItem, $itemId)) {
                        $alreadyInTree = true;
                        break;
                    }
                }

                if (!$alreadyInTree) {
                    // Use reference to maintain nested structure
                    $tree[] = &$indexed[$itemId];
                }
            }
        }

        // Unset references to avoid issues
        unset($indexed);

        return $tree;
    }

    /**
     * Check if an item exists in the tree structure
     */
    private function itemExistsInTree($treeItem, $itemId)
    {
        if ($treeItem['id'] === $itemId) {
            return true;
        }

        foreach ($treeItem['children'] as $child) {
            if ($this->itemExistsInTree($child, $itemId)) {
                return true;
            }
        }

        return false;
    }

}
