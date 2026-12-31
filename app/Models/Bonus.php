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
     * Daftar ikon SVG standar fasilitas hunian SobiKos.
     *
     * @return array<string, string>
     */
    public static function availableIcons(): array
    {
        return [
            'wifi'        => 'WiFi / Internet',
            'ac'          => 'Pendingin Ruangan (AC)',
            'bath'        => 'Kamar Mandi / Air Panas',
            'bed'         => 'Kasur / Tempat Tidur',
            'wardrobe'    => 'Lemari Pakaian',
            'parking'     => 'Area Parkir',
            'kitchen'     => 'Dapur / Kulkas',
            'laundry'     => 'Laundry / Ruang Cuci',
            'security'    => 'Keamanan / CCTV 24 Jam',
            'desk'        => 'Meja Kerja / Belajar',
            'water'       => 'Air Bersih / PDAM',
            'electricity' => 'Listrik / Token',
            'sparkles'    => 'Fasilitas Umum Lainnya',
        ];
    }

    public static function resolveDefaultIcon(string $name): string
    {
        $lower = strtolower($name);

        return match (true) {
            str_contains($lower, 'wifi') || str_contains($lower, 'internet') => 'wifi',
            str_contains($lower, 'ac') || str_contains($lower, 'pendingin') => 'ac',
            str_contains($lower, 'mandi') || str_contains($lower, 'toilet') || str_contains($lower, 'water heater') => 'bath',
            str_contains($lower, 'kasur') || str_contains($lower, 'bed') => 'bed',
            str_contains($lower, 'lemari') || str_contains($lower, 'pakaian') => 'wardrobe',
            str_contains($lower, 'parkir') || str_contains($lower, 'motor') || str_contains($lower, 'mobil') => 'parking',
            str_contains($lower, 'dapur') || str_contains($lower, 'masak') || str_contains($lower, 'kulkas') => 'kitchen',
            str_contains($lower, 'laundry') || str_contains($lower, 'cuci') => 'laundry',
            str_contains($lower, 'cctv') || str_contains($lower, 'keamanan') || str_contains($lower, 'akses 24') => 'security',
            str_contains($lower, 'meja') || str_contains($lower, 'kerja') || str_contains($lower, 'belajar') => 'desk',
            str_contains($lower, 'listrik') || str_contains($lower, 'token') => 'electricity',
            str_contains($lower, 'air') || str_contains($lower, 'pdam') => 'water',
            default => 'sparkles',
        };
    }
}
