<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class PurchaseItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'purchase_id',
        'parent_id',
        'item_type',
        'item_id',
        'item_title',
        'price',
        'quantity',
        'subtotal',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'subtotal' => 'decimal:2',
        'quantity' => 'integer',
    ];

    /**
     * Get the purchase that owns this item
     */
    public function purchase(): BelongsTo
    {
        return $this->belongsTo(Purchase::class);
    }

    /**
     * Get the parent item
     */
    public function parent(): BelongsTo
    {
        return $this->belongsTo(PurchaseItem::class, 'parent_id');
    }

    /**
     * Get the child items
     */
    public function children(): HasMany
    {
        return $this->hasMany(PurchaseItem::class, 'parent_id');
    }

    /**
     * Get the book details for this item (if it's a book)
     */
    public function book(): HasOne
    {
        return $this->hasOne(PurchaseItemBook::class);
    }

    /**
     * Get the subject (for course_subject items)
     */
    public function subject(): BelongsTo
    {
        return $this->belongsTo(Subject::class, 'item_id')
            ->where('item_type', 'course_subject');
    }

    /**
     * Get the handnote (for handnote items)
     */
    public function handnote(): BelongsTo
    {
        return $this->belongsTo(Handnote::class, 'item_id')
            ->whereIn('item_type', ['handnote-book', 'soft-copy-handnote', 'print-copy-handnote']);
    }

    /**
     * Check if this item has a book
     */
    public function hasBook(): bool
    {
        return $this->book()->exists() &&
            $this->book->book_price > 0 &&
            $this->book->book_version !== 'No Book';
    }

    /**
     * Check if this item is a handnote
     */
    public function isHandnote(): bool
    {
        return in_array($this->item_type, ['handnote-book', 'soft-copy-handnote', 'print-copy-handnote']);
    }

    /**
     * Check if this item is a course subject
     */
    public function isCourseSubject(): bool
    {
        return $this->item_type === 'course_subject';
    }
}

