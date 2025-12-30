<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class BoardingHouse extends Model
{
    use HasFactory; 

    protected $fillable = [
        'name',
        'slug',
        'thumbnail',
        'description',
        'address',
        'city_id',
        'category_id',
        'user_id',
    ];

    public function setNameAttribute($value)
    {
        $this->attributes['name'] = $value;
        $this->attributes['slug'] = Str::slug($value);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function city()
    {
        return $this->belongsTo(City::class);
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function rooms()
    {
        return $this->hasMany(Room::class);
    }
    
    public function testimonials()
    {
        return $this->hasMany(Testimonial::class);
    }
}