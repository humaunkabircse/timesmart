<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Modify the column to be nullable using raw SQL for MySQL
        // For other drivers (like SQLite during tests), use the Schema builder
        if (DB::getDriverName() === 'mysql') {
            DB::statement("ALTER TABLE `enrollment_subjects` MODIFY COLUMN `selected_book_version` ENUM('no_book', 'english_book', 'bangla_book') NULL");
        } else {
            Schema::table('enrollment_subjects', function (Blueprint $table) {
                $table->string('selected_book_version')->nullable()->change();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Revert the column to be NOT NULL with default value
        if (DB::getDriverName() === 'mysql') {
            DB::statement("ALTER TABLE `enrollment_subjects` MODIFY COLUMN `selected_book_version` ENUM('no_book', 'english_book', 'bangla_book') NOT NULL DEFAULT 'no_book'");
        } else {
            Schema::table('enrollment_subjects', function (Blueprint $table) {
                $table->string('selected_book_version')->nullable(false)->default('no_book')->change();
            });
        }
    }
};
