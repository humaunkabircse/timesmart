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
        Schema::table('seos', function (Blueprint $table) {
            // OG extras (per-page)
            $table->string('og_url')->nullable()->after('og_type');
            $table->string('og_site_name')->nullable()->after('og_url');

            // Twitter extras (per-page)
            $table->string('twitter_site')->nullable()->after('twitter_image');
            $table->string('twitter_creator')->nullable()->after('twitter_site');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('seos', function (Blueprint $table) {
            $table->dropColumn(['og_url', 'og_site_name', 'twitter_site', 'twitter_creator']);
        });
    }
};
