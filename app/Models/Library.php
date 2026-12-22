<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Library extends Model
{
    protected $fillable = [
        'name',
        'contact',
        'location_address',
        'district_id',
        'thana_id',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    /**
     * Get the district this library belongs to
     */
    public function district(): BelongsTo
    {
        return $this->belongsTo(District::class);
    }

    /**
     * Get the thana this library belongs to
     */
    public function thana(): BelongsTo
    {
        return $this->belongsTo(Thana::class);
    }
}
