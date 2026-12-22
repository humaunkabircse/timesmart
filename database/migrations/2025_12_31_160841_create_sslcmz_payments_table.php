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
        Schema::create('sslcmz_payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('purchase_id')->constrained('purchases')->onDelete('cascade');
            $table->string('transaction_id', 30)->unique()->comment('SSLCommerz transaction ID (tran_id)');
            $table->string('val_id')->nullable()->comment('SSLCommerz validation ID');
            $table->decimal('amount', 10, 2);
            $table->string('currency', 10)->default('BDT');
            $table->enum('status', ['pending', 'success', 'failed', 'cancelled', 'processing'])->default('pending');
            $table->string('sslcmz_status')->nullable()->comment('Status from SSLCommerz (VALID, FAILED, etc.)');
            $table->text('sslcmz_message')->nullable()->comment('Message from SSLCommerz');
            $table->json('sslcmz_response')->nullable()->comment('Full response from SSLCommerz');
            $table->string('card_type')->nullable();
            $table->string('card_no')->nullable();
            $table->string('bank_tran_id')->nullable();
            $table->string('card_issuer')->nullable();
            $table->string('card_brand')->nullable();
            $table->string('store_amount')->nullable();
            $table->string('currency_type')->nullable();
            $table->string('currency_amount')->nullable();
            $table->string('currency_rate')->nullable();
            $table->string('risk_level')->nullable();
            $table->string('risk_title')->nullable();
            $table->string('verify_sign')->nullable();
            $table->string('verify_sign_sha2')->nullable();
            $table->string('verify_key')->nullable();
            $table->timestamp('tran_date')->nullable()->comment('Transaction date from SSLCommerz');
            $table->string('gateway_page_url')->nullable();
            $table->string('redirect_gateway_url')->nullable();
            $table->text('error_message')->nullable();
            $table->string('ip_address')->nullable();
            $table->text('callback_data')->nullable()->comment('Full callback data from SSLCommerz');
            $table->timestamps();
            
            $table->index('purchase_id');
            $table->index('transaction_id');
            $table->index('status');
            $table->index('sslcmz_status');
            $table->index('created_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sslcmz_payments');
    }
};
