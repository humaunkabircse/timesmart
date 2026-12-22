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
        Schema::table('handnote_book_versions', function (Blueprint $table) {
            $table->text('purchase_instruction')->nullable()->after('is_downloadable');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('handnote_book_versions', function (Blueprint $table) {
            $table->dropColumn('purchase_instruction');
        });
    }
};
