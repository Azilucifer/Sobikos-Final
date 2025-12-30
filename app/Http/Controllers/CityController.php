<?php

namespace App\Http\Controllers;

use App\Models\City;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CityController extends Controller
{
    /**
     * Tampilkan semua daftar kota (READ)
     */
    public function index()
    {
        $cities = City::latest()->get();
        return view('admin.cities.index', compact('cities'));
    }

    /**
     * Tampilkan formulir tambah kota (CREATE)
     */
    public function create()
    {
        return view('admin.cities.create');
    }

    /**
     * Simpan data kota baru ke database (STORE)
     */
    public function store(Request $request)
    {
        // 1. Validasi (Cuma Nama saja)
        $request->validate([
            'name' => 'required|string|max:255|unique:cities,name',
        ]);

        // 2. Simpan ke Database (Tanpa Image)
        City::create([
            'name' => $request->name,
            'slug' => Str::slug($request->name),
        ]);

        return redirect()->route('cities.index')->with('success', 'City created successfully!');
    }

    /**
     * Tampilkan formulir edit kota (EDIT)
     */
    public function edit(City $city)
    {
        return view('admin.cities.edit', compact('city'));
    }

    /**
     * Update data kota di database (UPDATE)
     */
    public function update(Request $request, City $city)
    {
        // 1. Validasi
        $request->validate([
            'name' => 'required|string|max:255|unique:cities,name,' . $city->id,
        ]);

        // 2. Update Data (Tanpa Image)
        $city->update([
            'name' => $request->name,
            'slug' => Str::slug($request->name),
        ]);

        return redirect()->route('cities.index')->with('success', 'City updated successfully!');
    }

    /**
     * Hapus kota dari database (DESTROY)
     */
    public function destroy(City $city)
    {
        // Langsung hapus data (Gak perlu hapus file gambar lagi)
        $city->delete();

        return redirect()->route('cities.index')->with('success', 'City deleted successfully!');
    }
}