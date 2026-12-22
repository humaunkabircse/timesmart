<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Library;
use App\Models\District;
use Illuminate\Http\Request;

use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;

class LibraryController extends Controller implements HasMiddleware
{
    public static function middleware(): array
    {
        return [
            new Middleware('permission:view library', only: ['index', 'show']),
            new Middleware('permission:create library', only: ['create', 'store']),
            new Middleware('permission:edit library', only: ['edit', 'update']),
            new Middleware('permission:delete library', only: ['destroy']),
        ];
    }
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $libraries = Library::with(['district', 'thana'])->orderBy('name')->get();
        return view('admin.libraries.index', compact('libraries'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $districts = District::active()->ordered()->get();
        return view('admin.libraries.create', compact('districts'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'contact' => 'nullable|string',
            'location_address' => 'nullable|string',
            'district_id' => 'nullable|exists:districts,id',
            'thana_id' => 'nullable|exists:thanas,id',
            'is_active' => 'nullable|boolean',
        ]);

        $validated['is_active'] = $request->input('is_active', '0') === '1' || $request->input('is_active') === 1;

        Library::create($validated);

        return redirect()->route('admin.libraries.index')->with('success', 'Library created successfully');
    }

    /**
     * Display the specified resource.
     */
    public function show(Library $library)
    {
        $library->load(['district', 'thana']);
        return view('admin.libraries.show', compact('library'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Library $library)
    {
        $districts = District::active()->ordered()->get();
        $library->load(['district', 'thana']);
        return view('admin.libraries.edit', compact('library', 'districts'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Library $library)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'contact' => 'nullable|string',
            'location_address' => 'nullable|string',
            'district_id' => 'nullable|exists:districts,id',
            'thana_id' => 'nullable|exists:thanas,id',
            'is_active' => 'nullable|boolean',
        ]);

        $validated['is_active'] = $request->input('is_active', '0') === '1' || $request->input('is_active') === 1;

        $library->update($validated);

        return redirect()->route('admin.libraries.index')->with('success', 'Library updated successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Library $library)
    {
        $library->delete();

        return redirect()->route('admin.libraries.index')->with('success', 'Library deleted successfully');
    }
}
