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
        Schema::create('free_resource_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('free_resource_id')->constrained('free_resources')->onDelete('cascade');
            $table->enum('item_type', ['pdf', 'image', 'audio', 'link'])->default('pdf');
            $table->string('title')->nullable();
            $table->text('description')->nullable();
            $table->string('file_path')->nullable(); // For pdf, image, audio
            $table->string('resource_link')->nullable(); // For external links
            $table->string('thumbnail_image')->nullable(); // Optional thumbnail for items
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
        Schema::dropIfExists('free_resource_items');
    }
};
