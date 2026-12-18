<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Order extends Model
{
    // Informasi penerima barang
    protected $fillable = [
        'recipient_name',
        'recipient_phone',
        'shipping_address'
    ];

    // Konversi tipe data
    protected function casts(): array
    {
        return [
            'subtotal' => 'decimal:2',
            'shipping_fee' => 'decimal:2',
            'total' => 'decimal:2',
            'paid_at' => 'datetime',
            'shipped_at' => 'datetime',
            'completed_at' => 'datetime',
        ];
    }

    // Pengguna yang membeli barang
    public function buyer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'buyer_id');
    }

    // Pengguna yang menjual barang
    public function seller(): BelongsTo
    {
        return $this->belongsTo(User::class, 'seller_id');
    }

    // Detail barang dalam transaksi
    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }
}