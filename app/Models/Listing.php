<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Listing extends Model
{
    // Atribut yang dapat diisi
    protected $fillable = [
        'category_id',
        'name',
        'brand',
        'price',
        'description',
        'image',
        'condition'
    ];

    // Konversi tipe data
    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'verified_at' => 'datetime',
        ];
    }

    // Pengguna yang menjual barang
    public function seller(): BelongsTo
    {
        return $this->belongsTo(User::class, 'seller_id');
    }

    // Kategori barang
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    // Admin yang memverifikasi barang
    public function verifier(): BelongsTo
    {
        return $this->belongsTo(User::class, 'verified_by');
    }

    // Barang dalam keranjang pengguna
    public function cartItems(): HasMany
    {
        return $this->hasMany(CartItem::class);
    }

    // Detail transaksi barang
    public function orderItem(): HasOne
    {
        return $this->hasOne(OrderItem::class);
    }
}