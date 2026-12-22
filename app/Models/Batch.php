<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Batch extends Model
{
    protected $fillable = [
        'course_id',
        'name',
        'description',
        'admin_open_date',
        'admin_closing_date',
        'class_start_date',
        'class_end_date',
        'max_students',
        'current_students',
        'order',
        'is_active',
    ];

    protected $casts = [
        'admin_open_date' => 'date',
        'admin_closing_date' => 'date',
        'class_start_date' => 'date',
        'class_end_date' => 'date',
        'is_active' => 'boolean',
    ];

    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class);
    }

    public function enrollments(): HasMany
    {
        return $this->hasMany(Enrollment::class);
    }

    public function subjects(): BelongsToMany
    {
        return $this->belongsToMany(Subject::class, 'batch_subjects')
            ->withPivot(['id', 'image', 'price', 'order', 'is_active'])
            ->withTimestamps()
            ->orderByPivot('order');
    }

    public function activeSubjects(): BelongsToMany
    {
        return $this->belongsToMany(Subject::class, 'batch_subjects')
            ->wherePivot('is_active', true)
            ->withPivot(['id', 'image', 'price', 'order', 'is_active'])
            ->withTimestamps()
            ->orderByPivot('order');
    }

    public function subjectMaterials(): HasMany
    {
        return $this->hasMany(BatchSubjectMaterial::class)->orderBy('order');
    }

    public function classRoutines(): HasMany
    {
        return $this->hasMany(ClassRoutine::class)->orderBy('class_date')->orderBy('start_time');
    }

    public function videos(): HasMany
    {
        return $this->hasMany(BatchVideo::class)->orderBy('order');
    }

    public function activeVideos(): HasMany
    {
        return $this->hasMany(BatchVideo::class)->where('is_active', true)->orderBy('order');
    }

    public function routineSettings(): HasMany
    {
        return $this->hasMany(BatchRoutineSetting::class);
    }
}
