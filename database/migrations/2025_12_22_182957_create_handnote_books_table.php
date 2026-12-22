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
        Schema::create('handnote_books', function (Blueprint $table) {
            $table->id();
            $table->foreignId('handnote_id')->constrained('handnotes')->onDelete('cascade');
            $table->enum('type', ['print_copy', 'soft_copy']);
            $table->enum('version', ['bangla', 'english']);
            $table->decimal('price', 10, 2);
            $table->string('pdf_path')->nullable(); // Only for soft_copy
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('handnote_books');
    }
};
