<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Category extends Model
{
    // Atribut yang dapat diisi
    protected $fillable = [
        'name',
        'slug'
    ];

    // Relasi kategori dengan listing
    public function listings(): HasMany
    {
        return $this->hasMany(Listing::class);
    }
}