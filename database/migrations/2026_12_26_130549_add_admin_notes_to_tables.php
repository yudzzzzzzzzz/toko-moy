<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        // Tambah kolom admin_notes di web_store_orders
        Schema::table('web_store_orders', function (Blueprint $table) {
            $table->text('admin_notes')->nullable()->after('payment_proof');
        });

        // Tambah kolom admin_notes di gmail_accounts
        Schema::table('gmail_accounts', function (Blueprint $table) {
            $table->text('admin_notes')->nullable()->after('ip_address');
        });
    }

    public function down(): void {
        Schema::table('web_store_orders', function (Blueprint $table) {
            $table->dropColumn('admin_notes');
        });

        Schema::table('gmail_accounts', function (Blueprint $table) {
            $table->dropColumn('admin_notes');
        });
    }
};