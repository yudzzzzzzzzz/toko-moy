<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('web_store_orders', function (Blueprint $table) {
            $table->id();
            $table->string('user_email');
            $table->text('notes')->nullable(); // Info: nama toko, deskripsi bisnis, dll
            $table->integer('total_price')->default(350000);
            $table->string('payment_status')->default('pending'); // pending, paid, approved, rejected, expired, cancelled
            $table->string('payment_proof')->nullable();
            $table->timestamp('expires_at');
            $table->timestamps();
        });
    }

    public function down(): void {
        Schema::dropIfExists('web_store_orders');
    }
};