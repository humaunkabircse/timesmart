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
            // Make resource_type, youtube_url, file_path nullable (resources are now just containers)
            if (Schema::hasColumn('free_resources', 'resource_type')) {
                $table->string('resource_type')->nullable()->change();
            }
            if (Schema::hasColumn('free_resources', 'youtube_url')) {
                $table->string('youtube_url')->nullable()->change();
            }
            if (Schema::hasColumn('free_resources', 'file_path')) {
                $table->string('file_path')->nullable()->change();
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('free_resources', function (Blueprint $table) {
            // Revert if needed (but we'll keep nullable for backward compatibility)
        });
    }
};
