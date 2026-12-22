<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class HandnoteBook extends Model
{
    protected $fillable = [
        'handnote_id',
        'subject_id',
        'name',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    /**
     * Get the subject associated with this book
     */
    public function subject(): BelongsTo
    {
        return $this->belongsTo(Subject::class);
    }

    /**
     * Boot the model
     */
    protected static function boot()
    {
        parent::boot();

        static::deleting(function ($book) {
            // Delete all versions (which will trigger PDF deletion via HandnoteBookVersion boot method)
            $book->versions()->delete();
        });
    }

    /**
     * Get the handnote that owns this book
     */
    public function handnote(): BelongsTo
    {
        return $this->belongsTo(Handnote::class);
    }

    /**
     * Get all versions for this book
     */
    public function versions()
    {
        return $this->hasMany(HandnoteBookVersion::class)->orderBy('version');
    }

    /**
     * Get active versions for this book
     */
    public function activeVersions()
    {
        return $this->hasMany(HandnoteBookVersion::class)->where('is_active', true)->orderBy('version');
    }

    /**
     * Get Bangla version
     */
    public function banglaVersion()
    {
        return $this->hasOne(HandnoteBookVersion::class)->where('version', 'bangla');
    }

    /**
     * Get English version
     */
    public function englishVersion()
    {
        return $this->hasOne(HandnoteBookVersion::class)->where('version', 'english');
    }
}
