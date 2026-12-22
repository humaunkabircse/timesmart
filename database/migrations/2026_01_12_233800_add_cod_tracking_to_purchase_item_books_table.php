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
        Schema::table('purchase_item_books', function (Blueprint $table) {
            $table->boolean('is_cod')->default(false)->after('book_price');
            $table->boolean('cod_cash_received')->default(false)->after('is_cod');
            $table->timestamp('cod_cash_received_at')->nullable()->after('cod_cash_received');
            $table->text('cod_notes')->nullable()->after('cod_cash_received_at');
            
            // Index for filtering COD books
            $table->index('is_cod');
            $table->index('cod_cash_received');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('purchase_item_books', function (Blueprint $table) {
            $table->dropIndex(['is_cod']);
            $table->dropIndex(['cod_cash_received']);
            $table->dropColumn(['is_cod', 'cod_cash_received', 'cod_cash_received_at', 'cod_notes']);
        });
    }
};
