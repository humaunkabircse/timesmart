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
        // Drop old handnote tables in correct order (drop foreign keys first)
        Schema::dropIfExists('soft_copy_handnotes');
        Schema::dropIfExists('print_copy_handnotes');
        Schema::dropIfExists('handnote_categories');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Note: This migration only drops tables, recreating them would require the original migrations
        // If you need to rollback, restore from backup or re-run the original migrations
    }
};
