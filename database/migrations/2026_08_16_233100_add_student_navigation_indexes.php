<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('enrollments', function (Blueprint $table) {
            $table->index(['user_id', 'admission_status'], 'enrollments_user_admission_status_index');
        });

        Schema::table('purchases', function (Blueprint $table) {
            $table->index(['user_id', 'payment_status'], 'purchases_user_payment_status_index');
        });
    }

    public function down(): void
    {
        Schema::table('enrollments', function (Blueprint $table) {
            $table->dropIndex('enrollments_user_admission_status_index');
        });

        Schema::table('purchases', function (Blueprint $table) {
            $table->dropIndex('purchases_user_payment_status_index');
        });
    }
};
