<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        // Daftar kategori barang
        $categories = [
            'Clothing',
            'Footwear',
            'Bags',
            'Accessories',
            'Electronics',
            'Collectibles'
        ];

        // Menyimpan kategori ke database
        foreach ($categories as $name) {
            Category::updateOrCreate(
                ['slug' => Str::slug($name)],
                ['name' => $name]
            );
        }
    }
}