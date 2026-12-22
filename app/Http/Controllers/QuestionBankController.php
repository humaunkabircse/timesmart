<?php

namespace App\Http\Controllers;

use App\Models\QuestionBankCategory;
use App\Models\QuestionBankQuestion;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;

class QuestionBankController extends Controller
{
    /**
     * Display the question bank page
     */
    public function index()
    {
        $categories = QuestionBankCategory::where('is_active', true)
            ->orderBy('order')
            ->orderBy('name')
            ->get()
            ->map(function ($category) {
                return [
                    'id' => $category->id,
                    'name' => $category->name,
                    'slug' => $category->slug,
                ];
            });

        return Inertia::render('QuestionBank', [
            'categories' => $categories,
        ]);
    }

    /**
     * Get questions by category
     */
    public function getQuestionsByCategory(Request $request, $categoryId)
    {
        $category = QuestionBankCategory::where('id', $categoryId)
            ->where('is_active', true)
            ->firstOrFail();

        $questions = QuestionBankQuestion::where('category_id', $categoryId)
            ->where('is_active', true)
            ->with('subject')
            ->orderBy('year', 'desc')
            ->orderBy('subject_id')
            ->get()
            ->groupBy('year')
            ->map(function ($yearQuestions, $year) {
                return [
                    'year' => $year,
                    'questions' => $yearQuestions->map(function ($question) {
                        return [
                            'id' => $question->id,
                            'subject_id' => $question->subject_id,
                            'subject_name' => $question->subject ? $question->subject->name : 'N/A',
                            'year' => $question->year,
                            'file_type' => $question->file_type,
                            'original_filename' => $question->original_filename,
                            'is_downloadable' => $question->is_downloadable,
                            'file_path' => $question->file_path,
                        ];
                    })->values(),
                ];
            })
            ->values();

        return response()->json([
            'category' => [
                'id' => $category->id,
                'name' => $category->name,
            ],
            'questions' => $questions,
        ]);
    }

    /**
     * View a question file (for non-downloadable questions)
     */
    public function view(QuestionBankQuestion $question)
    {
        // Check if question is active
        if (!$question->is_active) {
            abort(404);
        }

        // Check if file exists
        if (!$question->file_path || !Storage::disk('public')->exists($question->file_path)) {
            abort(404, 'File not found');
        }

        $filePath = Storage::disk('public')->path($question->file_path);
        $fileSize = filesize($filePath);
        $fileName = $question->original_filename ?: basename($question->file_path);

        // Determine content type
        $contentType = $this->getContentType($question->file_type, $filePath);

        // Stream the file
        return response()->stream(function() use ($filePath) {
            $handle = fopen($filePath, 'rb');
            while (!feof($handle)) {
                echo fread($handle, 8192); // 8KB chunks
                flush();
            }
            fclose($handle);
        }, 200, [
            'Content-Type' => $contentType,
            'Content-Disposition' => 'inline; filename="' . $fileName . '"',
            'Content-Length' => $fileSize,
            'Accept-Ranges' => 'bytes',
            'X-Content-Type-Options' => 'nosniff',
            'X-Frame-Options' => 'SAMEORIGIN',
            'Cache-Control' => 'no-cache, no-store, must-revalidate, private',
            'Pragma' => 'no-cache',
            'Expires' => '0',
        ]);
    }

    /**
     * Download a question file (only if downloadable)
     */
    public function download(QuestionBankQuestion $question)
    {
        // Check if question is active
        if (!$question->is_active) {
            abort(404);
        }

        // Check if question is downloadable
        if (!$question->is_downloadable) {
            abort(403, 'Download is not allowed for this question');
        }

        // Check if file exists
        if (!$question->file_path || !Storage::disk('public')->exists($question->file_path)) {
            abort(404, 'File not found');
        }

        $filePath = Storage::disk('public')->path($question->file_path);
        $fileName = $question->original_filename ?: basename($question->file_path);
        
        // Add extension if not present
        $extension = pathinfo($question->file_path, PATHINFO_EXTENSION);
        if ($extension && !str_ends_with($fileName, '.' . $extension)) {
            $fileName .= '.' . $extension;
        }

        return response()->download($filePath, $fileName);
    }

    /**
     * Get content type based on file type
     */
    private function getContentType($fileType, $filePath)
    {
        $contentTypes = [
            'pdf' => 'application/pdf',
            'image' => mime_content_type($filePath) ?: 'image/jpeg',
            'doc' => 'application/msword',
            'docx' => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
        ];

        return $contentTypes[$fileType] ?? mime_content_type($filePath) ?: 'application/octet-stream';
    }
}
