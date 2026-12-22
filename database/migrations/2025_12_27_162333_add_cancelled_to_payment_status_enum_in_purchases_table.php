<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Modify the payment_status enum to include 'cancelled' for MySQL
        if (DB::getDriverName() === 'mysql') {
            DB::statement("ALTER TABLE `purchases` MODIFY COLUMN `payment_status` ENUM('pending', 'completed', 'failed', 'refunded', 'cancelled') DEFAULT 'completed'");
        } else {
            Schema::table('purchases', function (Blueprint $table) {
                $table->string('payment_status')->default('completed')->change();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Remove 'cancelled' from the enum (set any cancelled records to 'failed' first)
        if (DB::getDriverName() === 'mysql') {
            DB::statement("UPDATE `purchases` SET `payment_status` = 'failed' WHERE `payment_status` = 'cancelled'");
            DB::statement("ALTER TABLE `purchases` MODIFY COLUMN `payment_status` ENUM('pending', 'completed', 'failed', 'refunded') DEFAULT 'completed'");
        } else {
            Schema::table('purchases', function (Blueprint $table) {
                $table->string('payment_status')->default('completed')->change();
            });
        }
    }
};
