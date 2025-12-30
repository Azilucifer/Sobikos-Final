<?php

namespace Database\Seeders;

use App\Models\City;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CitySeeder extends Seeder
{
    public function run(): void
    {
        $cities = [
            'Jakarta Pusat', 'Jakarta Selatan', 'Jakarta Barat', 'Jakarta Timur', 'Jakarta Utara',
            'Kota Bogor', 'Kabupaten Bogor', 'Kota Depok',
            'Kota Tangerang', 'Tangerang Selatan', 'Kabupaten Tangerang',
            'Kota Bekasi', 'Kabupaten Bekasi',
        ];

        foreach ($cities as $city) {
            City::firstOrCreate([
                'name' => $city,
                'slug' => Str::slug($city), // Slug otomatis
            ]);
        }
    }
}