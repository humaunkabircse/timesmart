<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Division extends Model
{
    protected $fillable = [
        'name',
        'bn_name',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    /**
     * Get the districts for this division
     */
    public function districts(): HasMany
    {
        return $this->hasMany(District::class)->orderBy('name');
    }

    /**
     * Scope for active divisions
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope for ordered divisions
     */
    public function scopeOrdered($query)
    {
        return $query->orderBy('name');
    }
}



