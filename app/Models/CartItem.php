<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CartItem extends Model
{
    // Atribut yang dapat diisi
    protected $fillable = [
        'listing_id'
    ];

    // Pemilik keranjang
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // Barang dalam keranjang
    public function listing(): BelongsTo
    {
        return $this->belongsTo(Listing::class);
    }
}