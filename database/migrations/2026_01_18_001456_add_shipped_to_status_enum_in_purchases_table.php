<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Modify the status enum to include 'shipped' and set default to 'pending'
        if (\DB::getDriverName() === 'mysql') {
            \DB::statement("ALTER TABLE purchases MODIFY COLUMN status ENUM('pending', 'processing', 'shipped', 'completed', 'cancelled') DEFAULT 'pending'");
        } else {
            Schema::table('purchases', function (Blueprint $table) {
                $table->string('status')->default('pending')->change();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Revert to original enum without 'shipped'
        if (\DB::getDriverName() === 'mysql') {
            \DB::statement("ALTER TABLE purchases MODIFY COLUMN status ENUM('pending', 'processing', 'completed', 'cancelled') DEFAULT 'completed'");
        } else {
            Schema::table('purchases', function (Blueprint $table) {
                $table->string('status')->default('completed')->change();
            });
        }
    }
};
