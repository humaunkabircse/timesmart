<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PurchaseSms extends Model
{
    protected $fillable = [
        'purchase_id',
        'name',
        'mobile_number',
        'sms',
    ];

    /**
     * Get the purchase that owns this SMS
     */
    public function purchase(): BelongsTo
    {
        return $this->belongsTo(Purchase::class);
    }
}
