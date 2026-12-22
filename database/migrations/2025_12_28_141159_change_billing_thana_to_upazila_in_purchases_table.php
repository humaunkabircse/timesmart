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
            // Drop thana foreign key and column if exists
            if (Schema::hasColumn('purchases', 'billing_thana_id')) {
                $table->dropForeign(['billing_thana_id']);
                $table->dropColumn('billing_thana_id');
            }
            
            // Add upazila field after district
            $table->foreignId('billing_upazila_id')->nullable()->constrained('upazillas')->nullOnDelete()->after('billing_district_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('purchases', function (Blueprint $table) {
            // Drop upazila foreign key and column
            if (Schema::hasColumn('purchases', 'billing_upazila_id')) {
                $table->dropForeign(['billing_upazila_id']);
                $table->dropColumn('billing_upazila_id');
            }
            
            // Restore thana field
            $table->foreignId('billing_thana_id')->nullable()->constrained('thanas')->nullOnDelete()->after('billing_district_id');
        });
    }
};
