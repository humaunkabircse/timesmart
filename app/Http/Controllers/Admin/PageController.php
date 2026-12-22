<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Page;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;

class PageController extends Controller implements HasMiddleware
{
    public static function middleware(): array
    {
        return [
            new Middleware('permission:view page', only: ['index', 'show']),
            new Middleware('permission:create page', only: ['create', 'store']),
            new Middleware('permission:edit page', only: ['edit', 'update']),
            new Middleware('permission:delete page', only: ['destroy']),
        ];
    }
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $fixedPages = Page::where('page_type', 'fixed')
            ->orderBy('order')
            ->orderBy('created_at', 'desc')
            ->get();

        $dynamicPages = Page::where('page_type', 'dynamic')
            ->orderBy('order')
            ->orderBy('created_at', 'desc')
            ->get();

        return view('admin.pages.index', compact('fixedPages', 'dynamicPages'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.pages.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255|unique:pages,slug',
            'content' => 'nullable|string',
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string|max:500',
            'order' => 'nullable|integer|min:0',
            'is_active' => 'nullable|boolean',
            'show_in_footer' => 'nullable|boolean',
        ]);

        // Generate slug if not provided
        if (empty($validated['slug'])) {
            $validated['slug'] = Str::slug($validated['title']);

            // Ensure uniqueness
            $baseSlug = $validated['slug'];
            $counter = 1;
            while (Page::where('slug', $validated['slug'])->exists()) {
                $validated['slug'] = $baseSlug . '-' . $counter;
                $counter++;
            }
        }

        $validated['is_active'] = $request->input('is_active', '0') === '1' || $request->input('is_active') === 1;
        $validated['show_in_footer'] = $request->input('show_in_footer', '0') === '1' || $request->input('show_in_footer') === 1;
        $validated['order'] = $request->input('order', 0);
        $validated['page_type'] = 'dynamic'; // New pages are always dynamic

        Page::create($validated);

        return redirect()->route('admin.pages.index')->with('success', 'Page created successfully');
    }

    /**
     * Display the specified resource.
     */
    public function show(Page $page)
    {
        return view('admin.pages.show', compact('page'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Page $page)
    {
        return view('admin.pages.edit', compact('page'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Page $page)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255|unique:pages,slug,' . $page->id,
            'content' => 'nullable|string',
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string|max:500',
            'order' => 'nullable|integer|min:0',
            'is_active' => 'nullable|boolean',
            'show_in_footer' => 'nullable|boolean',
        ]);

        // For fixed pages, don't allow slug changes
        if ($page->isFixed()) {
            $validated['slug'] = $page->slug;
            $validated['page_type'] = 'fixed';
        } else {
            // Generate slug if not provided and title changed
            if (empty($validated['slug']) && $page->title !== $validated['title']) {
                $validated['slug'] = Str::slug($validated['title']);

                // Ensure uniqueness
                $baseSlug = $validated['slug'];
                $counter = 1;
                while (Page::where('slug', $validated['slug'])->where('id', '!=', $page->id)->exists()) {
                    $validated['slug'] = $baseSlug . '-' . $counter;
                    $counter++;
                }
            } elseif (empty($validated['slug'])) {
                $validated['slug'] = $page->slug;
            }
        }

        $validated['is_active'] = $request->input('is_active', '0') === '1' || $request->input('is_active') === 1;
        $validated['show_in_footer'] = $request->input('show_in_footer', '0') === '1' || $request->input('show_in_footer') === 1;
        $validated['order'] = $request->input('order', 0);

        $page->update($validated);

        return redirect()->route('admin.pages.index')->with('success', 'Page updated successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Page $page)
    {
        // Prevent deletion of fixed pages
        if ($page->isFixed()) {
            return redirect()->route('admin.pages.index')->with('error', 'Fixed pages cannot be deleted.');
        }

        $page->delete();

        return redirect()->route('admin.pages.index')->with('success', 'Page deleted successfully');
    }
}
