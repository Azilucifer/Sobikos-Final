<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Transaction extends Model
{
    use HasFactory; 
    // SAYA SUDAH HAPUS 'SoftDeletes' DI SINI BIAR GAK ERROR DATABASE

    protected $fillable = [
        // --- KOLOM LAMA ---
        'code',
        'user_id',
        'boarding_house_id', 
        'room_id',
        'name',              
        'email',
        'phone_number',
        'payment_method',
        'payment_status',
        'start_date',
        'duration',
        'total_amount',
        'transaction_date',
        'snap_token',     

        // --- KOLOM BARU (WAJIB ADA UNTUK FITUR BARU) ---
        'end_date',          // Tanggal selesai ngekos
        'payment_proof',     // Path foto bukti bayar
        'payment_type',      // Pilihan 'FULL' atau 'DP'
        'remaining_amount',  // Sisa tagihan (kalau DP)
    ];

    // --- RELASI (TIDAK PERLU DIUBAH) ---
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function boardingHouse(): BelongsTo
    {
        return $this->belongsTo(BoardingHouse::class);
    }

    public function room(): BelongsTo
    {
        return $this->belongsTo(Room::class);
    }
}