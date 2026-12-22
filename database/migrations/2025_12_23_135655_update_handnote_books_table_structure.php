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
            // Remove type column (moved to handnotes table)
            $table->dropColumn('type');
            
            // Add name column
            $table->string('name')->after('handnote_id');
            
            // Update pdf_path to be nullable (only for soft_copy handnotes)
            // pdf_path column already exists and is nullable, so no change needed
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('handnote_books', function (Blueprint $table) {
            $table->enum('type', ['print_copy', 'soft_copy'])->after('handnote_id');
            $table->dropColumn('name');
        });
    }
};
