<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ClassRoutine extends Model
{
    protected $fillable = [
        'batch_id',
        'subject_id',
        'class_date',
        'start_time',
        'end_time',
        'class_link',
        'video_link',
        'instructions',
        'status',
        'cancellation_reason',
    ];

    protected $casts = [
        'class_date' => 'date',
    ];

    public function batch(): BelongsTo
    {
        return $this->belongsTo(Batch::class);
    }

    public function subject(): BelongsTo
    {
        return $this->belongsTo(Subject::class);
    }
}
