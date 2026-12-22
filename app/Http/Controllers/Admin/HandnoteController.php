<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Handnote;
use App\Models\HandnoteBook;
use App\Models\HandnoteBookVersion;
use App\Support\HandnotePdfStore;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;

class HandnoteController extends Controller implements HasMiddleware
{
    public static function middleware(): array
    {
        return [
            new Middleware('permission:view handnote', only: ['index', 'show']),
            new Middleware('permission:create handnote', only: ['create', 'store', 'uploadCroppedImage']),
            new Middleware('permission:edit handnote', only: ['edit', 'update', 'uploadCroppedImage']),
            new Middleware('permission:delete handnote', only: ['destroy']),
        ];
    }
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $handnotes = Handnote::withCount('books')
            ->orderBy('order')
            ->orderBy('created_at', 'desc')
            ->get();
        return view('admin.handnotes.index', compact('handnotes'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.handnotes.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Conditional validation: thumbnail can be a file OR a string path
        $rules = [
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'type' => 'required|in:print_copy,soft_copy',
            'order' => 'nullable|integer|min:0',
            'is_active' => 'nullable',
        ];

        // Only validate as image if it's a file upload
        if ($request->hasFile('thumbnail')) {
            $rules['thumbnail'] = 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048';
        } else {
            // If it's a string path from cropper, just validate it's a string
            $rules['thumbnail'] = 'nullable|string';
        }

        $validated = $request->validate($rules);

        // Handle checkboxes
        $validated['is_active'] = $request->has('is_active') && $request->input('is_active') == '1';
        $validated['show_hero_section'] = $request->input('show_hero_section', '1') === '1' || $request->input('show_hero_section') === 1;
        $validated['show_price_on_homepage'] = $request->has('show_price_on_homepage') && $request->input('show_price_on_homepage') == '1';
        $validated['order'] = $request->input('order', 0);

        // Handle thumbnail upload (can be file or path from cropper)
        if ($request->hasFile('thumbnail')) {
            $thumbnail = $request->file('thumbnail');
            $directory = 'handnotes/thumbnails';
            if (!Storage::disk('public')->exists($directory)) {
                Storage::disk('public')->makeDirectory($directory);
            }
            $validated['thumbnail'] = $thumbnail->store($directory, 'public');
        } elseif ($request->filled('thumbnail')) {
            // Thumbnail path from cropper
            $validated['thumbnail'] = $request->input('thumbnail');
        }

        DB::transaction(function () use ($validated, $request) {
            $handnote = Handnote::create($validated);
            $handnote->updateSeo($request->all());

            // Handle books
            if ($request->has('books')) {
                $books = json_decode($request->input('books'), true);
                $bookVersionPdfs = $request->file('book_version_pdf', []);
                $bookVersionSamples = $request->file('book_version_sample', []);

                if (is_array($books)) {
                    foreach ($books as $bookIndex => $bookData) {
                        if (empty($bookData['name'])) {
                            continue; // Skip empty books
                        }

                        // Create book
                        $book = HandnoteBook::create([
                            'handnote_id' => $handnote->id,
                            'name' => $bookData['name'] ?? '',
                            'is_active' => isset($bookData['is_active']) && $bookData['is_active'] == '1',
                        ]);

                        // Handle versions (bangla and english)
                        $versions = ['bangla', 'english'];
                        foreach ($versions as $version) {
                            $versionData = $bookData['versions'][$version] ?? null;
                            if (!$versionData) {
                                continue; // Skip if version not provided
                            }

                            $isVersionActive = isset($versionData['is_active']) && ($versionData['is_active'] == '1' || $versionData['is_active'] === true || $versionData['is_active'] === 1);
                            $isDownloadable = $handnote->type === 'soft_copy'
                                && isset($versionData['is_downloadable'])
                                && ($versionData['is_downloadable'] === true || $versionData['is_downloadable'] === 1 || $versionData['is_downloadable'] === '1');

                            $versionRecord = [
                                'handnote_book_id' => $book->id,
                                'version' => $version,
                                'price' => $isVersionActive ? ($versionData['price'] ?? 0) : 0,
                                'is_active' => $isVersionActive,
                                'is_downloadable' => $isDownloadable,
                                'purchase_instruction' => ($handnote->type === 'soft_copy' && !empty($versionData['purchase_instruction']))
                                    ? trim((string) $versionData['purchase_instruction'])
                                    : null,
                            ];

                            // Handle PDF for version (mandatory only if soft_copy AND version is active)
                            if ($handnote->type === 'soft_copy' && $isVersionActive) {
                                $pdfKey = $bookIndex . '_' . $version;
                                if (isset($bookVersionPdfs[$pdfKey]) && $bookVersionPdfs[$pdfKey]) {
                                    $pdf = $bookVersionPdfs[$pdfKey];
                                    $versionRecord['pdf_path'] = HandnotePdfStore::storeUploaded($pdf);
                                } else {
                                    // PDF is mandatory for active soft_copy versions
                                    throw new \Exception("PDF is required for active {$version} version of book '{$bookData['name']}' when handnote type is soft_copy.");
                                }
                            }

                            // Handle sample copy upload (optional preview PDF)
                            $sampleKey = $bookIndex . '_' . $version;
                            if (isset($bookVersionSamples[$sampleKey]) && $bookVersionSamples[$sampleKey]) {
                                $sample = $bookVersionSamples[$sampleKey];
                                $directory = 'handnotes/books/sample-copies';
                                if (!Storage::disk('public')->exists($directory)) {
                                    Storage::disk('public')->makeDirectory($directory);
                                }
                                $versionRecord['sample_copy_path'] = $sample->store($directory, 'public');
                            }

                            HandnoteBookVersion::create($versionRecord);
                        }
                    }
                }
            }
        });

        return redirect()->route('admin.handnotes.index')->with('success', 'Handnote created successfully');
    }

    /**
     * Display the specified resource.
     */
    public function show(Handnote $handnote)
    {
        $handnote->load('books.versions');
        return view('admin.handnotes.show', compact('handnote'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Handnote $handnote)
    {
        $handnote->load('books.versions');
        return view('admin.handnotes.edit', compact('handnote'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Handnote $handnote)
    {
        // Conditional validation: thumbnail can be a file OR a string path
        $rules = [
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'type' => 'required|in:print_copy,soft_copy',
            'order' => 'nullable|integer|min:0',
            'is_active' => 'nullable',
        ];

        // Only validate as image if it's a file upload
        if ($request->hasFile('thumbnail')) {
            $rules['thumbnail'] = 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048';
        } else {
            // If it's a string path from cropper, just validate it's a string
            $rules['thumbnail'] = 'nullable|string';
        }

        $validated = $request->validate($rules);

        // Handle checkboxes
        $validated['is_active'] = $request->has('is_active') && $request->input('is_active') == '1';
        $validated['show_hero_section'] = $request->input('show_hero_section', '0') === '1' || $request->input('show_hero_section') === 1;
        $validated['show_price_on_homepage'] = $request->has('show_price_on_homepage') && $request->input('show_price_on_homepage') == '1';
        $validated['order'] = $request->input('order', 0);

        // Handle thumbnail upload (can be file or path from cropper)
        if ($request->hasFile('thumbnail')) {
            // Delete old thumbnail if exists
            if ($handnote->thumbnail && Storage::disk('public')->exists($handnote->thumbnail)) {
                Storage::disk('public')->delete($handnote->thumbnail);
            }

            $thumbnail = $request->file('thumbnail');
            $directory = 'handnotes/thumbnails';
            if (!Storage::disk('public')->exists($directory)) {
                Storage::disk('public')->makeDirectory($directory);
            }
            $validated['thumbnail'] = $thumbnail->store($directory, 'public');
        } elseif ($request->filled('thumbnail')) {
            // Thumbnail path from cropper - delete old if different
            if ($handnote->thumbnail && $handnote->thumbnail !== $request->input('thumbnail') && Storage::disk('public')->exists($handnote->thumbnail)) {
                Storage::disk('public')->delete($handnote->thumbnail);
            }
            $validated['thumbnail'] = $request->input('thumbnail');
        } else {
            // If thumbnail is empty and not being updated, keep the existing one
            unset($validated['thumbnail']);
        }


        DB::transaction(function () use ($handnote, $validated, $request) {
            $handnote->update($validated);
            $handnote->updateSeo($request->all());

            // Handle books - delete existing and recreate
            $handnote->books()->delete();

            if ($request->has('books')) {
                $books = json_decode($request->input('books'), true);
                $bookVersionPdfs = $request->file('book_version_pdf', []);
                $bookVersionSamples = $request->file('book_version_sample', []);

                if (is_array($books)) {
                    foreach ($books as $bookIndex => $bookData) {
                        if (empty($bookData['name'])) {
                            continue; // Skip empty books
                        }

                        // Create or update book
                        $book = HandnoteBook::create([
                            'handnote_id' => $handnote->id,
                            'name' => $bookData['name'] ?? '',
                            'is_active' => isset($bookData['is_active']) && $bookData['is_active'] == '1',
                        ]);

                        // Handle versions (bangla and english)
                        $versions = ['bangla', 'english'];
                        foreach ($versions as $version) {
                            $versionData = $bookData['versions'][$version] ?? null;
                            if (!$versionData) {
                                continue; // Skip if version not provided
                            }

                            $isVersionActive = isset($versionData['is_active']) && ($versionData['is_active'] == '1' || $versionData['is_active'] === true || $versionData['is_active'] === 1);
                            $isDownloadable = $handnote->type === 'soft_copy'
                                && isset($versionData['is_downloadable'])
                                && ($versionData['is_downloadable'] === true || $versionData['is_downloadable'] === 1 || $versionData['is_downloadable'] === '1');

                            $versionRecord = [
                                'handnote_book_id' => $book->id,
                                'version' => $version,
                                'price' => $isVersionActive ? ($versionData['price'] ?? 0) : 0,
                                'is_active' => $isVersionActive,
                                'is_downloadable' => $isDownloadable,
                                'purchase_instruction' => ($handnote->type === 'soft_copy' && !empty($versionData['purchase_instruction']))
                                    ? trim((string) $versionData['purchase_instruction'])
                                    : null,
                            ];

                            // Handle PDF for version (mandatory only if soft_copy AND version is active)
                            if ($handnote->type === 'soft_copy') {
                                // Use book ID if it exists (for existing books), otherwise use index (for new books)
                                $bookIdForPdfKey = isset($bookData['id']) ? $bookData['id'] : $bookIndex;
                                $pdfKey = $bookIdForPdfKey . '_' . $version;

                                if ($isVersionActive) {
                                    // PDF is required for active versions
                                    if (isset($bookVersionPdfs[$pdfKey]) && $bookVersionPdfs[$pdfKey]) {
                                        $pdf = $bookVersionPdfs[$pdfKey];
                                        $versionRecord['pdf_path'] = HandnotePdfStore::storeUploaded($pdf);
                                    } elseif (isset($versionData['pdf_path']) && $versionData['pdf_path']) {
                                        // Keep existing PDF so previous purchasers keep their snapshot
                                        $versionRecord['pdf_path'] = $versionData['pdf_path'];
                                    } else {
                                        // PDF is mandatory for active soft_copy versions (only for new versions)
                                        if (!isset($versionData['id'])) {
                                            throw new \Exception("PDF is required for active {$version} version of book '{$bookData['name']}' when handnote type is soft_copy.");
                                        }
                                    }
                                } else {
                                    // For inactive versions, PDF is optional
                                    if (isset($bookVersionPdfs[$pdfKey]) && $bookVersionPdfs[$pdfKey]) {
                                        $pdf = $bookVersionPdfs[$pdfKey];
                                        $versionRecord['pdf_path'] = HandnotePdfStore::storeUploaded($pdf);
                                    } elseif (isset($versionData['pdf_path']) && $versionData['pdf_path']) {
                                        // Keep existing PDF even if inactive
                                        $versionRecord['pdf_path'] = $versionData['pdf_path'];
                                    }
                                }
                            }

                            // Handle sample copy upload (optional preview PDF)
                            $bookIdForSampleKey = isset($bookData['id']) ? $bookData['id'] : $bookIndex;
                            $sampleKey = $bookIdForSampleKey . '_' . $version;

                            if (isset($bookVersionSamples[$sampleKey]) && $bookVersionSamples[$sampleKey]) {
                                if (isset($versionData['sample_copy_path']) && $versionData['sample_copy_path'] && Storage::disk('public')->exists($versionData['sample_copy_path'])) {
                                    Storage::disk('public')->delete($versionData['sample_copy_path']);
                                }

                                $sample = $bookVersionSamples[$sampleKey];
                                $directory = 'handnotes/books/sample-copies';
                                if (!Storage::disk('public')->exists($directory)) {
                                    Storage::disk('public')->makeDirectory($directory);
                                }
                                $versionRecord['sample_copy_path'] = $sample->store($directory, 'public');
                            } elseif (isset($versionData['sample_copy_path']) && $versionData['sample_copy_path']) {
                                $versionRecord['sample_copy_path'] = $versionData['sample_copy_path'];
                            }

                            HandnoteBookVersion::create($versionRecord);
                        }
                    }
                }
            }
        });

        return redirect()->route('admin.handnotes.index')->with('success', 'Handnote updated successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Handnote $handnote)
    {
        // Check if handnote has books
        $booksCount = $handnote->books()->count();

        if ($booksCount > 0) {
            return redirect()->route('admin.handnotes.index')
                ->with('error', 'Cannot delete handnote. It has ' . $booksCount . ' book(s) assigned to it.');
        }

        // Delete thumbnail if exists
        if ($handnote->thumbnail && Storage::disk('public')->exists($handnote->thumbnail)) {
            Storage::disk('public')->delete($handnote->thumbnail);
        }

        $handnote->delete();

        return redirect()->route('admin.handnotes.index')->with('success', 'Handnote deleted successfully');
    }

    /**
     * Upload cropped image
     */
    public function uploadCroppedImage(Request $request)
    {
        $request->validate([
            'cropped_image' => 'required|image|mimes:jpeg,png,jpg|max:5120',
        ]);

        try {
            $directory = 'handnotes/thumbnails';
            if (!Storage::disk('public')->exists($directory)) {
                Storage::disk('public')->makeDirectory($directory);
            }
            $path = $request->file('cropped_image')->store($directory, 'public');

            return response()->json([
                'success' => true,
                'path' => $path,
                'url' => Storage::url($path),
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 500);
        }
    }
}
