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
            // Drop upazilla foreign key and column if exists
            if (Schema::hasColumn('purchases', 'billing_upazilla_id')) {
                $table->dropForeign(['billing_upazilla_id']);
                $table->dropColumn('billing_upazilla_id');
            }
            
            // Add thana field after district
            $table->foreignId('billing_thana_id')->nullable()->constrained('thanas')->nullOnDelete()->after('billing_district_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('purchases', function (Blueprint $table) {
            // Drop thana foreign key and column
            $table->dropForeign(['billing_thana_id']);
            $table->dropColumn('billing_thana_id');
            
            // Restore upazilla field
            $table->foreignId('billing_upazilla_id')->nullable()->constrained('upazillas')->nullOnDelete()->after('billing_district_id');
        });
    }
};
