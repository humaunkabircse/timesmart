<?php

namespace App\Support;

use App\Models\Handnote;
use App\Models\HandnoteBookVersion;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;

class HandnotePurchase
{
    /**
     * Parse a request boolean that may come from checkbox-only or hidden+checkbox forms.
     */
    public static function requestIsTruthy(Request $request, string $key): bool
    {
        if (!$request->has($key)) {
            return false;
        }

        $value = $request->input($key);

        if (is_array($value)) {
            return collect($value)->contains(fn ($v) => self::valueIsTruthy($v));
        }

        return self::valueIsTruthy($value);
    }

    public static function valueIsTruthy(mixed $value): bool
    {
        return $value === true
            || $value === 1
            || $value === '1'
            || $value === 'true'
            || $value === 'on';
    }

    /**
     * Resolve the HandnoteBookVersion referenced by a purchase line item.
     *
     * Purchases may reference deleted version/book rows after an admin re-saves
     * a handnote (books are deleted and recreated). Fall back to handnote_id +
     * book_version (+ book name when needed).
     */
    public static function resolveVersionFromItem(array $item): ?HandnoteBookVersion
    {
        $metadata = $item['metadata'] ?? [];
        $itemId = $item['item_id'] ?? $item['id'] ?? null;
        $handnoteId = isset($metadata['handnote_id']) ? (int) $metadata['handnote_id'] : null;
        $bookVersion = $metadata['book_version'] ?? null;
        $bookName = $metadata['book_name'] ?? null;

        $lookupIds = array_values(array_unique(array_filter([
            $metadata['version_id'] ?? null,
            $itemId,
        ], fn ($id) => $id !== null && $id !== '')));

        foreach ($lookupIds as $id) {
            $version = HandnoteBookVersion::with('book')->find($id);
            if ($version && self::versionMatchesPurchaseContext($version, $handnoteId, $bookVersion)) {
                return $version;
            }
        }

        $bookId = $metadata['book_id'] ?? null;
        if ($bookId && $bookVersion) {
            $version = HandnoteBookVersion::with('book')
                ->where('handnote_book_id', $bookId)
                ->where('version', $bookVersion)
                ->first();

            if ($version && self::versionMatchesPurchaseContext($version, $handnoteId, $bookVersion)) {
                return $version;
            }
        }

        if ($handnoteId && $bookVersion) {
            return self::resolveByHandnoteContext($handnoteId, $bookVersion, $bookName);
        }

        return null;
    }

    /**
     * Live download permission from the resolved version (admin can toggle anytime).
     */
    public static function isDownloadableForItem(array $item): bool
    {
        if (!self::isSoftCopyItem($item)) {
            return false;
        }

        $version = self::resolveVersionFromItem($item);

        return (bool) ($version?->is_downloadable ?? false);
    }

    /**
     * Instruction snapshotted at purchase — never read live from the version row.
     */
    public static function purchaseInstructionFromItem(array $item): ?string
    {
        $instruction = $item['metadata']['purchase_instruction'] ?? null;

        if (!is_string($instruction)) {
            return null;
        }

        $instruction = trim($instruction);

        return $instruction !== '' ? $instruction : null;
    }

    /**
     * Canonical version id for student PDF view/download links.
     */
    public static function versionIdFromItem(array $item): mixed
    {
        $resolved = self::resolveVersionFromItem($item);
        if ($resolved) {
            return $resolved->id;
        }

        $metadata = $item['metadata'] ?? [];

        return $metadata['version_id'] ?? $item['item_id'] ?? $item['id'] ?? null;
    }

    /**
     * Enrich purchase metadata from the live book version row.
     */
    public static function enrichMetadata(int $versionId, array $metadata): array
    {
        $version = HandnoteBookVersion::with('book.handnote')->find($versionId);

        if (!$version) {
            return $metadata;
        }

        $metadata['version_id'] = $version->id;
        $metadata['book_id'] = $metadata['book_id'] ?? $version->handnote_book_id;
        $metadata['book_version'] = $metadata['book_version'] ?? $version->version;
        $metadata['purchase_instruction'] = $version->purchase_instruction;

        if ($version->book?->handnote) {
            $metadata['handnote_id'] = $metadata['handnote_id'] ?? $version->book->handnote->id;
            $metadata['handnote_title'] = $metadata['handnote_title'] ?? $version->book->handnote->title;
            $metadata['book_type'] = $metadata['book_type'] ?? $version->book->handnote->type;
        }

        unset($metadata['pdf_url']);

        return $metadata;
    }

