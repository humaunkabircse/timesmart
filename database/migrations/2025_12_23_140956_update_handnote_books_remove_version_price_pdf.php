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
            // Remove version, price, and pdf_path columns (moved to handnote_book_versions)
            $table->dropColumn(['version', 'price', 'pdf_path']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('handnote_books', function (Blueprint $table) {
            $table->enum('version', ['bangla', 'english'])->after('name');
            $table->decimal('price', 10, 2)->after('version');
            $table->string('pdf_path')->nullable()->after('price');
        });
    }
};
