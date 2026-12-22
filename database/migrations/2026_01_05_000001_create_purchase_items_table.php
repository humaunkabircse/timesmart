<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('purchase_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('purchase_id')->constrained('purchases')->onDelete('cascade');
            $table->string('item_type'); // 'course_subject', 'handnote-book', 'soft-copy-handnote', 'print-copy-handnote', etc.
            $table->unsignedBigInteger('item_id')->nullable(); // Reference to subject_id, handnote_id, etc.
            $table->string('item_title');
            $table->decimal('price', 10, 2)->default(0);
            $table->integer('quantity')->default(1);
            $table->decimal('subtotal', 10, 2)->default(0);
            $table->timestamps();
            
            // Indexes for better query performance
            $table->index('purchase_id');
            $table->index(['item_type', 'item_id']);
            $table->index('item_type');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('purchase_items');
    }
};