    /**
     * Enrich handnote line items before persisting a purchase.
     *
     * @param  array<int, array<string, mixed>>  $items
     * @return array<int, array<string, mixed>>
     */
    public static function enrichItemsMetadata(array $items): array
    {
        foreach ($items as &$item) {
            $itemType = $item['item_type'] ?? $item['type'] ?? null;
            $metadata = $item['metadata'] ?? [];

            if (!in_array($itemType, ['handnote-book', 'soft-copy-handnote'], true)) {
                continue;
            }

            if (!self::itemLooksLikeSoftCopy($item)) {
                continue;
            }

            $versionId = (int) ($metadata['version_id'] ?? $item['item_id'] ?? $item['id'] ?? 0);
            if ($versionId <= 0) {
                continue;
            }

            $item['metadata'] = self::enrichMetadata($versionId, $metadata);
        }

        unset($item);

        return self::snapshotItemsPdfs($items);
    }

    /**
     * Snapshot the live version PDF path onto each soft-copy line. No per-user copy.
     *
     * @param  array<int, array<string, mixed>>  $items
     * @return array<int, array<string, mixed>>
     */
    public static function snapshotItemsPdfs(array $items): array
    {
        foreach ($items as &$item) {
            if (!self::isSoftCopyItem($item)) {
                continue;
            }

            $item = self::snapshotPdfOnItem($item);
        }

        unset($item);

        return $items;
    }

    /**
     * Freeze the PDF sold on this line so later admin replacements cannot change it.
     *
     * @param  array<string, mixed>  $item
     * @return array<string, mixed>
     */
    public static function snapshotPdfOnItem(array $item): array
    {
        $metadata = $item['metadata'] ?? [];

        $version = self::resolveVersionFromItem($item);
        $livePath = $version?->pdf_path;

        if ($livePath) {
            $metadata['pdf_path'] = $livePath;
            $metadata['original_pdf_path'] = $livePath;
        } elseif (empty($metadata['pdf_path']) && !empty($metadata['pdf_url'])) {
            $fromUrl = HandnotePdfStore::parsePathFromUrl($metadata['pdf_url']);
            if ($fromUrl) {
                $metadata['pdf_path'] = $fromUrl;
                $metadata['original_pdf_path'] = $fromUrl;
            }
        }

        unset($metadata['pdf_url']);
        $item['metadata'] = $metadata;

        return $item;
    }

    /**
     * Path snapshotted at purchase time. Does not fall back to the live version PDF.
     */
    public static function snapshotPathFromItem(array $item): ?string
    {
        $metadata = $item['metadata'] ?? [];

        if (!empty($metadata['pdf_path']) && is_string($metadata['pdf_path'])) {
            return $metadata['pdf_path'];
        }

        if (!empty($metadata['original_pdf_path']) && is_string($metadata['original_pdf_path'])) {
            return $metadata['original_pdf_path'];
        }

        if (!empty($metadata['pdf_url'])) {
            return HandnotePdfStore::parsePathFromUrl($metadata['pdf_url']);
        }

        return null;
    }

    /**
     * Resolve a stored PDF that still exists (private disk first, then legacy public).
     * Never uses the live HandnoteBookVersion.pdf_path — that would give old buyers a new file.
     */
    public static function resolveStoredPdfPath(array $item): ?string
    {
        $metadata = $item['metadata'] ?? [];
        $candidates = array_values(array_unique(array_filter([
            $metadata['pdf_path'] ?? null,
            $metadata['original_pdf_path'] ?? null,
            HandnotePdfStore::parsePathFromUrl($metadata['pdf_url'] ?? null),
        ])));

        foreach ($candidates as $path) {
            if (is_string($path) && HandnotePdfStore::exists($path)) {
                return $path;
            }
        }

        return null;
    }

    /**
     * Id stored on the purchase line — use for Read/Download URLs, not the live version row.
     */
    public static function purchaseLineIdFromItem(array $item): mixed
    {
        $metadata = $item['metadata'] ?? [];

        return $metadata['version_id'] ?? $item['item_id'] ?? $item['id'] ?? null;
    }

    public static function itemMatchesId(array $item, mixed $itemId): bool
    {
        $currentItemId = $item['item_id'] ?? $item['id'] ?? null;
        $metadataVersionId = $item['metadata']['version_id'] ?? null;

        return ($currentItemId !== null && $currentItemId == $itemId)
            || ($metadataVersionId !== null && $metadataVersionId == $itemId);
    }

    /**
     * @param  array<int, array<string, mixed>>  $items
     * @return array<string, mixed>|null
     */
    public static function findMatchingSoftCopyItem(array $items, mixed $itemId): ?array
    {
        if ($itemId === null || $itemId === '') {
            return null;
        }

        $softCopyItems = [];

        foreach ($items as $item) {
            if (!self::isSoftCopyItem($item)) {
                continue;
            }

            if (self::itemMatchesId($item, $itemId)) {
                return $item;
            }

            $softCopyItems[] = $item;
        }

        $liveVersion = HandnoteBookVersion::with('book')->find($itemId);
        if (!$liveVersion) {
            return null;
        }

        $candidates = array_values(array_filter(
            $softCopyItems,
            fn (array $item) => self::lineMatchesLiveVersion($item, $liveVersion)
        ));

        return count($candidates) === 1 ? $candidates[0] : null;
    }

