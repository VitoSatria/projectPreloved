<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Menjalankan seeder secara berurutan
        $this->call([
            UserSeeder::class,
            CategorySeeder::class,
            ListingSeeder::class,
        ]);
    }
}