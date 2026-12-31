<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@sobikos.com'],
            [
                'name' => 'Muhamad Arya Wijaya',
                'password' => bcrypt('admin123'),
                'role' => 'admin',
                'email_verified_at' => now(),
            ]
        );

        User::updateOrCreate(
            ['email' => 'owner@sobikos.com'],
            [
                'name' => 'Pemilik Kos Contoh',
                'password' => bcrypt('owner123'),
                'role' => 'owner',
                'phone_number' => '081234567890',
                'email_verified_at' => now(),
            ]
        );

        $this->call([
            CitySeeder::class,
            CategorySeeder::class,
            BonusSeeder::class,
        ]);
    }
}
