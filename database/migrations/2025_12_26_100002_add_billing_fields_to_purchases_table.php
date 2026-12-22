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
            // Billing details
            $table->string('billing_name')->nullable()->after('user_id');
            $table->string('billing_phone')->nullable()->after('billing_name');
            $table->string('billing_email')->nullable()->after('billing_phone');
            $table->string('billing_company')->nullable()->after('billing_email');
            $table->string('billing_country')->default('Bangladesh')->after('billing_company');
            $table->string('billing_street')->nullable()->after('billing_country');
            $table->string('billing_city')->nullable()->after('billing_street');
            $table->foreignId('billing_division_id')->nullable()->constrained('divisions')->nullOnDelete()->after('billing_city');
            $table->foreignId('billing_district_id')->nullable()->constrained('districts')->nullOnDelete()->after('billing_division_id');
            $table->string('billing_post')->nullable()->after('billing_district_id');
            $table->text('additional_note')->nullable()->after('billing_post');
            
            // Product type indicator for determining payment methods
            $table->boolean('has_physical_product')->default(false)->after('additional_note');
            
            // Update payment_method enum to include 'cod' (cash on delivery)
            $table->string('payment_method_new')->nullable()->after('payment_method');
        });

        // Copy existing payment_method data to new column
        \DB::statement("UPDATE purchases SET payment_method_new = payment_method");

        Schema::table('purchases', function (Blueprint $table) {
            $table->dropColumn('payment_method');
        });

        Schema::table('purchases', function (Blueprint $table) {
            $table->enum('payment_method', ['card', 'bank_transfer', 'cash', 'cod', 'sslcommerz', 'other'])->nullable()->after('additional_note');
        });

        // Copy data back
        \DB::statement("UPDATE purchases SET payment_method = payment_method_new");

        Schema::table('purchases', function (Blueprint $table) {
            $table->dropColumn('payment_method_new');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('purchases', function (Blueprint $table) {
            $table->dropForeign(['billing_division_id']);
            $table->dropForeign(['billing_district_id']);
            $table->dropColumn([
                'billing_name',
                'billing_phone',
                'billing_email',
                'billing_company',
                'billing_country',
                'billing_street',
                'billing_city',
                'billing_division_id',
                'billing_district_id',
                'billing_post',
                'additional_note',
                'has_physical_product',
            ]);
        });
    }
};







