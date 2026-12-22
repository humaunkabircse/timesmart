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
        Schema::table('users', function (Blueprint $table) {
            $table->string('phone')->after('email');
            $table->enum('role', ['admin', 'student'])->default('student')->after('phone');
            $table->enum('status', ['active', 'inactive'])->default('inactive')->after('role');
            $table->date('dob')->nullable()->after('status');
            $table->string('profession')->nullable()->after('dob');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['phone', 'role', 'status', 'dob', 'profession']);
        });
    }
};
