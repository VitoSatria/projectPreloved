<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable([
    'name',
    'username',
    'email',
    'password',
    'phone',
    'address',
    'avatar'
])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    use HasFactory, Notifiable;

    // Konversi tipe data atribut
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    // Barang yang dijual pengguna
    public function listings(): HasMany
    {
        return $this->hasMany(Listing::class, 'seller_id');
    }

    // Listing yang telah diverifikasi admin
    public function verifiedListings(): HasMany
    {
        return $this->hasMany(Listing::class, 'verified_by');
    }

    // Barang dalam keranjang pengguna
    public function cartItems(): HasMany
    {
        return $this->hasMany(CartItem::class);
    }

    // Riwayat pembelian
    public function purchases(): HasMany
    {
        return $this->hasMany(Order::class, 'buyer_id');
    }

    // Riwayat penjualan
    public function sales(): HasMany
    {
        return $this->hasMany(Order::class, 'seller_id');
    }
}