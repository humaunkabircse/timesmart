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
        Schema::create('purchase_item_books', function (Blueprint $table) {
            $table->id();
            $table->foreignId('purchase_item_id')->constrained('purchase_items')->onDelete('cascade');
            
            // Book details
            $table->string('book_version')->nullable(); // 'Bangla', 'English', 'No Book', etc.
            $table->decimal('book_price', 10, 2)->default(0);
            $table->string('book_type')->nullable(); // 'print_copy', 'soft_copy', etc.
            $table->text('pdf_url')->nullable(); // For soft copy PDFs
            
            // References
            $table->unsignedBigInteger('subject_id')->nullable(); // For course subject books
            $table->unsignedBigInteger('handnote_id')->nullable(); // For handnote books
            $table->string('book_name')->nullable(); // Actual book name
            
            $table->timestamps();
            
            // Indexes for better query performance
            $table->index('purchase_item_id');
            $table->index('book_version');
            $table->index('book_type');
            $table->index('subject_id');
            $table->index('handnote_id');
            $table->index(['book_price', 'book_version']); // For filtering books with price > 0
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('purchase_item_books');
    }
};

