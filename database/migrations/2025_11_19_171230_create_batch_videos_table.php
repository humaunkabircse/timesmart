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
        Schema::create('batch_videos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('batch_id')->constrained()->onDelete('cascade');
            $table->foreignId('subject_id')->nullable()->constrained()->onDelete('cascade'); // Null for courses without subjects
            $table->string('title');
            $table->text('description')->nullable();
            $table->string('video_link'); // Shared video link (YouTube, Vimeo, etc.)
            $table->string('video_type')->nullable(); // 'youtube', 'vimeo', 'direct', etc.
            $table->integer('duration')->nullable(); // Duration in seconds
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
        Schema::dropIfExists('batch_videos');
    }
};
