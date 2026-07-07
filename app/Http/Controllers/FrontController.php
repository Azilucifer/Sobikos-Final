<?php

namespace App\Http\Controllers;

use App\Models\BoardingHouse;
use App\Models\Category;
use App\Models\City;
use App\Models\Testimonial; 
use Illuminate\Http\Request;

class FrontController extends Controller
{
    public function index()
    {
        $cities = City::all();
        $categories = Category::all();
        
        // Ambil data kos, lengkap dengan kota, kategori, dan kamar
        $boardingHouses = BoardingHouse::with(['city', 'category', 'rooms'])
                            ->latest()
                            ->get();

        $testimonials = Testimonial::with(['boardingHouse', 'user'])
                            ->latest()
                            ->take(5) 
                            ->get();

        return view('front.index', compact('cities', 'categories', 'boardingHouses', 'testimonials'));
    }

    public function details($slug)
    {
        $boardingHouse = BoardingHouse::where('slug', $slug)
                            ->with(['rooms.bonuses', 'category', 'city', 'testimonials.user']) 
                            ->firstOrFail();

        return view('front.details', compact('boardingHouse'));
    }

    // --- TAMBAHAN BARU: FITUR KATEGORI ---
    public function category($slug)
    {
        // 1. Cari dulu Kategori berdasarkan Slug-nya (misal: 'kos-putra')
        $category = Category::where('slug', $slug)->firstOrFail();

        // 2. Ambil semua BoardingHouse yang punya category_id sama dengan kategori tadi
        $boardingHouses = BoardingHouse::where('category_id', $category->id)
                            ->with(['city', 'category', 'rooms']) // Load relasi biar lengkap
                            ->latest()
                            ->get();

        // 3. Lempar ke View baru (nanti kita bikin view-nya)
        return view('front.category', compact('category', 'boardingHouses'));
    }

    // --- TUGAS 1: HALAMAN PETA LOKASI ---
    public function map()
    {
        return view('front.map');
    }
}