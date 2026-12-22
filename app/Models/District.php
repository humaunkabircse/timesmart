<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class District extends Model
{
    protected $fillable = [
        'division_id',
        'name',
        'bn_name',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    /**
     * Get the division this district belongs to
     */
    public function division(): BelongsTo
    {
        return $this->belongsTo(Division::class);
    }

    /**
     * Get the upazillas for this district
     */
    public function upazillas(): HasMany
    {
        return $this->hasMany(Upazilla::class)->orderBy('name');
    }

    /**
     * Get the thanas for this district
     */
    public function thanas(): HasMany
    {
        return $this->hasMany(Thana::class)->orderBy('name');
    }

    /**
     * Scope for active districts
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope for ordered districts
     */
    public function scopeOrdered($query)
    {
        return $query->orderBy('name');
    }
}

