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
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete(); // Seller
            $table->foreignId('category_id')->constrained()->cascadeOnDelete(); // Kategori/Subkategori
            $table->foreignId('brand_id')->nullable()->constrained()->nullOnDelete(); // Brand (opsional)
            $table->string('name');
            $table->string('slug')->unique();
            $table->integer('price');
            $table->string('size')->nullable(); // Ukuran (S, M, L, 42, dll)
            $table->enum('condition', ['like_new', 'good', 'fair']); // Kondisi barang
            $table->boolean('is_negotiable')->default(false); // Fitur "Bisa nego"
            $table->text('description');
            $table->string('image')->nullable();
            $table->enum('status', ['available', 'sold'])->default('available');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
