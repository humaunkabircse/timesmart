<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class VideoLectureSubject extends Model
{
    protected $fillable = [
        'video_lecture_id',
        'subject_id',
        'sample_youtube_url',
        'order',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'order' => 'integer',
    ];

    protected static function boot()
    {
        parent::boot();

        static::deleting(function (VideoLectureSubject $lectureSubject) {
            $lectureSubject->versions()->delete();
        });
    }

    public function videoLecture(): BelongsTo
    {
        return $this->belongsTo(VideoLecture::class);
    }

    public function subject(): BelongsTo
    {
        return $this->belongsTo(Subject::class);
    }

    public function versions(): HasMany
    {
        return $this->hasMany(VideoLectureVersion::class);
    }

    public function activeVersions(): HasMany
    {
        return $this->hasMany(VideoLectureVersion::class)->where('is_active', true);
    }

    public function ongoingVersion(): HasOne
    {
        return $this->hasOne(VideoLectureVersion::class)->where('version_type', 'ongoing');
    }

    public function completedVersion(): HasOne
    {
        return $this->hasOne(VideoLectureVersion::class)->where('version_type', 'completed');
    }
}
