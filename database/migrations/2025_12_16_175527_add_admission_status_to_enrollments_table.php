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
        Schema::table('enrollments', function (Blueprint $table) {
            $table->enum('admission_status', ['active', 'payment_pending', 'payment_incomplete'])->default('payment_pending')->after('status');
            $table->enum('payment_status', ['pending', 'completed', 'failed', 'incomplete'])->default('pending')->after('admission_status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('enrollments', function (Blueprint $table) {
            // $table->dropColumn(['admission_status', 'payment_status']);
        });
    }
};
