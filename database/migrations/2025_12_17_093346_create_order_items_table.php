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
        Schema::create('order_items', function (Blueprint $table) {
            $table->id();
            // Menghubungkan ke tabel orders (Wajib)
            $table->foreignId('order_id')->constrained()->onDelete('cascade');

            // Kolom untuk Product (Opsional karena ini custom order)
            $table->foreignId('product_id')->nullable();

            // Kolom Detail Custom Cake
            $table->string('custom_shape')->nullable(); // Bentuk
            $table->string('custom_size')->nullable();  // Ukuran
            $table->string('custom_flavor')->nullable(); // Rasa
            $table->string('custom_text')->nullable();  // Ucapan
            $table->text('custom_notes')->nullable();   // Catatan
            $table->string('reference_image')->nullable(); // Foto referensi

            // Harga & Jumlah
            $table->integer('quantity')->default(1);
            $table->integer('price');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('order_items');
    }
};