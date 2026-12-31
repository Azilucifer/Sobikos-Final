<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BoardingHouseImage extends Model
{
    use HasFactory;

    public const MAX_PER_BOARDING_HOUSE = 10;

    public const AREA_LABELS = [
        'Tampak Luar',
        'Area Parkir',
        'Kamar Mandi',
        'Dapur Bersama',
        'Ruang Umum',
        'Koridor',
        'Area Jemur',
        'Kamar',
        'Lainnya',
    ];

    protected $fillable = [
        'boarding_house_id',
        'image',
        'label',
        'sort_order',
    ];

    public function boardingHouse(): BelongsTo
    {
        return $this->belongsTo(BoardingHouse::class);
    }
}
