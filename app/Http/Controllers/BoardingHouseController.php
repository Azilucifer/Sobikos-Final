<?php

namespace App\Http\Controllers;

use App\Models\BoardingHouse;
use App\Models\Category;
use App\Models\City;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class BoardingHouseController extends Controller
{
    public function index()
    {
        // FILTER: Hanya tampilkan kos milik user yang sedang login
        $boardingHouses = BoardingHouse::where('user_id', Auth::id())->get();
        return view('admin.boarding_houses.index', compact('boardingHouses'));
    }

    public function create()
    {
        $cities = City::all();
        $categories = Category::all();
        return view('admin.boarding_houses.create', compact('cities', 'categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'thumbnail' => 'required|image|max:10240',
            'city_id' => 'required',
            'category_id' => 'required',
            'description' => 'required',
            'address' => 'required',
        ]);

        $data = $request->all();
        
        // Upload Gambar
        $data['thumbnail'] = $request->file('thumbnail')->store('boarding_houses', 'public');
        
        // Buat Slug
        $data['slug'] = Str::slug($request->name);
        
        // Otomatis set Pemilik = User yang Login
        $data['user_id'] = Auth::id();

        BoardingHouse::create($data);

        return redirect()->route('boarding-houses.index');
    }

    public function edit(BoardingHouse $boardingHouse)
    {
        // Keamanan: Cek apakah ini kos miliknya?
        if ($boardingHouse->user_id != Auth::id()) {
            abort(403);
        }

        $cities = City::all();
        $categories = Category::all();
        return view('admin.boarding_houses.edit', compact('boardingHouse', 'cities', 'categories'));
    }

    public function update(Request $request, BoardingHouse $boardingHouse)
    {
        // Keamanan
        if ($boardingHouse->user_id != Auth::id()) {
            abort(403);
        }

        $data = $request->all();

        if ($request->hasFile('thumbnail')) {
            $data['thumbnail'] = $request->file('thumbnail')->store('boarding_houses', 'public');
        }

        $data['slug'] = Str::slug($request->name);

        $boardingHouse->update($data);

        return redirect()->route('boarding-houses.index');
    }

    public function destroy(BoardingHouse $boardingHouse)
    {
        if ($boardingHouse->user_id != Auth::id()) {
            abort(403);
        }
        
        $boardingHouse->delete();
        return redirect()->route('boarding-houses.index');
    }
}