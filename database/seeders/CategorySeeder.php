<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Kategori berdasarkan Tipe Penghuni (Sesuai Revisi)
        $categories = [
            [
                'name' => 'Kos Putra',
                'slug' => 'kos-putra',
                'image' => 'icon-boy.png', // Nanti bisa diganti lewat Admin
            ],
            [
                'name' => 'Kos Putri',
                'slug' => 'kos-putri',
                'image' => 'icon-girl.png',
            ],
            [
                'name' => 'Kos Campur',
                'slug' => 'kos-campur',
                'image' => 'icon-mixed.png',
            ],
            [
                'name' => 'Kos Pasutri',
                'slug' => 'kos-pasutri',
                'image' => 'icon-couple.png',
            ],
            
        ];

        foreach ($categories as $cat) {
            Category::create([
                'name' => $cat['name'],
                'slug' => Str::slug($cat['name']),
                'image' => $cat['image'],
            ]);
        }
    }
}