<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Admin Default
        User::factory()->create([
            'name' => 'Muhamad Arya Wijaya',
            'email' => 'admin@sobikos.com',
            'password' => bcrypt('admin123'),
            'role' => 'owner',
        ]);

        $this->call([
            CitySeeder::class,
            CategorySeeder::class,
            
            BonusSeeder::class, 
            
        ]);
    }
}