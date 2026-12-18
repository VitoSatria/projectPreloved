<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();

            // Relasi buyer dan seller
            $table->foreignId('buyer_id')
                ->constrained('users')
                ->restrictOnDelete();

            $table->foreignId('seller_id')
                ->constrained('users')
                ->restrictOnDelete();

            // Identitas transaksi
            $table->string('order_number')->unique();

            // Informasi pengiriman
            $table->string('recipient_name');
            $table->string('recipient_phone', 20);
            $table->text('shipping_address');

            // Informasi pembayaran
            $table->decimal('subtotal', 12, 2);
            $table->decimal('shipping_fee', 12, 2)->default(15000);
            $table->decimal('total', 12, 2);

            // Status transaksi
            $table->enum('status', [
                'paid',
                'shipped',
                'completed'
            ])->default('paid');

            // Waktu perubahan status
            $table->timestamp('paid_at');
            $table->timestamp('shipped_at')->nullable();
            $table->timestamp('completed_at')->nullable();

            // Index untuk riwayat transaksi
            $table->index(['buyer_id', 'status']);
            $table->index(['seller_id', 'status']);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};