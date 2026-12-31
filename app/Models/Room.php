<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Room extends Model
{
    use HasFactory; 

    // Kita pastikan semua kolom yang diurus Controller ada disini
    protected $fillable = [
        'boarding_house_id',
        'name',
        'room_type',
        'square_feet',
        'capacity',
        'price_per_month',
        'is_available', // <--- PENTING: Biar status Tersedia/Penuh bisa disimpan
    ];

    protected $casts = [
        'is_available' => 'boolean',
    ];

    // Relasi ke Kos (Boarding House)
    public function boardingHouse()
    {
        return $this->belongsTo(BoardingHouse::class);
    }

    // Relasi ke Foto Kamar (RoomImage)
    public function images()
    {
        return $this->hasMany(RoomImage::class);
    }

    // Relasi ke Fasilitas (Bonus)
    public function bonuses()
    {
        return $this->belongsToMany(Bonus::class, 'room_bonuses');
    }

    // Relasi ke Transaksi Sewa
    public function transactions()
    {
        return $this->hasMany(Transaction::class);
    }
}