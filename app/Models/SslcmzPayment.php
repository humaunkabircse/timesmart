<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SslcmzPayment extends Model
{
    protected $fillable = [
        'purchase_id',
        'transaction_id',
        'val_id',
        'amount',
        'currency',
        'status',
        'sslcmz_status',
        'sslcmz_message',
        'sslcmz_response',
        'card_type',
        'card_no',
        'bank_tran_id',
        'card_issuer',
        'card_brand',
        'store_amount',
        'currency_type',
        'currency_amount',
        'currency_rate',
        'risk_level',
        'risk_title',
        'verify_sign',
        'verify_sign_sha2',
        'verify_key',
        'tran_date',
        'gateway_page_url',
        'redirect_gateway_url',
        'error_message',
        'ip_address',
        'callback_data',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'sslcmz_response' => 'array',
        'callback_data' => 'array',
        'tran_date' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Get the purchase that owns this payment
     */
    public function purchase(): BelongsTo
    {
        return $this->belongsTo(Purchase::class);
    }

    /**
     * Check if payment is successful
     */
    public function isSuccessful(): bool
    {
        return $this->status === 'success' && 
               in_array($this->sslcmz_status, ['VALID', 'VALIDATED']);
    }

    /**
     * Check if payment is pending
     */
    public function isPending(): bool
    {
        return $this->status === 'pending';
    }

    /**
     * Check if payment failed
     */
    public function isFailed(): bool
    {
        return $this->status === 'failed';
    }
}
