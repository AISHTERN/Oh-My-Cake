<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade'); // [cite: 19]
            $table->date('pickup_date'); // Estimasi tanggal pengambilan [cite: 39]
            $table->integer('total_price'); // [cite: 38]
            $table->enum('status', ['pending', 'processed', 'completed', 'cancelled'])->default('pending'); // [cite: 48]
$table->string('payment_status')->default('unpaid');
            $table->string('payment_proof')->nullable(); // Upload bukti transfer [cite: 42]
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
