<?php

namespace App\Http\Controllers;

use App\Models\City;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CityController extends Controller
{
    public function index()
    {
        $cities = City::withCount('boardingHouses')->latest()->get();

        return view('admin.cities.index', compact('cities'));
    }

    public function create()
    {
        return view('admin.cities.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255', 'unique:cities,name'],
        ]);

        City::create([
            'name' => $validated['name'],
            'slug' => Str::slug($validated['name']),
        ]);

        return redirect()->route('cities.index')
            ->with('success', 'Data kota berhasil ditambahkan.');
    }

    public function edit(City $city)
    {
        return view('admin.cities.edit', compact('city'));
    }

    public function update(Request $request, City $city)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255', 'unique:cities,name,'.$city->id],
        ]);

        $city->update([
            'name' => $validated['name'],
            'slug' => Str::slug($validated['name']),
        ]);

        return redirect()->route('cities.index')
            ->with('success', 'Data kota berhasil diperbarui.');
    }

    public function destroy(City $city)
    {
        if ($city->boardingHouses()->exists()) {
            return redirect()->route('cities.index')
                ->with('error', 'Kota tidak dapat dihapus karena masih digunakan oleh properti kos aktif.');
        }

        $city->delete();

        return redirect()->route('cities.index')
            ->with('success', 'Data kota berhasil dihapus.');
    }
}
