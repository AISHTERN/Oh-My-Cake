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
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->decimal('total_price', 15, 2); // Angka 15,2 biar aman buat harga jutaan
            $table->string('status')->default('pending');
            $table->string('payment_status')->default('unpaid');
            $table->string('snap_token')->nullable();

            // --- INI KOLOM YANG KITA TAMBAHKAN ---
            $table->date('pickup_date')->nullable(); // Biar gak error tanggal
            $table->text('note')->nullable();        // Biar gak error 'note'
            // -------------------------------------

            $table->string('payment_proof')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
