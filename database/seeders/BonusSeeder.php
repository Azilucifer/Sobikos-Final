<?php

namespace Database\Seeders;

use App\Models\Bonus;
use Illuminate\Database\Seeder;

class BonusSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $bonuses = [
            [
                'name' => 'Free WiFi',
                'image' => 'wifi.png', // Nanti bisa diganti lewat Dashboard
                'description' => 'Koneksi internet cepat untuk kerja atau hiburan.',
            ],
            [
                'name' => 'AC Dingin',
                'image' => 'ac.png',
                'description' => 'Udara sejuk bikin tidur makin nyenyak.',
            ],
            [
                'name' => 'Kasur Empuk',
                'image' => 'bed.png',
                'description' => 'Kasur kualitas terbaik untuk istirahat maksimal.',
            ],
            [
                'name' => 'Kamar Mandi Dalam',
                'image' => 'toilet.png',
                'description' => 'Privasi terjaga, bersih dan nyaman.',
            ],
            [
                'name' => 'Lemari Baju',
                'image' => 'cupboard.png',
                'description' => 'Simpan pakaianmu agar tetap rapi.',
            ],
        ];

        foreach ($bonuses as $bonus) {
            Bonus::create($bonus);
        }
    }
}