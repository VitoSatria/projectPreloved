<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('order_items', function (Blueprint $table) {
            $table->id();

            // Relasi transaksi
            $table->foreignId('order_id')
                ->constrained('orders')
                ->restrictOnDelete();

            // Relasi barang
            $table->foreignId('listing_id')
                ->unique()
                ->constrained('listings')
                ->restrictOnDelete();

            // Informasi barang saat pembelian
            $table->string('product_name');
            $table->decimal('price', 12, 2);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('order_items');
    }
};