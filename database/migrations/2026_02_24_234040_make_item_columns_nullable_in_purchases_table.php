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
        Schema::table('purchases', function (Blueprint $table) {
            if (DB::getDriverName() === 'mysql') {
                // Use TEXT for item_title to support values longer than 255 characters
                DB::statement("ALTER TABLE `purchases` MODIFY COLUMN `item_type` VARCHAR(255) NULL");
                DB::statement("ALTER TABLE `purchases` MODIFY COLUMN `item_title` TEXT NULL");
                DB::statement("ALTER TABLE `purchases` MODIFY COLUMN `item_id` BIGINT UNSIGNED NULL");
            } else {
                $table->string('item_type')->nullable()->change();
                $table->text('item_title')->nullable()->change();
                $table->unsignedBigInteger('item_id')->nullable()->change();
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('purchases', function (Blueprint $table) {
            if (DB::getDriverName() === 'mysql') {
                DB::statement("ALTER TABLE `purchases` MODIFY COLUMN `item_type` VARCHAR(255) NOT NULL");
                DB::statement("ALTER TABLE `purchases` MODIFY COLUMN `item_title` VARCHAR(255) NOT NULL");
            } else {
                $table->string('item_type')->nullable(false)->change();
                $table->string('item_title')->nullable(false)->change();
            }
        });
    }
};
