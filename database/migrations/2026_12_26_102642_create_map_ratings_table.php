<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('map_ratings', function (Blueprint $table) {
            $table->id();
            $table->string('user_email');
            $table->string('location_link');
            $table->integer('account_count');
            $table->integer('price'); // 500 * account_count
            $table->text('photos'); // Simpan path foto (JSON/Comma separated)
            $table->string('status')->default('pending'); // pending, approved, rejected
            $table->timestamps();
        });
    }
    public function down(): void {
        Schema::dropIfExists('map_ratings');
    }
};