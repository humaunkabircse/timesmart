<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('service_request_data', function (Blueprint $table) {
            $table->id();
            $table->foreignId('service_request_id')->constrained()->onDelete('cascade');
            $table->foreignId('service_field_id')->constrained()->onDelete('cascade');
            $table->text('value'); // Store the submitted value
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('service_request_data');
    }
};

