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
        Schema::table('orders', function (Blueprint $table) {
            // Cek dulu: Apakah kolom 'delivery_method' SUDAH ADA?
            if (!Schema::hasColumn('orders', 'delivery_method')) {
                // Kalau BELUM ada, baru kita buat
                $table->string('delivery_method')->nullable()->after('status');
            }

            // Cek dulu: Apakah kolom 'delivery_address' SUDAH ADA?
            if (!Schema::hasColumn('orders', 'delivery_address')) {
                // Kalau BELUM ada, baru kita buat
                $table->text('delivery_address')->nullable()->after('delivery_method');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn(['delivery_method', 'delivery_address']);
        });
    }
};
