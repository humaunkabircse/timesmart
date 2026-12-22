<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use App\Traits\Seoable;

class Handnote extends Model
{
    use Seoable;

    protected $fillable = [
        'title',
        'slug',
        'description',
        'thumbnail',
        'type',
        'order',
        'is_active',
        'show_hero_section',
        'show_price_on_homepage',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'order' => 'integer',
        'show_hero_section' => 'boolean',
        'show_price_on_homepage' => 'boolean',
    ];

    /**
     * Boot the model
     */
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($handnote) {
            if (empty($handnote->slug)) {
                $handnote->slug = Str::slug($handnote->title);
            }
        });

        static::updating(function ($handnote) {
            if ($handnote->isDirty('title') && empty($handnote->slug)) {
                $handnote->slug = Str::slug($handnote->title);
            }
        });

        static::deleting(function ($handnote) {
            // Delete thumbnail if exists
            if ($handnote->thumbnail && Storage::disk('public')->exists($handnote->thumbnail)) {
                Storage::disk('public')->delete($handnote->thumbnail);
            }
            // Delete all books (which will trigger their PDF deletion)
            $handnote->books()->delete();
        });
    }

    /**
     * Get all books for this handnote
     */
    public function books(): HasMany
    {
        return $this->hasMany(HandnoteBook::class)->orderBy('name');
    }

    /**
     * Get active books for this handnote
     */
    public function activeBooks(): HasMany
    {
        return $this->hasMany(HandnoteBook::class)->where('is_active', true)->orderBy('name');
    }

    /**
     * Get thumbnail URL
     */
    public function getThumbnailUrlAttribute()
    {
        if (!$this->thumbnail) {
            return null;
        }
        return Storage::url($this->thumbnail);
    }
}
