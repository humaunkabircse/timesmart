<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Traits\Seoable;

class Subject extends Model
{
    use Seoable;

    protected $fillable = [
        'code',
        'batch_id',
        'name',
        'description',
        'image',
        'price',
        'order',
        'is_active',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'is_active' => 'boolean',
    ];

    public function batches(): BelongsToMany
    {
        return $this->belongsToMany(Batch::class, 'batch_subjects')
            ->withPivot(['id', 'image', 'price', 'order', 'is_active'])
            ->withTimestamps();
    }

    public function batch(): BelongsTo
    {
        return $this->belongsTo(Batch::class);
    }

    public function materials(): HasMany
    {
        return $this->hasMany(BatchSubjectMaterial::class)->orderBy('order');
    }

    public function activeMaterials(): HasMany
    {
        return $this->hasMany(BatchSubjectMaterial::class)->where('is_active', true)->orderBy('order');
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

    public function enrollmentSubjects(): HasMany
    {
        return $this->hasMany(EnrollmentSubject::class);
    }

    public function questionBankQuestions(): HasMany
    {
        return $this->hasMany(QuestionBankQuestion::class, 'subject_id');
    }
}
