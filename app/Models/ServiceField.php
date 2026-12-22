<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ServiceField extends Model
{
    protected $fillable = [
        'service_id',
        'label',
        'name',
        'type',
        'options',
        'placeholder',
        'help_text',
        'is_required',
        'validation_rules',
        'order',
    ];

    protected $casts = [
        'options' => 'array',
        'is_required' => 'boolean',
        'order' => 'integer',
    ];

    public function service(): BelongsTo
    {
        return $this->belongsTo(Service::class);
    }

    public function requestData(): HasMany
    {
        return $this->hasMany(ServiceRequestData::class);
    }
}

