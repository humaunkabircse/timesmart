<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ServiceRequest extends Model
{
    protected $fillable = [
        'service_id',
        'purchase_id',
        'user_id',
        'request_number',
        'status',
        'courier_status',
        'admin_notes',
        'user_notes',
    ];

    public function service(): BelongsTo
    {
        return $this->belongsTo(Service::class);
    }

    public function purchase(): BelongsTo
    {
        return $this->belongsTo(Purchase::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function data(): HasMany
    {
        return $this->hasMany(ServiceRequestData::class);
    }

    public function files(): HasMany
    {
        return $this->hasMany(ServiceRequestFile::class);
    }

    /**
     * Get payment status from purchase
     */
    public function getPaymentStatusAttribute(): string
    {
        return $this->purchase->payment_status ?? 'pending';
    }

    /**
     * Check if payment is completed
     */
    public function isPaid(): bool
    {
        return $this->purchase && $this->purchase->payment_status === 'completed';
    }

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($request) {
            if (empty($request->request_number)) {
                $lastRequest = static::orderBy('id', 'desc')->first();
                $nextNumber = $lastRequest ? ((int) substr($lastRequest->request_number, 3)) + 1 : 1;
                $request->request_number = 'SR-' . str_pad($nextNumber, 6, '0', STR_PAD_LEFT);
            }
        });
    }
}

