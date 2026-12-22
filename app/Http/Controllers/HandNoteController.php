<?php

namespace App\Http\Controllers;

use App\Models\Handnote;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;

class HandnoteController extends Controller
{
    public function index()
    {
        $handnotes = Handnote::where('is_active', true)
            ->with(['activeBooks.activeVersions'])
            ->orderBy('order', 'asc')
            ->orderBy('created_at', 'desc')
            ->get()
            ->map(function ($handnote) {
                // Calculate price range from book versions
                $prices = collect();
                foreach ($handnote->activeBooks as $book) {
                    foreach ($book->activeVersions as $version) {
                        if ($version->price > 0) {
                            $prices->push($version->price);
                        }
                    }
                }

                $minPrice = $prices->isNotEmpty() ? $prices->min() : 0;
                $maxPrice = $prices->isNotEmpty() ? $prices->max() : 0;

                return [
                    'id' => $handnote->id,
                    'title' => $handnote->title,
                    'slug' => $handnote->slug,
                    'thumbnail' => $handnote->thumbnail ? Storage::url($handnote->thumbnail) : null,
                    'minPrice' => $minPrice,
                    'maxPrice' => $maxPrice,
                    'booksCount' => $handnote->activeBooks->count(),
                    'order' => $handnote->order ?? 0,
                ];
            });

        return Inertia::render('Handnotes', [
            'handnotes' => $handnotes->toArray(),
        ]);
    }

    public function show($id)
    {
        $handnote = Handnote::where('id', $id)
            ->where('is_active', true)
            ->with(['activeBooks.activeVersions', 'activeBooks.subject'])
            ->firstOrFail();

        $books = [];

        // Get the handnote type (print_copy or soft_copy) as default
        $handnoteType = $handnote->type ?? 'print_copy';

        // Group books by type, then by book, then by version
        foreach ($handnote->activeBooks as $book) {
            // Check if book has a type attribute (for backward compatibility)
            // If not, use handnote type
            $bookType = isset($book->type) ? $book->type : $handnoteType;

            if (!isset($books[$bookType])) {
                $books[$bookType] = [];
            }

            $bookName = $book->subject
                ? ($book->subject->code . ' - ' . $book->subject->name)
                : ($book->name ?? 'Untitled Book');

            // Create book entry with versions
            $bookEntry = [
                'id' => $book->id,
                'name' => $bookName,
                'versions' => []
            ];

            foreach ($book->activeVersions as $version) {
                $versionKey = $version->version; // bangla or english

                // Only add if version is active and has a price
                if ($version->is_active) {
                    $bookEntry['versions'][$versionKey] = [
                        'id' => $version->id, // Use version ID for cart operations
                        'type' => $bookType,
                        'version' => $versionKey,
                        'price' => (float) $version->price,
                        'sample_copy_url' => $version->sample_copy_path ? Storage::url($version->sample_copy_path) : null,
                    ];
                }
            }

            // Only add book if it has active versions
            if (!empty($bookEntry['versions'])) {
                $books[$bookType][] = $bookEntry;
            }
        }

        // Calculate price range from versions
        $prices = collect();
        foreach ($handnote->activeBooks as $book) {
            foreach ($book->activeVersions as $version) {
                if ($version->price > 0) {
                    $prices->push($version->price);
                }
            }
        }

        $minPrice = $prices->isNotEmpty() ? $prices->min() : 0;
        $maxPrice = $prices->isNotEmpty() ? $prices->max() : 0;

        $formattedHandnote = [
            'id' => $handnote->id,
            'title' => $handnote->title,
            'slug' => $handnote->slug,
            'thumbnail' => $handnote->thumbnail ? Storage::url($handnote->thumbnail) : null,
            'minPrice' => $minPrice,
            'maxPrice' => $maxPrice,
            'books' => $books,
            'show_hero_section' => $handnote->show_hero_section ?? true, // Default to true if not set
        ];

        return Inertia::render('HandnoteDetails', [
            'handnote' => $formattedHandnote,
        ]);
    }
}
