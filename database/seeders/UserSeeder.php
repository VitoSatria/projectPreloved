<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Data akun pengujian
        $users = [
            [
                'name' => 'Administrator',
                'username' => 'admin',
                'email' => 'admin@lawasan.com',
                'role' => 'admin'
            ],
            [
                'name' => 'Vito',
                'username' => 'vito',
                'email' => 'vito@lawasan.com',
                'role' => 'user'
            ],
            [
                'name' => 'Ico',
                'username' => 'ico',
                'email' => 'ico@lawasan.com',
                'role' => 'user'
            ]
        ];

        // Menyimpan akun ke database
        foreach ($users as $data) {
            $user = User::firstOrNew([
                'email' => $data['email']
            ]);

            $user->name = $data['name'];
            $user->username = $data['username'];
            $user->password = 'password123';
            $user->role = $data['role'];

            $user->save();
        }
    }
}