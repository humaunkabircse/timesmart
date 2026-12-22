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
            $table->enum('resource_type', ['youtube', 'pdf', 'image', 'audio', 'video'])->default('youtube')->after('description');
            $table->string('file_path')->nullable()->after('resource_type');
            $table->string('youtube_url')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('free_resources', function (Blueprint $table) {
            $table->dropColumn(['resource_type', 'file_path']);
            $table->string('youtube_url')->nullable(false)->change();
        });
    }
};
