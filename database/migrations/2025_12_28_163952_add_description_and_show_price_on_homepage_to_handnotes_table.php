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
        Schema::table('handnotes', function (Blueprint $table) {
            $table->text('description')->nullable()->after('title');
            $table->boolean('show_price_on_homepage')->default(true)->after('show_hero_section');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('handnotes', function (Blueprint $table) {
            $table->dropColumn(['description', 'show_price_on_homepage']);
        });
    }
};
