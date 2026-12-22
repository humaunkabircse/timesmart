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
        Schema::create('free_resources', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('description')->nullable();
            $table->string('youtube_url'); // YouTube video URL or ID
            $table->string('category')->nullable();
            $table->string('duration')->nullable(); // e.g., "15:30"
            $table->string('views')->nullable(); // e.g., "45,230"
            $table->json('instructor')->nullable(); // {name: "John Smith", title: "Senior Banking Executive"}
            $table->boolean('is_active')->default(true);
            $table->integer('order')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('free_resources');
    }
};
