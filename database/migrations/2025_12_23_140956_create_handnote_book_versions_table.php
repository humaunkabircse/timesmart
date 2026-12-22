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
        Schema::create('handnote_book_versions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('handnote_book_id')->constrained('handnote_books')->onDelete('cascade');
            $table->enum('version', ['bangla', 'english']);
            $table->decimal('price', 10, 2);
            $table->string('pdf_path')->nullable(); // Only for soft_copy handnotes
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            
            // Ensure unique version per book
            $table->unique(['handnote_book_id', 'version']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('handnote_book_versions');
    }
};