    public static function libraryGroupKey(array $item, string $bookType, int $purchaseId): string
    {
        $metadata = $item['metadata'] ?? [];
        $handnoteId = $metadata['handnote_id'] ?? ($item['item_id'] ?? $item['id'] ?? 'unknown');
        $bookVersion = $metadata['book_version'] ?? 'english';

        if ($bookType === 'soft_copy') {
            $snapshot = self::snapshotPathFromItem($item) ?? 'unknown';

            return $purchaseId . '_' . ($handnoteId ?? 'unknown') . '_' . $bookVersion . '_' . $snapshot;
        }

        $bookId = self::purchaseLineIdFromItem($item) ?? self::versionIdFromItem($item) ?? 'unknown';

        return $purchaseId . '_' . ($handnoteId ?? 'unknown') . '_' . $bookId . '_' . $bookType . '_' . $bookVersion;
    }

    private static function lineMatchesLiveVersion(array $item, HandnoteBookVersion $liveVersion): bool
    {
        $metadata = $item['metadata'] ?? [];
        $handnoteId = isset($metadata['handnote_id']) ? (int) $metadata['handnote_id'] : null;
        $bookVersion = $metadata['book_version'] ?? null;

        if ($bookVersion && $liveVersion->version !== $bookVersion) {
            return false;
        }

        if ($handnoteId) {
            $liveVersion->loadMissing('book');

            return (int) ($liveVersion->book?->handnote_id ?? 0) === $handnoteId;
        }

        return true;
    }

    public static function isSoftCopyItem(array $item): bool
    {
        $metadata = $item['metadata'] ?? [];
        $itemType = $item['item_type'] ?? $item['type'] ?? null;
        $bookType = $metadata['book_type'] ?? null;

        if (!$bookType) {
            if ($itemType === 'soft-copy-handnote') {
                $bookType = 'soft_copy';
            } elseif ($itemType === 'print-copy-handnote') {
                $bookType = 'print_copy';
            } elseif ($itemType === 'handnote-book' && !empty($metadata['handnote_id'])) {
                $bookType = Handnote::whereKey($metadata['handnote_id'])->value('type');
            }
        }

        return $bookType === 'soft_copy';
    }

    private static function itemLooksLikeSoftCopy(array $item): bool
    {
        $metadata = $item['metadata'] ?? [];
        if (($metadata['book_type'] ?? null) === 'soft_copy') {
            return true;
        }

        if (($item['item_type'] ?? $item['type'] ?? null) === 'soft-copy-handnote') {
            return true;
        }

        if (!empty($metadata['handnote_id'])) {
            return Handnote::whereKey($metadata['handnote_id'])->value('type') === 'soft_copy';
        }

        return false;
    }

    private static function versionMatchesPurchaseContext(
        HandnoteBookVersion $version,
        ?int $handnoteId,
        ?string $bookVersion,
    ): bool {
        if ($bookVersion && $version->version !== $bookVersion) {
            return false;
        }

        if ($handnoteId) {
            $version->loadMissing('book');

            return (int) ($version->book?->handnote_id ?? 0) === $handnoteId;
        }

        return true;
    }

    private static function resolveByHandnoteContext(
        int $handnoteId,
        string $bookVersion,
        ?string $bookName,
    ): ?HandnoteBookVersion {
        /** @var Collection<int, HandnoteBookVersion> $candidates */
        $candidates = HandnoteBookVersion::query()
            ->with('book')
            ->where('version', $bookVersion)
            ->whereHas('book', fn ($query) => $query->where('handnote_id', $handnoteId))
            ->get();

        if ($candidates->isEmpty()) {
            return null;
        }

        if ($candidates->count() === 1) {
            return $candidates->first();
        }

        if ($bookName) {
            $baseName = trim((string) preg_replace('/\s*\([^)]+\)\s*$/', '', $bookName));

            $matched = $candidates->first(function (HandnoteBookVersion $version) use ($bookName, $baseName) {
                $name = (string) ($version->book?->name ?? '');

                return $name === $bookName
                    || $name === $baseName
                    || ($baseName !== '' && str_starts_with($bookName, $name))
                    || ($name !== '' && str_starts_with($name, $baseName));
            });

            if ($matched) {
                return $matched;
            }
        }

        return $candidates->first();
    }
}
