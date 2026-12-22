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
        Schema::create('purchases', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('invoice_number')->unique();
            $table->string('item_type'); // 'course', 'handnote', 'course_item', etc.
            $table->unsignedBigInteger('item_id')->nullable(); // course_id, handnote_id, etc.
            $table->string('item_title');
            $table->json('items')->nullable(); // Detailed breakdown of purchased items
            $table->decimal('subtotal', 10, 2);
            $table->decimal('discount', 10, 2)->default(0);
            $table->decimal('tax', 10, 2)->default(0);
            $table->decimal('total', 10, 2);
            $table->enum('payment_method', ['card', 'bank_transfer', 'cash', 'other'])->nullable();
            $table->enum('payment_status', ['pending', 'completed', 'failed', 'refunded'])->default('completed');
            $table->enum('status', ['pending', 'processing', 'completed', 'cancelled'])->default('completed');
            $table->dateTime('purchased_at');
            $table->timestamps();
            
            $table->index('invoice_number');
            $table->index('user_id');
            $table->index('payment_status');
            $table->index(['item_type', 'item_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('purchases');
    }
};
