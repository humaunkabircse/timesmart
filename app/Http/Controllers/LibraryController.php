<?php

namespace App\Http\Controllers;

use App\Models\Library;
use Inertia\Inertia;

class LibraryController extends Controller
{
    /**
     * Display a listing of active libraries
     */
    public function index()
    {
        $libraries = Library::where('is_active', true)
            ->with(['district', 'thana'])
            ->orderBy('name')
            ->get()
            ->map(function ($library) {
                return [
                    'id' => $library->id,
                    'name' => $library->name,
                    'contact' => $library->contact,
                    'location' => $library->location_address,
                    'district' => $library->district ? $library->district->name : null,
                    'thana' => $library->thana ? $library->thana->name : null,
                ];
            });

        return Inertia::render('Libraries', [
            'libraries' => $libraries->toArray(),
        ]);
    }
}
