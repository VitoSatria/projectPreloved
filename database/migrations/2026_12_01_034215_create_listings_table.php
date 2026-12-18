<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('listings', function (Blueprint $table) {
            $table->id();

            // Relasi
            $table->foreignId('seller_id')
                ->constrained('users')
                ->restrictOnDelete();

            $table->foreignId('category_id')
                ->constrained('categories')
                ->restrictOnDelete();

            // Informasi barang
            $table->string('name');
            $table->string('brand')->nullable();
            $table->decimal('price', 12, 2);
            $table->text('description');
            $table->string('image')->nullable();

            // Kondisi barang
            $table->enum('condition', [
                'like_new',
                'excellent',
                'good',
                'fair',
                'poor'
            ]);

            // Status listing
            $table->enum('status', [
                'draft',
                'pending',
                'active',
                'rejected',
                'sold',
                'archived'
            ])->default('draft');

            // Verifikasi admin
            $table->foreignId('verified_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->text('rejection_reason')->nullable();
            $table->timestamp('verified_at')->nullable();

            // Index untuk katalog
            $table->index(['status', 'category_id']);
            $table->index(['status', 'price']);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('listings');
    }
};