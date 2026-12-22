<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('video_lectures', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique();
            $table->text('description')->nullable();
            $table->json('features')->nullable();
            $table->string('thumbnail')->nullable();
            $table->unsignedInteger('order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->boolean('show_hero_section')->default(true);
            $table->boolean('show_price_on_homepage')->default(true);
            $table->string('button_text')->nullable()->default('Buy Now');
            $table->timestamps();
        });

        Schema::create('video_lecture_subjects', function (Blueprint $table) {
            $table->id();
            $table->foreignId('video_lecture_id')->constrained('video_lectures')->cascadeOnDelete();
            $table->foreignId('subject_id')->constrained('subjects')->cascadeOnDelete();
            $table->string('sample_youtube_url')->nullable();
            $table->unsignedInteger('order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->unique(['video_lecture_id', 'subject_id'], 'vl_subject_unique');
        });

        Schema::create('video_lecture_versions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('video_lecture_subject_id')->constrained('video_lecture_subjects')->cascadeOnDelete();
            $table->enum('version_type', ['ongoing', 'completed']);
            $table->string('drive_link')->nullable();
            $table->decimal('price', 10, 2)->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->unique(['video_lecture_subject_id', 'version_type'], 'vl_version_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('video_lecture_versions');
        Schema::dropIfExists('video_lecture_subjects');
        Schema::dropIfExists('video_lectures');
    }
};
