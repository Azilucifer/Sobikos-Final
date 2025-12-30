<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Testimonial extends Model
{
    use HasFactory; 

    protected $fillable = [
        'user_id',
        'boarding_house_id',
        'transaction_id', // <--- TAMBAHKAN INI (WAJIB!)
        'rating',
        'content',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function boardingHouse()
    {
        return $this->belongsTo(BoardingHouse::class);
    }
    
    public function transaction()
    {
        return $this->belongsTo(Transaction::class);
    }
}