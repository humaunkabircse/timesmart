<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class FreeResourceItem extends Model
{
    protected $fillable = [
        'free_resource_id',
        'item_type',
        'title',
        'description',
        'file_path',
        'resource_link',
        'thumbnail_image',
        'order',
        'is_active',
        'is_downloadable',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'is_downloadable' => 'boolean',
        'order' => 'integer',
    ];

    /**
     * Get the free resource that owns this item
     */
    public function freeResource()
    {
        return $this->belongsTo(FreeResource::class);
    }

    /**
     * Get file URL for uploaded resources
     */
    public function getFileUrlAttribute()
    {
        if (!$this->file_path) {
            return null;
        }
        
        return Storage::disk('public')->url($this->file_path);
    }

    /**
     * Get thumbnail URL
     */
    public function getThumbnailUrlAttribute()
    {
        if ($this->thumbnail_image) {
            return Storage::disk('public')->url($this->thumbnail_image);
        }
        
        return null;
    }

    /**
     * Boot method to handle file deletion
     */
    protected static function boot()
    {
        parent::boot();

        static::deleting(function ($item) {
            // Delete associated file when item is deleted
            if ($item->file_path && Storage::disk('public')->exists($item->file_path)) {
                Storage::disk('public')->delete($item->file_path);
            }
            
            // Delete thumbnail image when item is deleted
            if ($item->thumbnail_image && Storage::disk('public')->exists($item->thumbnail_image)) {
                Storage::disk('public')->delete($item->thumbnail_image);
            }
        });
    }
}
