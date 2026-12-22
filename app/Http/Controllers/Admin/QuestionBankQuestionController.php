<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\QuestionBankCategory;
use App\Models\QuestionBankQuestion;
use App\Models\Subject;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;

class QuestionBankQuestionController extends Controller implements HasMiddleware
{
    public static function middleware(): array
    {
        return [
            new Middleware('permission:view question bank', only: ['index', 'show', 'datatable', 'getSubjectsByCategory']),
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
        $categories = QuestionBankCategory::where('is_active', true)
            ->orderBy('order')
            ->orderBy('name')
            ->get();

        $subjects = Subject::where('is_active', true)
            ->orderBy('code')
            ->get();

        // Get unique years from questions
        $years = QuestionBankQuestion::select('year')
            ->distinct()
            ->orderBy('year', 'desc')
            ->pluck('year')
            ->toArray();

        return view('admin.question-bank.questions.index', compact('categories', 'subjects', 'years'));
    }

    /**
     * Get questions data for DataTables
     */
    public function datatable(Request $request)
    {
        try {
            $draw = $request->get('draw', 1);
            $start = $request->get('start', 0);
            $length = $request->get('length', 10);

            // Safely get search value
            $searchValue = '';
            if ($request->has('search') && is_array($request->get('search'))) {
                $searchValue = $request->get('search')['value'] ?? '';
            }

            // Handle ordering
            $orderColumn = 2; // Default to year column
            $orderDir = 'desc';
            if ($request->has('order') && !empty($request->get('order')) && is_array($request->get('order'))) {
                $orderColumn = $request->get('order')[0]['column'] ?? 2;
                $orderDir = $request->get('order')[0]['dir'] ?? 'desc';
            }

            // Column mapping - match the DataTable column order
            $columns = ['category_id', 'subject_id', 'year', 'file_type', 'is_active', 'created_at'];
            $orderBy = isset($columns[$orderColumn]) ? $columns[$orderColumn] : 'created_at';

            // Build query - start with base query
            $query = QuestionBankQuestion::query();

            // Apply filters - only if they have values (use filled() which checks for non-empty)
            if ($request->filled('filter_category_id')) {
                $query->where('category_id', $request->filter_category_id);
            }

            if ($request->filled('filter_subject_id')) {
                $query->where('subject_id', $request->filter_subject_id);
            }

            if ($request->filled('filter_year')) {
                $query->where('year', $request->filter_year);
            }

            if ($request->filled('filter_file_type')) {
                $query->where('file_type', $request->filter_file_type);
            }

            // For boolean filters, check if value is explicitly set and not empty
            $filterIsActive = $request->input('filter_is_active');
            if ($filterIsActive !== null && $filterIsActive !== '') {
                $query->where('is_active', $filterIsActive == '1' || $filterIsActive === 1 || $filterIsActive === 'true');
            }

            $filterIsDownloadable = $request->input('filter_is_downloadable');
            if ($filterIsDownloadable !== null && $filterIsDownloadable !== '') {
                $query->where('is_downloadable', $filterIsDownloadable == '1' || $filterIsDownloadable === 1 || $filterIsDownloadable === 'true');
            }

            // Apply search - only if search value is provided and not empty
            if (!empty($searchValue) && trim($searchValue) !== '') {
                $query->where(function ($q) use ($searchValue) {
                    $q->where('year', 'like', "%{$searchValue}%")
                        ->orWhere('original_filename', 'like', "%{$searchValue}%")
                        ->orWhereHas('category', function ($categoryQuery) use ($searchValue) {
                            $categoryQuery->where('name', 'like', "%{$searchValue}%");
                        })
                        ->orWhereHas('subject', function ($subjectQuery) use ($searchValue) {
                            $subjectQuery->where('name', 'like', "%{$searchValue}%")
                                ->orWhere('code', 'like', "%{$searchValue}%");
                        });
                });
            }

            // Get total count before filtering
            $recordsTotal = QuestionBankQuestion::count();

            // Build a separate query for count (without eager loading) - reuse the same logic
            $countQuery = QuestionBankQuestion::query();

            // Apply same filters to count query
            if ($request->filled('filter_category_id')) {
                $countQuery->where('category_id', $request->filter_category_id);
            }
            if ($request->filled('filter_subject_id')) {
                $countQuery->where('subject_id', $request->filter_subject_id);
            }
            if ($request->filled('filter_year')) {
                $countQuery->where('year', $request->filter_year);
            }
            if ($request->filled('filter_file_type')) {
                $countQuery->where('file_type', $request->filter_file_type);
            }
            if ($filterIsActive !== null && $filterIsActive !== '') {
                $countQuery->where('is_active', $filterIsActive == '1' || $filterIsActive === 1 || $filterIsActive === 'true');
            }
            if ($filterIsDownloadable !== null && $filterIsDownloadable !== '') {
                $countQuery->where('is_downloadable', $filterIsDownloadable == '1' || $filterIsDownloadable === 1 || $filterIsDownloadable === 'true');
            }
            if (!empty($searchValue) && trim($searchValue) !== '') {
                $countQuery->where(function ($q) use ($searchValue) {
                    $q->where('year', 'like', "%{$searchValue}%")
                        ->orWhere('original_filename', 'like', "%{$searchValue}%")
                        ->orWhereHas('category', function ($categoryQuery) use ($searchValue) {
                            $categoryQuery->where('name', 'like', "%{$searchValue}%");
                        })
                        ->orWhereHas('subject', function ($subjectQuery) use ($searchValue) {
                            $subjectQuery->where('name', 'like', "%{$searchValue}%")
                                ->orWhere('code', 'like', "%{$searchValue}%");
                        });
                });
            }

            $recordsFiltered = $countQuery->count();

            // Add eager loading for the actual data query
            $query->with(['category', 'subject']);

            // Apply ordering and pagination
            $questions = $query->orderBy($orderBy, $orderDir)
                ->skip($start)
                ->take($length)
                ->get();

            // Format data for DataTables
            $data = $questions->map(function ($question) {
                try {
                    $actionsHtml = '';
                    try {
                        $actionsHtml = view('admin.question-bank.questions.partials.actions', ['question' => $question])->render();
                    } catch (\Exception $viewError) {
                        Log::error('Error rendering actions view: ' . $viewError->getMessage());
                        $actionsHtml = '<a href="' . route('admin.question-bank-questions.edit', $question) . '" class="btn btn-sm btn-primary me-1"><i class="ri-edit-line"></i> Edit</a>';
                    }

                    return [
                        'category' => $question->category->name ?? 'N/A',
                        'subject' => ($question->subject ? '[' . $question->subject->code . '] ' . $question->subject->name : 'N/A'),
                        'year' => $question->year,
                        'file_type' => strtoupper($question->file_type ?? 'N/A'),
                        'file_type_badge' => $question->file_type === 'pdf'
                            ? '<span class="badge bg-danger">PDF</span>'
                            : '<span class="badge bg-info">IMAGE</span>',
                        'file' => $question->file_path
                            ? '<a href="' . asset('storage/' . $question->file_path) . '" target="_blank" class="btn btn-sm btn-outline-primary"><i class="ri-file-line me-1"></i> View</a>'
                            : '<span class="text-muted">N/A</span>',
                        'status' => $question->is_active
                            ? '<span class="badge bg-success">Active</span>'
                            : '<span class="badge bg-secondary">Inactive</span>',
                        'is_downloadable' => $question->is_downloadable
                            ? '<span class="badge bg-primary">Yes</span>'
                            : '<span class="badge bg-secondary">No</span>',
                        'actions' => $actionsHtml,
                    ];
                } catch (\Exception $e) {
                    Log::error('Error formatting question data: ' . $e->getMessage(), [
                        'question_id' => $question->id ?? null,
                        'error' => $e->getTraceAsString()
                    ]);
                    return null;
                }
            })->filter()->values()->toArray();

            return response()->json([
                'draw' => intval($draw),
                'recordsTotal' => $recordsTotal,
                'recordsFiltered' => $recordsFiltered,
                'data' => $data,
            ]);
        } catch (\Exception $e) {
            Log::error('Question Bank DataTable Error: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString(),
                'request' => $request->all()
            ]);

            return response()->json([
                'draw' => intval($request->get('draw', 1)),
                'recordsTotal' => 0,
                'recordsFiltered' => 0,
                'data' => [],
                'error' => config('app.debug') ? $e->getMessage() : 'An error occurred while loading data.'
            ], 500);
        }
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categories = QuestionBankCategory::where('is_active', true)
            ->orderBy('order')
            ->orderBy('name')
            ->get();
        $subjects = Subject::where('is_active', true)
            ->orderBy('code')
            ->get();
        return view('admin.question-bank.questions.create', compact('categories', 'subjects'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'category_id' => 'required|exists:question_bank_categories,id',
            'subject_id' => 'required|exists:subjects,id',
            'year' => 'required|integer|min:1900|max:' . (date('Y') + 1),
            'question_file' => 'required|file|mimes:jpeg,jpg,png,gif,webp,pdf|max:10240', // 10MB max
            'is_active' => 'nullable|boolean',
            'is_downloadable' => 'nullable|boolean',
        ]);

        // Handle file upload
        if ($request->hasFile('question_file')) {
            $file = $request->file('question_file');
            $fileExtension = strtolower($file->getClientOriginalExtension());
            $fileType = in_array($fileExtension, ['pdf']) ? 'pdf' : 'image';

            $directory = 'question-bank/questions';
            if (!Storage::disk('public')->exists($directory)) {
                Storage::disk('public')->makeDirectory($directory);
            }

            $filePath = $file->store($directory, 'public');
            $validated['file_path'] = $filePath;
            $validated['file_type'] = $fileType;
            $validated['original_filename'] = $file->getClientOriginalName();
            $validated['file_size'] = $file->getSize();
        }

        $validated['is_active'] = $request->input('is_active', '0') === '1' || $request->input('is_active') === 1;
        $validated['is_downloadable'] = $request->input('is_downloadable', '0') === '1' || $request->input('is_downloadable') === 1;

        // Remove question_file from validated as it's not a database column
        unset($validated['question_file']);

        QuestionBankQuestion::create($validated);

        return redirect()->route('admin.question-bank-questions.index')->with('success', 'Question created successfully');
    }

