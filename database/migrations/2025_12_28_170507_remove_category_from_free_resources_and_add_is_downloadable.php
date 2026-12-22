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
        Schema::table('free_resources', function (Blueprint $table) {
            // Drop foreign key and category_id column (if exists)
            if (Schema::hasColumn('free_resources', 'category_id')) {
                $table->dropForeign(['category_id']);
                $table->dropColumn('category_id');
            }
            
            // Remove category column (if exists)
            if (Schema::hasColumn('free_resources', 'category')) {
                $table->dropColumn('category');
            }
            
            // Add is_downloadable field
            if (!Schema::hasColumn('free_resources', 'is_downloadable')) {
                $table->boolean('is_downloadable')->default(true)->after('is_active');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('free_resources', function (Blueprint $table) {
            // Re-add category_id (if categories table exists)
            if (Schema::hasTable('free_resource_categories')) {
                $table->foreignId('category_id')->nullable()->after('youtube_url')->constrained('free_resource_categories')->onDelete('set null');
            }
            
            // Re-add category column
            $table->string('category')->nullable()->after('youtube_url');
            
            // Remove is_downloadable
            $table->dropColumn('is_downloadable');
        });
    }
};
