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
        Schema::table('handnote_books', function (Blueprint $table) {
            $table->unsignedBigInteger('subject_id')->nullable()->after('handnote_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('handnote_books', function (Blueprint $table) {
            $table->dropColumn('subject_id');
        });
    }
};
