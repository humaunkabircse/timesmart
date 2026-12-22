<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Handnote;
use App\Models\HandnoteBook;
use App\Support\HandnotePdfStore;
use App\Support\HandnotePurchase;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;

class HandnoteBookController extends Controller implements HasMiddleware
{
    public static function middleware(): array
    {
        return [
            new Middleware('permission:view handnote', only: ['index', 'show', 'previewPdf']),
            new Middleware('permission:create handnote', only: ['create', 'store']),
            new Middleware('permission:edit handnote', only: ['edit', 'update', 'updateVersionDownloadable']),
            new Middleware('permission:delete handnote', only: ['destroy']),
        ];
    }
    /**
     * Display a listing of the resource.
     */
    public function index(Handnote $handnote)
    {
        $books = $handnote->books()->with(['subject', 'versions'])->get();
        return view('admin.handnote-books.index', compact('handnote', 'books'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Handnote $handnote)
    {
        $subjects = \App\Models\Subject::where('is_active', true)->orderBy('name')->get();
        return view('admin.handnote-books.create', compact('handnote', 'subjects'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request, Handnote $handnote)
    {
        $validated = $request->validate([
            'subject_id' => 'required|exists:subjects,id',
            'is_active' => 'nullable',
            // Version data
            'version' => 'required|in:bangla,english',
            'price' => 'required|numeric|min:0',
            'pdf_path' => 'nullable|file|mimes:pdf|max:10240',
            'sample_copy' => 'nullable|file|mimes:pdf|max:10240',
            'purchase_instruction' => 'nullable|string|max:2000',
        ]);

        // Handnote type check
        if ($handnote->type === 'soft_copy' && !$request->hasFile('pdf_path')) {
            return redirect()->back()
                ->withInput()
                ->withErrors(['pdf_path' => 'PDF file is required for soft copy handnotes.']);
        }

        $is_active = $request->has('is_active') && $request->input('is_active') == '1';

        $subject = \App\Models\Subject::find($validated['subject_id']);
        $name = $subject->name;

        // Create or find the book
        $book = HandnoteBook::firstOrCreate(
            ['handnote_id' => $handnote->id, 'subject_id' => $validated['subject_id']],
            ['name' => $name, 'is_active' => $is_active]
        );

        // Handle version data
        $versionData = [
            'version' => $validated['version'],
            'price' => $validated['price'],
            'is_active' => $is_active,
            'is_downloadable' => $handnote->type === 'soft_copy'
                && HandnotePurchase::requestIsTruthy($request, 'is_downloadable'),
            'purchase_instruction' => $handnote->type === 'soft_copy'
                ? $request->input('purchase_instruction')
                : null,
        ];

        if ($request->hasFile('pdf_path') && $handnote->type === 'soft_copy') {
            $versionData['pdf_path'] = HandnotePdfStore::storeUploaded($request->file('pdf_path'));
        }

        if ($request->hasFile('sample_copy')) {
            $existingVersion = $book->versions()->where('version', $validated['version'])->first();
            if ($existingVersion?->sample_copy_path && Storage::disk('public')->exists($existingVersion->sample_copy_path)) {
                Storage::disk('public')->delete($existingVersion->sample_copy_path);
            }
            $sample = $request->file('sample_copy');
            $directory = 'handnotes/books/sample-copies/' . $validated['version'];
            $versionData['sample_copy_path'] = $sample->store($directory, 'public');
        }

        $book->versions()->updateOrCreate(
            ['version' => $validated['version']],
            $versionData
        );

        return redirect()->route('admin.handnotes.books.index', $handnote)
            ->with('success', 'Book and version saved successfully');
    }

    /**
     * Display the specified resource.
     */
    public function show(HandnoteBook $book)
    {
        $handnote = $book->handnote;
        $handnoteBook = $book->load('versions');

        return view('admin.handnote-books.show', compact('handnote', 'handnoteBook'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(HandnoteBook $book)
    {
        $handnote = $book->handnote;
        $handnoteBook = $book;
        $subjects = \App\Models\Subject::where('is_active', true)->orderBy('name')->get();
        // For editing, we might need to know which version to edit, or we just pass the book 
        // and the view will show versions. However, the old form only handled one version.
        // For compatibility, let's load the versions into the book.
        $handnoteBook->load('versions');

        return view('admin.handnote-books.edit', compact('handnote', 'handnoteBook', 'subjects'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, HandnoteBook $book)
    {
        $handnoteBook = $book;
        $handnote = $handnoteBook->handnote;
        $validated = $request->validate([
            'subject_id' => 'required|exists:subjects,id',
            'is_active' => 'nullable',
            // Version data - in a more complete system we'd manage versions separately,
            // but for now we follow the single-version-at-a-time-UI if it exists.
            'version' => 'required|in:bangla,english',
            'price' => 'required|numeric|min:0',
            'pdf_path' => 'nullable|file|mimes:pdf|max:10240',
            'sample_copy' => 'nullable|file|mimes:pdf|max:10240',
            'purchase_instruction' => 'nullable|string|max:2000',
        ]);

        $is_active = $request->has('is_active') && $request->input('is_active') == '1';

        $subject = \App\Models\Subject::find($validated['subject_id']);
        $name = $subject->name;

        $handnoteBook->update([
            'subject_id' => $validated['subject_id'],
            'name' => $name,
            'is_active' => $is_active,
        ]);

        // Find or create the specific version record
        $version = $handnoteBook->versions()->where('version', $validated['version'])->first();

        $versionData = [
            'price' => $validated['price'],
            'is_active' => $is_active,
            'is_downloadable' => $handnote->type === 'soft_copy'
                ? ($request->has('is_downloadable')
                    ? HandnotePurchase::requestIsTruthy($request, 'is_downloadable')
                    : (bool) ($version?->is_downloadable ?? false))
                : false,
            'purchase_instruction' => $handnote->type === 'soft_copy'
                ? $request->input('purchase_instruction')
                : null,
        ];

        // Handle PDF upload (new file is stored privately; old sold files are kept)
        if ($request->hasFile('pdf_path') && $handnote->type === 'soft_copy') {
            $versionData['pdf_path'] = HandnotePdfStore::storeUploaded($request->file('pdf_path'));
        } elseif ($handnote->type === 'print_copy' && $version && $version->pdf_path) {
            $versionData['pdf_path'] = null;
        }

        // Handle sample copy upload
        if ($request->hasFile('sample_copy')) {
            if ($version?->sample_copy_path && Storage::disk('public')->exists($version->sample_copy_path)) {
                Storage::disk('public')->delete($version->sample_copy_path);
            }
            $sample = $request->file('sample_copy');
            $directory = 'handnotes/books/sample-copies/' . $validated['version'];
            $versionData['sample_copy_path'] = $sample->store($directory, 'public');
        }

        $handnoteBook->versions()->updateOrCreate(
            ['version' => $validated['version']],
            $versionData
        );

        return redirect()->route('admin.handnotes.books.index', $handnote)
            ->with('success', 'Book and version updated successfully');
    }

    /**
     * Toggle PDF download permission for a single book version (soft copy only).
     */
    public function updateVersionDownloadable(Request $request, HandnoteBook $book, string $version)
    {
        $handnote = $book->handnote;

        if (!$handnote || $handnote->type !== 'soft_copy') {
            abort(403, 'Download settings apply to soft copy handnotes only.');
        }

        if (!in_array($version, ['bangla', 'english'], true)) {
            abort(404);
        }

        $bookVersion = $book->versions()->where('version', $version)->firstOrFail();

        $bookVersion->update([
            'is_downloadable' => HandnotePurchase::requestIsTruthy($request, 'is_downloadable'),
        ]);

        $bookVersion->refresh();

        $redirect = url()->previous();
        if (!$redirect || $redirect === url()->current()) {
            $redirect = route('admin.handnotes.books.index', $handnote);
        }

        return redirect($redirect)->with(
            'success',
            ucfirst($version) . ' version download is now ' . ($bookVersion->is_downloadable ? 'enabled' : 'disabled') . '.'
        );
    }

    /**
     * Stream a paid PDF to an authenticated admin (files live on the private disk).
     */
    public function previewPdf(HandnoteBook $book, string $version)
    {
        if (!in_array($version, ['bangla', 'english'], true)) {
            abort(404);
        }

        $bookVersion = $book->versions()->where('version', $version)->firstOrFail();

        if (!$bookVersion->pdf_path || !HandnotePdfStore::exists($bookVersion->pdf_path)) {
            abort(404, 'PDF file not found');
        }

        return HandnotePdfStore::inlineResponse($bookVersion->pdf_path);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(HandnoteBook $book)
    {
        $handnoteBook = $book;
        $handnote = $handnoteBook->handnote;
        // PDF deletion is handled in model's boot method
        $handnoteBook->delete();

        return redirect()->route('admin.handnotes.books.index', $handnote)
            ->with('success', 'Book deleted successfully');
    }
}
