<?php

namespace App\Http\Controllers;

use App\Models\BoardingHouse;
use App\Models\Category;
use App\Models\City;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class BoardingHouseController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        $boardingHouses = BoardingHouse::with(['city', 'category'])
            ->withCount('rooms')
            ->when(! $user->isAdmin(), fn ($query) => $query->where('user_id', $user->id))
            ->latest()
            ->get();

        return view('admin.boarding_houses.index', compact('boardingHouses'));
    }

    public function create()
    {
        $cities = City::orderBy('name')->get();
        $categories = Category::orderBy('name')->get();

        return view('admin.boarding_houses.create', compact('cities', 'categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'        => ['required', 'string', 'max:255'],
            'thumbnail'   => ['required', 'image', 'mimes:jpeg,png,jpg,webp', 'max:10240'],
            'city_id'     => ['required', 'integer', 'exists:cities,id'],
            'category_id' => ['required', 'integer', 'exists:categories,id'],
            'description' => ['required', 'string'],
            'address'     => ['required', 'string'],
        ]);

        $thumbnailPath = $request->file('thumbnail')->store('boarding_houses', 'public');

        BoardingHouse::create([
            'name'        => $validated['name'],
            'slug'        => BoardingHouse::generateUniqueSlug($validated['name']),
            'thumbnail'   => $thumbnailPath,
            'city_id'     => $validated['city_id'],
            'category_id' => $validated['category_id'],
            'description' => $validated['description'],
            'address'     => $validated['address'],
            'user_id'     => Auth::id(),
        ]);

        return redirect()->route('boarding-houses.index')
            ->with('success', 'Properti kos berhasil ditambahkan.');
    }

    public function edit(BoardingHouse $boardingHouse)
    {
        if (! Auth::user()->ownsOrIsAdmin($boardingHouse->user_id)) {
            abort(403, 'Anda tidak berhak mengubah properti kos ini.');
        }

        $cities = City::orderBy('name')->get();
        $categories = Category::orderBy('name')->get();

        return view('admin.boarding_houses.edit', compact('boardingHouse', 'cities', 'categories'));
    }

    public function update(Request $request, BoardingHouse $boardingHouse)
    {
        if (! Auth::user()->ownsOrIsAdmin($boardingHouse->user_id)) {
            abort(403, 'Anda tidak berhak mengubah properti kos ini.');
        }

        $validated = $request->validate([
            'name'        => ['required', 'string', 'max:255'],
            'thumbnail'   => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:10240'],
            'city_id'     => ['required', 'integer', 'exists:cities,id'],
            'category_id' => ['required', 'integer', 'exists:categories,id'],
            'description' => ['required', 'string'],
            'address'     => ['required', 'string'],
        ]);

        $payload = [
            'name'        => $validated['name'],
            'city_id'     => $validated['city_id'],
            'category_id' => $validated['category_id'],
            'description' => $validated['description'],
            'address'     => $validated['address'],
        ];

        if ($validated['name'] !== $boardingHouse->name) {
            $payload['slug'] = BoardingHouse::generateUniqueSlug($validated['name'], $boardingHouse->id);
        }

        if ($request->hasFile('thumbnail')) {
            if ($boardingHouse->thumbnail) {
                Storage::disk('public')->delete($boardingHouse->thumbnail);
            }
            $payload['thumbnail'] = $request->file('thumbnail')->store('boarding_houses', 'public');
        }

        $boardingHouse->update($payload);

        return redirect()->route('boarding-houses.index')
            ->with('success', 'Data kos berhasil diperbarui.');
    }

    public function destroy(BoardingHouse $boardingHouse)
    {
        if (! Auth::user()->ownsOrIsAdmin($boardingHouse->user_id)) {
            abort(403, 'Anda tidak berhak menghapus properti kos ini.');
        }

        $hasActiveBookings = Transaction::where('boarding_house_id', $boardingHouse->id)
            ->whereIn('payment_status', ['pending', 'paid'])
            ->exists();

        if ($hasActiveBookings) {
            return redirect()->route('boarding-houses.index')
                ->with('error', 'Kos tidak dapat dihapus karena masih memiliki transaksi aktif atau menunggu konfirmasi.');
        }

        if ($boardingHouse->thumbnail) {
            Storage::disk('public')->delete($boardingHouse->thumbnail);
        }

        $boardingHouse->delete();

        return redirect()->route('boarding-houses.index')
            ->with('success', 'Properti kos berhasil dihapus.');
    }
}
