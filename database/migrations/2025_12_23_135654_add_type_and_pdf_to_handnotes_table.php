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
            $table->enum('type', ['print_copy', 'soft_copy'])->default('print_copy')->after('thumbnail');
            $table->string('pdf_path')->nullable()->after('type');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('handnotes', function (Blueprint $table) {
            $table->dropColumn(['type', 'pdf_path']);
        });
    }
};
