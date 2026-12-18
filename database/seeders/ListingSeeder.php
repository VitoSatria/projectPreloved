<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Category;
use App\Models\Listing;
use Illuminate\Database\Seeder;

class ListingSeeder extends Seeder
{
    public function run(): void
    {
        // Mengambil akun seller dan admin
        $seller = User::where('role', 'user')->firstOrFail();
        $admin = User::where('role', 'admin')->firstOrFail();

        // Daftar barang pengujian
        $listings = [
            [
                'name' => 'Vintage Detroit Jacket',
                'brand' => 'Carhartt',
                'category' => 'clothing',
                'price' => 450000,
                'condition' => 'good',
                'description' => 'Jaket vintage dengan kondisi baik.',
                'status' => 'active'
            ],
            [
                'name' => 'Adidas Samba OG',
                'brand' => 'Adidas',
                'category' => 'footwear',
                'price' => 650000,
                'condition' => 'excellent',
                'description' => 'Sepatu original dengan sedikit tanda pemakaian.',
                'status' => 'active'
            ],
            [
                'name' => 'Vintage Leather Bag',
                'brand' => null,
                'category' => 'bags',
                'price' => 200000,
                'condition' => 'good',
                'description' => 'Tas kulit vintage yang masih layak digunakan.',
                'status' => 'pending'
            ],
            [
                'name' => 'Seiko 5 Automatic',
                'brand' => 'Seiko',
                'category' => 'accessories',
                'price' => 750000,
                'condition' => 'fair',
                'description' => 'Jam tangan automatic dengan tanda pemakaian.',
                'status' => 'draft'
            ]
        ];

        foreach ($listings as $data) {

            // Mengambil kategori berdasarkan slug
            $category = Category::where(
                'slug', $data['category']
            )->firstOrFail();

            // Mencegah data dummy duplikat
            $listing = $seller->listings()
                ->firstOrNew([
                    'name' => $data['name']
                ]);

            // Melewati listing yang sudah tersedia
            if ($listing->exists) {
                continue;
            }

            // Mengisi informasi barang
            $listing->category_id = $category->id;
            $listing->brand = $data['brand'];
            $listing->price = $data['price'];
            $listing->condition = $data['condition'];
            $listing->description = $data['description'];
            $listing->status = $data['status'];

            // Data verifikasi untuk listing aktif
            if ($data['status'] === 'active') {
                $listing->verified_by = $admin->id;
                $listing->verified_at = now();
            }

            $listing->save();
        }
    }
}