<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Page extends Model
{
    protected $fillable = [
        'title',
        'slug',
        'content',
        'meta_title',
        'meta_description',
        'order',
        'is_active',
        'show_in_footer',
        'page_type',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'show_in_footer' => 'boolean',
        'order' => 'integer',
    ];

    /**
     * Boot the model.
     */
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($page) {
            if (empty($page->slug)) {
                $page->slug = Str::slug($page->title);
            }
        });

        static::updating(function ($page) {
            if ($page->isDirty('title') && empty($page->slug)) {
                $page->slug = Str::slug($page->title);
            }
        });
    }

    /**
     * Get active pages ordered by order
     */
    public static function getActive()
    {
        return static::where('is_active', true)
            ->orderBy('order')
            ->get();
    }

    /**
     * Get footer pages - fixed pages first, then dynamic pages
     */
    public static function getFooterPages()
    {
        return static::where('is_active', true)
            ->where('show_in_footer', true)
            ->orderByRaw("CASE WHEN page_type = 'fixed' THEN 0 ELSE 1 END")
            ->orderBy('order')
            ->get();
    }

    /**
     * Get fixed pages
     */
    public static function getFixedPages()
    {
        return static::where('page_type', 'fixed')->get();
    }

    /**
     * Get dynamic pages
     */
    public static function getDynamicPages()
    {
        return static::where('page_type', 'dynamic')->get();
    }

    /**
     * Check if page is fixed
     */
    public function isFixed()
    {
        return $this->page_type === 'fixed';
    }

    /**
     * Check if page is dynamic
     */
    public function isDynamic()
    {
        return $this->page_type === 'dynamic';
    }
}
