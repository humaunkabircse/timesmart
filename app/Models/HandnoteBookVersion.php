<?php

namespace App\Models;

use App\Support\HandnotePdfStore;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class HandnoteBookVersion extends Model
{
    protected $fillable = [
        'handnote_book_id',
        'version',
        'price',
        'pdf_path',
        'sample_copy_path',
        'is_active',
        'is_downloadable',
        'purchase_instruction',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'is_downloadable' => 'boolean',
        'price' => 'decimal:2',
    ];

    /**
     * @var array<int, string>
     */
    protected static array $pdfPathsToCleanup = [];

    /**
     * Get the book that owns this version
     */
    public function book(): BelongsTo
    {
        return $this->belongsTo(HandnoteBook::class, 'handnote_book_id');
    }

    /**
     * Paid PDFs are private — never expose a public storage URL.
     */
    public function getPdfUrlAttribute()
    {
        return null;
    }

    /**
     * Get sample copy URL for preview
     */
    public function getSampleCopyUrlAttribute()
    {
        if (!$this->sample_copy_path) {
            return null;
        }
        return Storage::disk('public')->url($this->sample_copy_path);
    }

    /**
     * Boot method to handle file deletion
     */
    protected static function boot()
    {
        parent::boot();

        static::updating(function (self $version) {
            if ($version->isDirty('pdf_path')) {
                $oldPdfPath = $version->getOriginal('pdf_path');
                if ($oldPdfPath) {
                    self::$pdfPathsToCleanup[spl_object_id($version)] = $oldPdfPath;
                }
            }

            if ($version->isDirty('sample_copy_path') && $version->getOriginal('sample_copy_path')) {
                $oldSamplePath = $version->getOriginal('sample_copy_path');
                if ($oldSamplePath && Storage::disk('public')->exists($oldSamplePath)) {
                    Storage::disk('public')->delete($oldSamplePath);
                }
            }
        });

        static::updated(function (self $version) {
            $key = spl_object_id($version);
            if (isset(self::$pdfPathsToCleanup[$key])) {
                HandnotePdfStore::deleteIfUnreferenced(self::$pdfPathsToCleanup[$key]);
                unset(self::$pdfPathsToCleanup[$key]);
            }
        });

        static::deleting(function (self $version) {
            if ($version->sample_copy_path && Storage::disk('public')->exists($version->sample_copy_path)) {
                Storage::disk('public')->delete($version->sample_copy_path);
            }
        });

        static::deleted(function (self $version) {
            if ($version->pdf_path) {
                HandnotePdfStore::deleteIfUnreferenced($version->pdf_path);
            }
        });
    }
}
