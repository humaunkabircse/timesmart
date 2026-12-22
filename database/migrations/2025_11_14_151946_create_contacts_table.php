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
        Schema::create('contacts', function (Blueprint $table) {
            $table->id();
            $table->string('platform'); // e.g., 'phone', 'whatsapp', 'messenger', 'telegram', 'email', 'viber', 'skype', 'line', 'wechat', 'sms'
            $table->string('label'); // Display name/label
            $table->string('value'); // Phone number, URL, email, etc.
            $table->text('message')->nullable(); // Optional pre-filled message (for WhatsApp, etc.)
            $table->text('icon')->nullable(); // SVG path or icon identifier
            $table->string('color')->nullable(); // Color code for UI styling (e.g., '#25D366' for WhatsApp green)
            $table->integer('order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('contacts');
    }
};
