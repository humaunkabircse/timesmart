<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ServiceRequestData extends Model
{
    protected $fillable = [
        'service_request_id',
        'service_field_id',
        'value',
    ];

    public function serviceRequest(): BelongsTo
    {
        return $this->belongsTo(ServiceRequest::class);
    }

    public function serviceField(): BelongsTo
    {
        return $this->belongsTo(ServiceField::class);
    }
}

