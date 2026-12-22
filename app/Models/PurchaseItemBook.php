<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PurchaseItemBook extends Model
{
    use HasFactory;

    protected $fillable = [
        'purchase_item_id',
        'book_version',
        'book_price',
        'book_type',
        'pdf_url',
        'subject_id',
        'handnote_id',
        'book_name',
        'is_cod',
        'cod_cash_received',
        'cod_cash_received_at',
        'cod_notes',
    ];

    protected $casts = [
        'book_price' => 'decimal:2',
        'is_cod' => 'boolean',
        'cod_cash_received' => 'boolean',
        'cod_cash_received_at' => 'datetime',
    ];

    /**
     * Get the purchase item that owns this book
     */
    public function purchaseItem(): BelongsTo
    {
        return $this->belongsTo(PurchaseItem::class);
    }

    /**
     * Get the subject (if this is a subject book)
     */
    public function subject(): BelongsTo
    {
        return $this->belongsTo(Subject::class);
    }

    /**
     * Get the handnote (if this is a handnote book)
     */
    public function handnote(): BelongsTo
    {
        return $this->belongsTo(Handnote::class);
    }

    /**
     * Check if this book is a print copy
     */
    public function isPrintCopy(): bool
    {
        return $this->book_type === 'print_copy';
    }

    /**
     * Check if this book is a soft copy
     */
    public function isSoftCopy(): bool
    {
        return $this->book_type === 'soft_copy';
    }

    /**
     * Check if this book has an actual price (not "No Book")
     */
    public function hasPrice(): bool
    {
        return $this->book_price > 0 && $this->book_version !== 'No Book';
    }

    /**
     * Check if this book is COD
     */
    public function isCod(): bool
    {
        return $this->is_cod === true;
    }

    /**
     * Check if COD cash has been received
     */
    public function isCodCashReceived(): bool
    {
        return $this->cod_cash_received === true;
    }
}

