<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('service_file_requirements', function (Blueprint $table) {
            $table->id();
            $table->foreignId('service_id')->constrained()->onDelete('cascade');
            $table->string('label');
            $table->string('name'); // Field name (snake_case)
            $table->text('description')->nullable();
            $table->string('allowed_types')->nullable(); // "pdf,jpg,png" or "*" for all
            $table->integer('max_size')->nullable(); // Max size in KB
            $table->boolean('is_required')->default(false);
            $table->boolean('allow_multiple')->default(false);
            $table->integer('order')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('service_file_requirements');
    }
};

