<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * 
     * Fix: Change item_title from VARCHAR(255) to TEXT to support multiple concatenated titles
     */
    public function up(): void
    {
        Schema::table('purchases', function (Blueprint $table) {
            $table->text('item_title')->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('purchases', function (Blueprint $table) {
            $table->string('item_title')->change();
        });
    }
};





