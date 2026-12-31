<?php

namespace Database\Seeders;

use App\Models\Bonus;
use App\Models\User;
use Illuminate\Database\Seeder;

class BonusSeeder extends Seeder
{
    public function run(): void
    {
        $ownerId = User::whereIn('role', ['owner', 'admin'])->value('id');

        $bonuses = [
            [
                'name' => 'WiFi Berkecepatan Tinggi',
                'icon' => 'wifi',
                'image' => null,
                'description' => 'Koneksi internet stabil 24 jam untuk kerja dan kuliah.',
            ],
            [
                'name' => 'Pendingin Ruangan (AC)',
                'icon' => 'ac',
                'image' => null,
                'description' => 'AC rutin diservis agar suhu kamar tetap nyaman.',
            ],
            [
                'name' => 'Kasur Springbed',
                'icon' => 'bed',
                'image' => null,
                'description' => 'Kasur bersih lengkap dengan bantal dan seprai.',
            ],
            [
                'name' => 'Kamar Mandi Dalam',
                'icon' => 'bath',
                'image' => null,
                'description' => 'Kamar mandi pribadi di dalam kamar dengan kloset duduk.',
            ],
            [
                'name' => 'Lemari Pakaian',
                'icon' => 'wardrobe',
                'image' => null,
                'description' => 'Lemari dua pintu dengan kunci penyimpanan pribadi.',
            ],
        ];

        foreach ($bonuses as $bonus) {
            Bonus::firstOrCreate(
                ['name' => $bonus['name'], 'user_id' => $ownerId],
                $bonus + ['user_id' => $ownerId]
            );
        }
    }
}
