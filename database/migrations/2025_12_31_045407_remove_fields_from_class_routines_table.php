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
        Schema::table('class_routines', function (Blueprint $table) {
            // Make end_time nullable
            $table->time('end_time')->nullable()->change();
            
            // Remove columns that are no longer needed
            $table->dropColumn(['title', 'description', 'order', 'topics']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('class_routines', function (Blueprint $table) {
            // Restore columns
            $table->string('title')->after('subject_id');
            $table->text('description')->nullable()->after('title');
            $table->json('topics')->nullable()->after('instructor_name');
            $table->integer('order')->default(0)->after('status');
            
            // Make end_time required again
            $table->time('end_time')->nullable(false)->change();
        });
    }
};
