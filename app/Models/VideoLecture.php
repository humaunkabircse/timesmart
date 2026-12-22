<?php

namespace App\Models;

use App\Traits\Seoable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class VideoLecture extends Model
{
    use Seoable;

    protected $fillable = [
        'title',
        'slug',
        'description',
        'features',
        'thumbnail',
        'order',
        'is_active',
        'show_hero_section',
        'show_price_on_homepage',
        'button_text',
    ];

    protected $casts = [
        'features' => 'array',
        'is_active' => 'boolean',
        'show_hero_section' => 'boolean',
        'show_price_on_homepage' => 'boolean',
        'order' => 'integer',
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function (VideoLecture $lecture) {
            if (empty($lecture->slug)) {
                $lecture->slug = Str::slug($lecture->title);
            }
        });

        static::updating(function (VideoLecture $lecture) {
            if ($lecture->isDirty('title') && empty($lecture->slug)) {
                $lecture->slug = Str::slug($lecture->title);
            }
        });

        static::deleting(function (VideoLecture $lecture) {
            if ($lecture->thumbnail && Storage::disk('public')->exists($lecture->thumbnail)) {
                Storage::disk('public')->delete($lecture->thumbnail);
            }
            $lecture->lectureSubjects()->delete();
        });
    }

    public function lectureSubjects(): HasMany
    {
        return $this->hasMany(VideoLectureSubject::class)->orderBy('order');
    }

    public function activeLectureSubjects(): HasMany
    {
        return $this->hasMany(VideoLectureSubject::class)
            ->where('is_active', true)
            ->orderBy('order');
    }

    public function getThumbnailUrlAttribute(): ?string
    {
        if (!$this->thumbnail) {
            return null;
        }

        return Storage::url($this->thumbnail);
    }
}
