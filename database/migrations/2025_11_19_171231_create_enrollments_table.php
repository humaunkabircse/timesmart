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
        Schema::create('enrollments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('course_id')->constrained()->onDelete('cascade');
            $table->foreignId('batch_id')->constrained()->onDelete('cascade');
            $table->unsignedBigInteger('purchase_id')->nullable();
            $table->decimal('total_price', 10, 2)->default(0); // Total price paid
            $table->enum('status', ['active', 'completed', 'cancelled'])->default('active');
            $table->dateTime('enrolled_at');
            $table->dateTime('completed_at')->nullable();
            $table->timestamps();
            
            $table->unique(['user_id', 'batch_id']);
            $table->index('status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('enrollments');
    }
};
