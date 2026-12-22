<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Marquee;
use Illuminate\Http\Request;

use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;

class MarqueeController extends Controller implements HasMiddleware
{
    public static function middleware(): array
    {
        return [
            new Middleware('permission:view marquee', only: ['index', 'show']),
            new Middleware('permission:create marquee', only: ['create', 'store']),
            new Middleware('permission:edit marquee', only: ['edit', 'update']),
            new Middleware('permission:delete marquee', only: ['destroy']),
        ];
    }
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $marquees = Marquee::orderBy('order')->get();
        return view('admin.marquees.index', compact('marquees'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.marquees.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'text' => 'required|string|max:500',
            'link' => 'nullable|string|max:255|url',
            'is_active' => 'nullable|boolean',
            'order' => 'nullable|integer|min:0',
        ]);

        // Handle boolean from form data - checkbox sends "1" when checked, "0" when unchecked (via hidden input)
        $validated['is_active'] = $request->input('is_active', '0') === '1' || $request->input('is_active') === 1;

        Marquee::create($validated);

        return redirect()->route('admin.marquees.index')->with('success', 'Marquee item created successfully');
    }

    /**
     * Display the specified resource.
     */
    public function show(Marquee $marquee)
    {
        return response()->json([
            'id' => $marquee->id,
            'text' => $marquee->text,
            'link' => $marquee->link,
            'is_active' => $marquee->is_active,
            'order' => $marquee->order,
            'created_at' => $marquee->created_at,
            'updated_at' => $marquee->updated_at,
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Marquee $marquee)
    {
        return view('admin.marquees.edit', compact('marquee'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Marquee $marquee)
    {
        $validated = $request->validate([
            'text' => 'required|string|max:500',
            'link' => 'nullable|string|max:255|url',
            'is_active' => 'nullable|boolean',
            'order' => 'nullable|integer|min:0',
        ]);

        // Handle boolean from form data - checkbox sends "1" when checked, "0" when unchecked (via hidden input)
        $validated['is_active'] = $request->input('is_active', '0') === '1' || $request->input('is_active') === 1;

        $marquee->update($validated);

        return redirect()->route('admin.marquees.index')->with('success', 'Marquee item updated successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Marquee $marquee)
    {
        $marquee->delete();

        return redirect()->route('admin.marquees.index')->with('success', 'Marquee item deleted successfully');
    }

    /**
     * Get active marquee items for frontend
     */
    public function getActive()
    {
        $marquees = Marquee::where('is_active', true)
            ->orderBy('order')
            ->get()
            ->map(function ($marquee) {
                return [
                    'id' => $marquee->id,
                    'text' => $marquee->text,
                    'link' => $marquee->link,
                ];
            });
        return response()->json($marquees);
    }
}
