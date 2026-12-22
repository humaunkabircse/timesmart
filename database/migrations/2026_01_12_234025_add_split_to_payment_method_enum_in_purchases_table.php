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
        // Add 'split' to the payment_method enum for MySQL
        if (DB::getDriverName() === 'mysql') {
            DB::statement("ALTER TABLE `purchases` MODIFY COLUMN `payment_method` ENUM('card', 'bank_transfer', 'cash', 'cod', 'sslcommerz', 'other', 'manual', 'split') NULL");
        } else {
            Schema::table('purchases', function (Blueprint $table) {
                $table->string('payment_method')->nullable()->change();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Remove 'split' from the enum
        if (DB::getDriverName() === 'mysql') {
            // First, update any 'split' records to 'sslcommerz' (since split includes online payment)
            DB::statement("UPDATE `purchases` SET `payment_method` = 'sslcommerz' WHERE `payment_method` = 'split'");

            // Then remove 'split' from the enum
            DB::statement("ALTER TABLE `purchases` MODIFY COLUMN `payment_method` ENUM('card', 'bank_transfer', 'cash', 'cod', 'sslcommerz', 'other', 'manual') NULL");
        } else {
            Schema::table('purchases', function (Blueprint $table) {
                $table->string('payment_method')->nullable()->change();
            });
        }
    }
};
