<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class VideoLectureVersion extends Model
{
    protected $fillable = [
        'video_lecture_subject_id',
        'version_type',
        'drive_link',
        'price',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'price' => 'decimal:2',
    ];

    public function lectureSubject(): BelongsTo
    {
        return $this->belongsTo(VideoLectureSubject::class, 'video_lecture_subject_id');
    }

    public function getVersionLabelAttribute(): string
    {
        return $this->version_type === 'ongoing' ? 'Ongoing' : 'Completed';
    }
}
