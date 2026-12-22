<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('question_bank_questions', function (Blueprint $table) {
            // Drop the old foreign key constraint
            $table->dropForeign(['subject_id']);

            // Make subject_id nullable temporarily to avoid constraint issues during migration
            $table->unsignedBigInteger('subject_id')->nullable()->change();
        });

        // Clear existing subject IDs as they refer to the old table
        \DB::table('question_bank_questions')->update(['subject_id' => null]);

        // Drop the question_bank_subjects table
        Schema::dropIfExists('question_bank_subjects');

        Schema::table('question_bank_questions', function (Blueprint $table) {
            // Reconnect to the global subjects table
            $table->foreign('subject_id')->references('id')->on('subjects')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Re-create question_bank_subjects table
        Schema::create('question_bank_subjects', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->constrained('question_bank_categories')->onDelete('cascade');
            $table->string('name');
            $table->string('slug')->unique();
            $table->text('description')->nullable();
            $table->integer('order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::table('question_bank_questions', function (Blueprint $table) {
            // Drop current foreign key
            $table->dropForeign(['subject_id']);

            // Revert to non-nullable (if it was) and point back to question_bank_subjects
            $table->unsignedBigInteger('subject_id')->nullable(false)->change();
            $table->foreign('subject_id')->references('id')->on('question_bank_subjects')->onDelete('cascade');
        });
    }
};
