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
        Schema::create('batches', function (Blueprint $table) {
            $table->id();
            $table->foreignId('course_id')->constrained()->onDelete('cascade');
            $table->string('name'); // e.g., "Batch 1", "January 2024 Batch"
            $table->text('description')->nullable();
            $table->date('admin_open_date')->nullable(); // Admin opening date
            $table->date('admin_closing_date')->nullable(); // Admin closing date
            $table->date('class_start_date')->nullable(); // Class start date
            $table->date('class_end_date')->nullable(); // Class end date
            $table->integer('max_students')->nullable();
            $table->integer('current_students')->default(0);
            $table->integer('order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('batches');
    }
};
