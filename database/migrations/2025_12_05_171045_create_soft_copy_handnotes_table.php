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
        Schema::create('soft_copy_handnotes', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->foreignId('category_id')->constrained('handnote_categories')->onDelete('cascade');
            $table->string('english_pdf')->nullable();
            $table->decimal('english_price', 10, 2)->nullable();
            $table->string('bangla_pdf')->nullable();
            $table->decimal('bangla_price', 10, 2)->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('soft_copy_handnotes');
    }
};
