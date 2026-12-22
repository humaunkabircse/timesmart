<?php

namespace App\Support;

use App\Models\HandnoteBookVersion;
use App\Models\PurchaseItemBook;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class HandnotePdfStore
{
    public const DISK = 'local';

    public const LEGACY_DISK = 'public';

    public const DIRECTORY = 'handnotes/books/pdfs';

    /**
     * Store a newly uploaded paid PDF on the private disk.
     */
    public static function storeUploaded(UploadedFile $file): string
    {
        $directory = self::DIRECTORY;

        if (!Storage::disk(self::DISK)->exists($directory)) {
            Storage::disk(self::DISK)->makeDirectory($directory);
        }

        return $file->store($directory, self::DISK);
    }

    public static function exists(?string $path): bool
    {
        if (!$path) {
            return false;
        }

        return Storage::disk(self::DISK)->exists($path)
            || Storage::disk(self::LEGACY_DISK)->exists($path);
    }

    public static function diskFor(?string $path): ?string
    {
        if (!$path) {
            return null;
        }

        if (Storage::disk(self::DISK)->exists($path)) {
            return self::DISK;
        }

        if (Storage::disk(self::LEGACY_DISK)->exists($path)) {
            return self::LEGACY_DISK;
        }

        return null;
    }

    public static function absolutePath(?string $path): ?string
    {
        $disk = self::diskFor($path);

        return $disk ? Storage::disk($disk)->path($path) : null;
    }

    public static function get(?string $path): ?string
    {
        $disk = self::diskFor($path);

        return $disk ? Storage::disk($disk)->get($path) : null;
    }

    public static function download(string $path, string $fileName): StreamedResponse
    {
        $disk = self::diskFor($path);

        if (!$disk) {
            abort(404, 'PDF file not found');
        }

        return Storage::disk($disk)->download($path, $fileName);
    }

    public static function inlineResponse(string $path, ?string $fileName = null): BinaryFileResponse
    {
        $absolute = self::absolutePath($path);

        if (!$absolute) {
            abort(404, 'PDF file not found');
        }

        $fileName = $fileName ?: basename($path);

        return response()->file($absolute, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'inline; filename="' . $fileName . '"',
            'Accept-Ranges' => 'bytes',
            'X-Content-Type-Options' => 'nosniff',
            'X-Frame-Options' => 'SAMEORIGIN',
            'X-Download-Options' => 'noopen',
            'Cache-Control' => 'no-cache, no-store, must-revalidate, private',
            'Pragma' => 'no-cache',
            'Expires' => '0',
        ]);
    }

    public static function parsePathFromUrl(?string $url): ?string
    {
        if (!$url) {
            return null;
        }

        $path = parse_url($url, PHP_URL_PATH);
        $storagePath = ltrim(str_replace('/storage/', '', (string) $path), '/');

        return $storagePath !== '' ? $storagePath : null;
    }

    /**
     * True when a version row or a purchase still points at this PDF.
     */
    public static function isReferenced(string $path): bool
    {
        if (HandnoteBookVersion::where('pdf_path', $path)->exists()) {
            return true;
        }

        if (PurchaseItemBook::query()->where('pdf_url', 'like', '%' . $path . '%')->exists()) {
            return true;
        }

        $jsonEscapedPath = str_replace('/', '\\/', $path);

        foreach (DB::table('purchases')->whereNotNull('items')->pluck('items') as $json) {
            $haystack = is_string($json) ? $json : json_encode($json);
            if (!is_string($haystack)) {
                continue;
            }

            if (str_contains($haystack, $path) || str_contains($haystack, $jsonEscapedPath)) {
                return true;
            }
        }

        return false;
    }

    public static function deleteIfUnreferenced(?string $path): void
    {
        if (!$path || self::isReferenced($path)) {
            return;
        }

        $disk = self::diskFor($path);

        if ($disk) {
            Storage::disk($disk)->delete($path);
        }
    }

    /**
     * Copy a public-disk PDF onto the private disk (leaves the public file in place).
     */
    public static function copyPublicToPrivate(string $path): bool
    {
        if (Storage::disk(self::DISK)->exists($path)) {
            return true;
        }

        if (!Storage::disk(self::LEGACY_DISK)->exists($path)) {
            return false;
        }

        Storage::disk(self::DISK)->put($path, Storage::disk(self::LEGACY_DISK)->get($path));

        return true;
    }

    /**
     * Move a public-disk PDF onto the private disk and delete the public copy.
     */
    public static function movePublicToPrivate(string $path): bool
    {
        if (!self::copyPublicToPrivate($path)) {
            return Storage::disk(self::DISK)->exists($path);
        }

        if (Storage::disk(self::LEGACY_DISK)->exists($path)) {
            Storage::disk(self::LEGACY_DISK)->delete($path);
        }

        return true;
    }

    public static function isPerUserPurchaseCopy(string $path): bool
    {
        return str_starts_with($path, 'purchases/handnotes/');
    }

    public static function isMasterPaidPdf(string $path): bool
    {
        return str_starts_with($path, 'handnotes/books/')
            && !str_contains($path, 'sample-copies');
    }
}
