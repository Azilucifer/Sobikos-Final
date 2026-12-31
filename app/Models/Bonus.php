<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Bonus extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'icon',
        'image',
        'name',
        'description',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Daftar lengkap ikon SVG standar fasilitas hunian SobiKos.
     *
     * @return array<string, string>
     */
    public static function availableIcons(): array
    {
        return [
            'wifi'         => 'WiFi / Internet',
            'ac'           => 'Pendingin Ruangan (AC)',
            'fan'          => 'Kipas Angin',
            'bath'         => 'Kamar Mandi Dalam',
            'water_heater' => 'Water Heater / Air Panas',
            'bed'          => 'Kasur / Tempat Tidur',
            'wardrobe'     => 'Lemari Pakaian',
            'desk'         => 'Meja Kerja / Belajar',
            'sofa'         => 'Ruang Tamu / Sofa',
            'tv'           => 'Televisi (TV)',
            'fridge'       => 'Kulkas',
            'kitchen'      => 'Dapur Bersama',
            'dispenser'    => 'Dispenser / Air Minum',
            'laundry'      => 'Mesin Cuci / Laundry',
            'drying_area'  => 'Area Jemur Pakaian',
            'parking'      => 'Parkir Motor',
            'car_parking'  => 'Parkir Mobil',
            'security'     => 'CCTV / Keamanan 24 Jam',
            'key_access'   => 'Akses 24 Jam / Kunci Mandiri',
            'balcony'      => 'Balkon / Teras',
            'window'       => 'Jendela / Ventilasi',
            'electricity'  => 'Listrik / Token',
            'water'        => 'Air Bersih / PDAM',
            'mushola'      => 'Mushola / Ruang Ibadah',
            'sparkles'     => 'Fasilitas Umum Lainnya',
        ];
    }

    public static function resolveDefaultIcon(string $name): string
    {
        $lower = strtolower($name);

        return match (true) {
            str_contains($lower, 'wifi') || str_contains($lower, 'internet') => 'wifi',
            str_contains($lower, 'kipas') || str_contains($lower, 'fan') => 'fan',
            str_contains($lower, 'ac') || str_contains($lower, 'pendingin') => 'ac',
            str_contains($lower, 'water heater') || str_contains($lower, 'air panas') => 'water_heater',
            str_contains($lower, 'mandi') || str_contains($lower, 'toilet') || str_contains($lower, 'kloset') => 'bath',
            str_contains($lower, 'kasur') || str_contains($lower, 'bed') || str_contains($lower, 'springbed') => 'bed',
            str_contains($lower, 'lemari') || str_contains($lower, 'pakaian') => 'wardrobe',
            str_contains($lower, 'sofa') || str_contains($lower, 'tamu') || str_contains($lower, 'lounge') => 'sofa',
            str_contains($lower, 'tv') || str_contains($lower, 'televisi') => 'tv',
            str_contains($lower, 'kulkas') || str_contains($lower, 'freezer') => 'fridge',
            str_contains($lower, 'dispenser') || str_contains($lower, 'galon') || str_contains($lower, 'minum') => 'dispenser',
            str_contains($lower, 'dapur') || str_contains($lower, 'masak') || str_contains($lower, 'kompor') => 'kitchen',
            str_contains($lower, 'jemur') => 'drying_area',
            str_contains($lower, 'laundry') || str_contains($lower, 'cuci') => 'laundry',
            str_contains($lower, 'mobil') => 'car_parking',
            str_contains($lower, 'parkir') || str_contains($lower, 'motor') => 'parking',
            str_contains($lower, 'akses 24') || str_contains($lower, 'kunci') || str_contains($lower, 'kartu') => 'key_access',
            str_contains($lower, 'cctv') || str_contains($lower, 'keamanan') || str_contains($lower, 'satpam') => 'security',
            str_contains($lower, 'balkon') || str_contains($lower, 'teras') => 'balcony',
            str_contains($lower, 'jendela') || str_contains($lower, 'ventilasi') => 'window',
            str_contains($lower, 'meja') || str_contains($lower, 'kerja') || str_contains($lower, 'belajar') || str_contains($lower, 'kursi') => 'desk',
            str_contains($lower, 'listrik') || str_contains($lower, 'token') => 'electricity',
            str_contains($lower, 'mushola') || str_contains($lower, 'ibadah') => 'mushola',
            str_contains($lower, 'air') || str_contains($lower, 'pdam') => 'water',
            default => 'sparkles',
        };
    }
}
