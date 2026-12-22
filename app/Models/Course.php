<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use App\Traits\Seoable;

class Course extends Model
{
    use Seoable;

    protected $fillable = [
        'title',
        'slug',
        'description',
        'tag',
        'tag_color',
        'course_curriculum',
        'features',
        'what_you_will_learn',
        'duration',
        'type',
        'image',
        'is_active',
        'show_hero_section',
        'order',
        'button_text',
        'students',
        'show_price',
    ];

    protected $casts = [
        'course_curriculum' => 'array',
        'features' => 'array',
        'what_you_will_learn' => 'array',
        'is_active' => 'boolean',
        'show_hero_section' => 'boolean',
        'show_price' => 'boolean',
    ];

    public function enrollments(): HasMany
    {
        return $this->hasMany(Enrollment::class);
    }

    public function batches(): HasMany
    {
        return $this->hasMany(Batch::class)->orderBy('order');
    }

    public function activeBatches(): HasMany
    {
        return $this->hasMany(Batch::class)->where('is_active', true)->orderBy('order');
    }

    public function isWithSubjects(): bool
    {
        return $this->type === 'with_subjects';
    }

    public function isWithoutSubjects(): bool
    {
        return $this->type === 'without_subjects';
    }

}
