<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ServiceFileRequirement extends Model
{
    protected $fillable = [
        'service_id',
        'label',
        'name',
        'description',
        'allowed_types',
        'max_size',
        'is_required',
        'allow_multiple',
        'order',
    ];

    protected $casts = [
        'is_required' => 'boolean',
        'allow_multiple' => 'boolean',
        'max_size' => 'integer',
        'order' => 'integer',
    ];

    public function service(): BelongsTo
    {
        return $this->belongsTo(Service::class);
    }

    public function requestFiles(): HasMany
    {
        return $this->hasMany(ServiceRequestFile::class);
    }
}

