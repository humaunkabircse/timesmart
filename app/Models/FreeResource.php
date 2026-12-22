<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class FreeResource extends Model
{
    protected $fillable = [
        'title',
        'description',
        'thumbnail_image',
        'is_active',
        'show_description_on_details_page',
        'is_downloadable',
        'order',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'show_description_on_details_page' => 'boolean',
        'is_downloadable' => 'boolean',
        'order' => 'integer',
    ];

    /**
     * Get thumbnail URL
     */
    public function getThumbnailUrlAttribute()
    {
        if ($this->thumbnail_image) {
            return Storage::url($this->thumbnail_image);
        }

        return null;
    }

    /**
     * Get short description for homepage cards
     */
    public function getShortDescriptionAttribute()
    {
        if (!$this->description) {
            return null;
        }

        return Str::limit(strip_tags($this->description), 150);
    }

    /**
     * Boot method to handle file deletion
     */
    protected static function boot()
    {
        parent::boot();

        static::deleting(function ($resource) {
            // Delete thumbnail image when resource is deleted
            if ($resource->thumbnail_image && Storage::disk('public')->exists($resource->thumbnail_image)) {
                Storage::disk('public')->delete($resource->thumbnail_image);
            }
        });
    }

    /**
     * Get resource items for this free resource
     */
    public function items()
    {
        return $this->hasMany(FreeResourceItem::class)->orderBy('order');
    }

    /**
     * Get active resource items for this free resource
     */
    public function activeItems()
    {
        return $this->hasMany(FreeResourceItem::class)->where('is_active', true)->orderBy('order');
    }
}
