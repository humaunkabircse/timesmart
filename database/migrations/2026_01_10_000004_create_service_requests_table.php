<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('service_requests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('service_id')->constrained()->onDelete('cascade');
            $table->foreignId('purchase_id')->constrained()->onDelete('cascade'); // Links to Purchase table
            $table->foreignId('user_id')->nullable()->constrained()->onDelete('set null');
            $table->string('request_number')->unique(); // Auto-generated: SR-000001
            
            // Status tracking (payment status comes from Purchase table)
            $table->string('status')->default('pending'); // pending, in_progress, completed, cancelled
            $table->text('admin_notes')->nullable();
            $table->text('user_notes')->nullable();
            
            $table->timestamps();
            
            $table->index('request_number');
            $table->index('purchase_id');
            $table->index('service_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('service_requests');
    }
};

