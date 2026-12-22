<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\QuestionBankCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;

class QuestionBankCategoryController extends Controller implements HasMiddleware
{
    public static function middleware(): array
    {
        return [
            new Middleware('permission:view question bank', only: ['index', 'show']),
            new Middleware('permission:create question bank', only: ['create', 'store']),
            new Middleware('permission:edit question bank', only: ['edit', 'update']),
            new Middleware('permission:delete question bank', only: ['destroy']),
        ];
    }
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $categories = QuestionBankCategory::orderBy('order')->orderBy('created_at', 'desc')->get();
        return view('admin.question-bank.categories.index', compact('categories'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.question-bank.categories.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255|unique:question_bank_categories',
            'description' => 'nullable|string',
            'order' => 'nullable|integer|min:0',
            'is_active' => 'nullable|boolean',
        ]);

        if (empty($validated['slug'])) {
            $validated['slug'] = Str::slug($validated['name']);
        }

        $validated['is_active'] = $request->input('is_active', '0') === '1' || $request->input('is_active') === 1;
        $validated['order'] = $request->input('order', 0);

        QuestionBankCategory::create($validated);

        return redirect()->route('admin.question-bank-categories.index')->with('success', 'Category created successfully');
    }

    /**
     * Display the specified resource.
     */
    public function show(QuestionBankCategory $questionBankCategory)
    {
        $questionBankCategory->load(['subjects', 'questions']);
        return view('admin.question-bank.categories.show', compact('questionBankCategory'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(QuestionBankCategory $questionBankCategory)
    {
        return view('admin.question-bank.categories.edit', compact('questionBankCategory'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, QuestionBankCategory $questionBankCategory)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255|unique:question_bank_categories,slug,' . $questionBankCategory->id,
            'description' => 'nullable|string',
            'order' => 'nullable|integer|min:0',
            'is_active' => 'nullable|boolean',
        ]);

        if (empty($validated['slug'])) {
            $validated['slug'] = Str::slug($validated['name']);
        }

        $validated['is_active'] = $request->input('is_active', '0') === '1' || $request->input('is_active') === 1;
        $validated['order'] = $request->input('order', 0);

        $questionBankCategory->update($validated);

        return redirect()->route('admin.question-bank-categories.index')->with('success', 'Category updated successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(QuestionBankCategory $questionBankCategory)
    {
        $questionBankCategory->delete();

        return redirect()->route('admin.question-bank-categories.index')->with('success', 'Category deleted successfully');
    }
}
