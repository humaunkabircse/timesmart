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
        Schema::create('courses', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique();
            $table->text('description')->nullable();
            $table->text('course_curriculum')->nullable(); // Course curriculum content
            $table->json('features')->nullable(); // Array of features
            $table->json('what_you_will_learn')->nullable(); // Array of learning points
            $table->string('duration')->nullable(); // e.g., "6 Months", "3 Months"
            $table->enum('type', ['with_subjects', 'without_subjects'])->default('without_subjects');
            $table->string('image')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('courses');
    }
};
