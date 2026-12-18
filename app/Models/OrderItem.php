<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OrderItem extends Model
{
    // Atribut diisi secara eksplisit oleh backend
    protected $guarded = ['*'];

    // Konversi tipe data
    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
        ];
    }

    // Relasi dengan transaksi
    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    // Relasi dengan barang
    public function listing(): BelongsTo
    {
        return $this->belongsTo(Listing::class);
    }
}