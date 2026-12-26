<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('map_rating_orders', function (Blueprint $table) {
            $table->id();
            $table->string('user_email');
            $table->string('location_link');
            $table->integer('rating_count');
            $table->integer('total_price'); // rating_count * 2000
            $table->string('payment_status')->default('pending'); // pending, paid, approved, rejected, expired
            $table->string('payment_proof')->nullable();
            $table->timestamp('expires_at');
            $table->timestamps();
        });
    }

    public function down(): void {
        Schema::dropIfExists('map_rating_orders');
    }
};