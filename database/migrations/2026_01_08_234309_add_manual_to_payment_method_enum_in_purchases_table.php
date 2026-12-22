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
        // Add 'manual' to the payment_method enum for MySQL
        if (DB::getDriverName() === 'mysql') {
            DB::statement("ALTER TABLE `purchases` MODIFY COLUMN `payment_method` ENUM('card', 'bank_transfer', 'cash', 'cod', 'sslcommerz', 'other', 'manual') NULL");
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
        // Remove 'manual' from the payment_method enum
        if (DB::getDriverName() === 'mysql') {
            // First, update any 'manual' records to 'cash'
            DB::statement("UPDATE `purchases` SET `payment_method` = 'cash' WHERE `payment_method` = 'manual'");

            // Then remove 'manual' from the enum
            DB::statement("ALTER TABLE `purchases` MODIFY COLUMN `payment_method` ENUM('card', 'bank_transfer', 'cash', 'cod', 'sslcommerz', 'other') NULL");
        } else {
            Schema::table('purchases', function (Blueprint $table) {
                $table->string('payment_method')->nullable()->change();
            });
        }
    }
};
