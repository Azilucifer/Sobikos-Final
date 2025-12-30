<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Str; // Import Helper String

class City extends Model
{
    use HasFactory;

    // Kolom mana saja yang boleh diisi manual
    protected $fillable = [
        'name',
        'slug',
    ];

    // Otomatis buat Slug saat nama kota diisi (Opsional tapi keren)
    // Mutator: Setiap set Name, otomatis set Slug
    public function setNameAttribute($value)
    {
        $this->attributes['name'] = $value;
        $this->attributes['slug'] = Str::slug($value);
    }
}