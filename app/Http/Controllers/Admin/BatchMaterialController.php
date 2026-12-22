<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Batch;
use App\Models\Subject;
use App\Models\BatchSubjectMaterial;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;

class BatchMaterialController extends Controller implements HasMiddleware
{
    public static function middleware(): array
    {
        return [
            new Middleware('permission:view material', only: ['index']),
            new Middleware('permission:create material', only: ['create', 'store']),
            new Middleware('permission:edit material', only: ['edit', 'update']),
            new Middleware('permission:delete material', only: ['destroy']),
        ];
    }
    /**
     * Display a listing of materials for a batch.
     */
    public function index(Batch $batch)
    {
        if ($batch->course->type !== 'with_subjects') {
            return redirect()->route('admin.batches.show', $batch)
                ->with('error', 'This batch does not support materials.');
        }

        $subjects = $batch->subjects()->with('materials')->orderBy('order')->get();

        return view('admin.batches.materials.index', compact('batch', 'subjects'));
    }

    /**
     * Show the form for creating a new material.
     */
    public function create(Batch $batch, Subject $subject)
    {
        if ($batch->course->type !== 'with_subjects' || !$batch->subjects->contains($subject->id)) {
            abort(404);
        }

        return view('admin.batches.materials.create', compact('batch', 'subject'));
    }

    /**
     * Store a newly created material.
     */
    public function store(Request $request, Batch $batch, Subject $subject)
    {
        if (!$batch->subjects->contains($subject->id)) {
            abort(404);
        }

        $validated = $request->validate([
            'book_version' => 'required|in:no_book,english_book,bangla_book',
            'title' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'file' => 'nullable|file|mimes:pdf,doc,docx|max:10240', // Max 10MB
            'price' => 'required|numeric|min:0',
            'order' => 'nullable|integer|min:0',
            'is_active' => 'nullable|boolean',
        ]);

        // Check if material with same book_version already exists
        $existing = BatchSubjectMaterial::where('batch_id', $batch->id)
            ->where('subject_id', $subject->id)
            ->where('book_version', $validated['book_version'])
            ->first();

        if ($existing) {
            return back()->withInput()->with('error', 'A material with this book version already exists for this subject.');
        }

        // Handle file upload
        if ($request->hasFile('file')) {
            $file = $request->file('file');
            $validated['file_path'] = $file->store('batch-materials', 'public');
            $validated['file_type'] = $file->getClientOriginalExtension();
        }

        $validated['batch_id'] = $batch->id;
        $validated['subject_id'] = $subject->id;
        $validated['is_active'] = $request->input('is_active', '0') === '1' || $request->input('is_active') === 1;

        BatchSubjectMaterial::create($validated);

        return redirect()->route('admin.batches.materials.index', $batch)
            ->with('success', 'Material created successfully.');
    }

    /**
     * Show the form for editing the specified material.
     */
    public function edit(Batch $batch, Subject $subject, BatchSubjectMaterial $material)
    {
        if ($material->batch_id !== $batch->id || $material->subject_id !== $subject->id || !$batch->subjects->contains($subject->id)) {
            abort(404);
        }

        return view('admin.batches.materials.edit', compact('batch', 'subject', 'material'));
    }

    /**
     * Update the specified material.
     */
    public function update(Request $request, Batch $batch, Subject $subject, BatchSubjectMaterial $material)
    {
        if ($material->batch_id !== $batch->id || $material->subject_id !== $subject->id || !$batch->subjects->contains($subject->id)) {
            abort(404);
        }

        $validated = $request->validate([
            'book_version' => 'required|in:no_book,english_book,bangla_book',
            'title' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'file' => 'nullable|file|mimes:pdf,doc,docx|max:10240',
            'price' => 'required|numeric|min:0',
            'order' => 'nullable|integer|min:0',
            'is_active' => 'nullable|boolean',
        ]);

        // Check if another material with same book_version exists (excluding current)
        $existing = BatchSubjectMaterial::where('batch_id', $batch->id)
            ->where('subject_id', $subject->id)
            ->where('book_version', $validated['book_version'])
            ->where('id', '!=', $material->id)
            ->first();

        if ($existing) {
            return back()->withInput()->with('error', 'A material with this book version already exists for this subject.');
        }

        // Handle file upload
        if ($request->hasFile('file')) {
            // Delete old file
            if ($material->file_path && Storage::disk('public')->exists($material->file_path)) {
                Storage::disk('public')->delete($material->file_path);
            }

            $file = $request->file('file');
            $validated['file_path'] = $file->store('batch-materials', 'public');
            $validated['file_type'] = $file->getClientOriginalExtension();
        }

        $validated['is_active'] = $request->input('is_active', '0') === '1' || $request->input('is_active') === 1;

        $material->update($validated);

        return redirect()->route('admin.batches.materials.index', $batch)
            ->with('success', 'Material updated successfully.');
    }

    /**
     * Remove the specified material.
     */
    public function destroy(Batch $batch, Subject $subject, BatchSubjectMaterial $material)
    {
        if ($material->batch_id !== $batch->id || $material->subject_id !== $subject->id || !$batch->subjects->contains($subject->id)) {
            abort(404);
        }

        // Delete file if exists
        if ($material->file_path && Storage::disk('public')->exists($material->file_path)) {
            Storage::disk('public')->delete($material->file_path);
        }

        $material->delete();

        return redirect()->route('admin.batches.materials.index', $batch)
            ->with('success', 'Material deleted successfully.');
    }
}

