<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('purchases', function (Blueprint $table) {
            // Drop the foreign key constraint first
            $table->dropForeign(['user_id']);
        });
        
        // Modify the column to be nullable using raw SQL
        // This works across different database drivers
        $driver = DB::getDriverName();
        if ($driver === 'mysql' || $driver === 'mariadb') {
            DB::statement('ALTER TABLE purchases MODIFY user_id BIGINT UNSIGNED NULL');
        } elseif ($driver === 'pgsql') {
            DB::statement('ALTER TABLE purchases ALTER COLUMN user_id DROP NOT NULL');
        } elseif ($driver === 'sqlite') {
            // SQLite doesn't support ALTER COLUMN, would need table recreation
            // For now, we'll skip this for SQLite
        }
        
        Schema::table('purchases', function (Blueprint $table) {
            // Re-add the foreign key constraint with onDelete('set null')
            $table->foreign('user_id')->references('id')->on('users')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('purchases', function (Blueprint $table) {
            // Drop the foreign key constraint
            $table->dropForeign(['user_id']);
        });
        
        // Modify the column to be NOT NULL using raw SQL
        $driver = DB::getDriverName();
        if ($driver === 'mysql' || $driver === 'mariadb') {
            // First, set any NULL values to a default user (or handle as needed)
            // For safety, we'll only proceed if there are no NULL values
            $nullCount = DB::table('purchases')->whereNull('user_id')->count();
            if ($nullCount > 0) {
                throw new \Exception('Cannot make user_id NOT NULL: there are ' . $nullCount . ' purchases with NULL user_id. Please assign users to these purchases first.');
            }
            DB::statement('ALTER TABLE purchases MODIFY user_id BIGINT UNSIGNED NOT NULL');
        } elseif ($driver === 'pgsql') {
            $nullCount = DB::table('purchases')->whereNull('user_id')->count();
            if ($nullCount > 0) {
                throw new \Exception('Cannot make user_id NOT NULL: there are ' . $nullCount . ' purchases with NULL user_id. Please assign users to these purchases first.');
            }
            DB::statement('ALTER TABLE purchases ALTER COLUMN user_id SET NOT NULL');
        } elseif ($driver === 'sqlite') {
            // SQLite doesn't support ALTER COLUMN, would need table recreation
            // For now, we'll skip this for SQLite
        }
        
        Schema::table('purchases', function (Blueprint $table) {
            // Re-add the foreign key constraint with onDelete('cascade')
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
        });
    }
};
