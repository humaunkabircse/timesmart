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
        Schema::table('purchases', function (Blueprint $table) {
            // Add upazilla field after district
            $table->foreignId('billing_upazilla_id')->nullable()->constrained('upazillas')->nullOnDelete()->after('billing_district_id');
            
            // Remove city field as it's replaced by upazilla
            if (Schema::hasColumn('purchases', 'billing_city')) {
                $table->dropColumn('billing_city');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('purchases', function (Blueprint $table) {
            // Drop upazilla foreign key and column
            $table->dropForeign(['billing_upazilla_id']);
            $table->dropColumn('billing_upazilla_id');
            
            // Restore city field
            $table->string('billing_city')->nullable()->after('billing_street');
        });
    }
};