    /**
     * Display the specified resource.
     */
    public function show(QuestionBankQuestion $questionBankQuestion)
    {
        $questionBankQuestion->load(['category', 'subject']);
        return view('admin.question-bank.questions.show', compact('questionBankQuestion'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(QuestionBankQuestion $questionBankQuestion)
    {
        $categories = QuestionBankCategory::where('is_active', true)
            ->orderBy('order')
            ->orderBy('name')
            ->get();
        $subjects = Subject::where('is_active', true)
            ->orderBy('code')
            ->get();
        return view('admin.question-bank.questions.edit', compact('questionBankQuestion', 'categories', 'subjects'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, QuestionBankQuestion $questionBankQuestion)
    {
        $validated = $request->validate([
            'category_id' => 'required|exists:question_bank_categories,id',
            'subject_id' => 'required|exists:subjects,id',
            'year' => 'required|integer|min:1900|max:' . (date('Y') + 1),
            'question_file' => 'nullable|file|mimes:jpeg,jpg,png,gif,webp,pdf|max:10240',
            'is_active' => 'nullable|boolean',
            'is_downloadable' => 'nullable|boolean',
        ]);

        // Handle file upload if new file is provided
        if ($request->hasFile('question_file')) {
            // Delete old file
            if ($questionBankQuestion->file_path && Storage::disk('public')->exists($questionBankQuestion->file_path)) {
                Storage::disk('public')->delete($questionBankQuestion->file_path);
            }

            $file = $request->file('question_file');
            $fileExtension = strtolower($file->getClientOriginalExtension());
            $fileType = in_array($fileExtension, ['pdf']) ? 'pdf' : 'image';

            $directory = 'question-bank/questions';
            $filePath = $file->store($directory, 'public');
            $validated['file_path'] = $filePath;
            $validated['file_type'] = $fileType;
            $validated['original_filename'] = $file->getClientOriginalName();
            $validated['file_size'] = $file->getSize();
        }

        $validated['is_active'] = $request->input('is_active', '0') === '1' || $request->input('is_active') === 1;
        $validated['is_downloadable'] = $request->input('is_downloadable', '0') === '1' || $request->input('is_downloadable') === 1;

        // Remove question_file from validated as it's not a database column
        unset($validated['question_file']);

        $questionBankQuestion->update($validated);

        return redirect()->route('admin.question-bank-questions.index')->with('success', 'Question updated successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(QuestionBankQuestion $questionBankQuestion)
    {
        try {
            // Delete uploaded file if it exists
            if ($questionBankQuestion->file_path) {
                $filePath = $questionBankQuestion->file_path;

                // Delete the file from storage
                if (Storage::disk('public')->exists($filePath)) {
                    Storage::disk('public')->delete($filePath);
                } else {
                    // Log if file doesn't exist but path is set (for debugging)
                    Log::warning('Question file not found during deletion', [
                        'question_id' => $questionBankQuestion->id,
                        'file_path' => $filePath
                    ]);
                }
            }
        } catch (\Exception $e) {
            // Log the error but continue with deletion
            Log::error('Error deleting question file: ' . $e->getMessage(), [
                'question_id' => $questionBankQuestion->id,
                'file_path' => $questionBankQuestion->file_path ?? null,
                'error' => $e->getTraceAsString()
            ]);
        }

        // Delete the question record
        $questionBankQuestion->delete();

        return redirect()->route('admin.question-bank-questions.index')->with('success', 'Question deleted successfully');
    }

}
