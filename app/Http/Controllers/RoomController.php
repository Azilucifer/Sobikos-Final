<?php

namespace App\Http\Controllers;

use App\Models\BoardingHouse;
use App\Models\Bonus;
use App\Models\Room;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class RoomController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        $rooms = Room::with('boardingHouse')
            ->when(! $user->isAdmin(), function ($query) use ($user) {
                $query->whereHas('boardingHouse', fn ($q) => $q->where('user_id', $user->id));
            })
            ->latest()
            ->get();

        return view('admin.rooms.index', compact('rooms'));
    }

    public function create()
    {
        $user = Auth::user();

        $boardingHouses = BoardingHouse::when(! $user->isAdmin(), fn ($q) => $q->where('user_id', $user->id))
            ->orderBy('name')
            ->get();

        $bonuses = Bonus::when(! $user->isAdmin(), fn ($q) => $q->where('user_id', $user->id))
            ->orderBy('name')
            ->get();

        return view('admin.rooms.create', compact('boardingHouses', 'bonuses'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'              => ['required', 'string', 'max:255'],
            'boarding_house_id' => ['required', 'integer', 'exists:boarding_houses,id'],
            'room_type'         => ['required', 'string', 'max:100'],
            'square_feet'       => ['required', 'numeric', 'min:1'],
            'capacity'          => ['required', 'integer', 'min:1'],
            'price_per_month'   => ['required', 'integer', 'min:1'],
            'is_available'      => ['required', 'boolean'],
            'bonus_ids'         => ['nullable', 'array'],
            'bonus_ids.*'       => ['integer', 'exists:bonuses,id'],
            'images'            => ['nullable', 'array'],
            'images.*'          => ['image', 'mimes:jpeg,png,jpg,webp', 'max:4096'],
        ]);

        $user = Auth::user();
        $boardingHouse = BoardingHouse::findOrFail($validated['boarding_house_id']);

        if (! $user->ownsOrIsAdmin($boardingHouse->user_id)) {
            abort(403, 'Anda tidak berhak menambahkan kamar pada kos ini.');
        }

        $allowedBonusIds = [];
        if (! empty($validated['bonus_ids'])) {
            $allowedBonusIds = Bonus::whereIn('id', $validated['bonus_ids'])
                ->when(! $user->isAdmin(), fn ($q) => $q->where('user_id', $user->id))
                ->pluck('id')
                ->all();
        }

        DB::transaction(function () use ($request, $validated, $allowedBonusIds) {
            $room = Room::create([
                'name'              => $validated['name'],
                'boarding_house_id' => $validated['boarding_house_id'],
                'room_type'         => $validated['room_type'],
                'square_feet'       => $validated['square_feet'],
                'capacity'          => $validated['capacity'],
                'price_per_month'   => $validated['price_per_month'],
                'is_available'      => $validated['is_available'],
            ]);

            if (! empty($allowedBonusIds)) {
                $room->bonuses()->attach($allowedBonusIds);
            }

            if ($request->hasFile('images')) {
                foreach ($request->file('images') as $image) {
                    $path = $image->store('rooms', 'public');
                    $room->images()->create(['image' => $path]);
                }
            }
        });

        return redirect()->route('rooms.index')
            ->with('success', 'Kamar berhasil ditambahkan.');
    }

    public function edit(Room $room)
    {
        $user = Auth::user();

        if (! $user->ownsOrIsAdmin($room->boardingHouse->user_id)) {
            abort(403, 'Anda tidak berhak mengubah kamar ini.');
        }

        $boardingHouses = BoardingHouse::when(! $user->isAdmin(), fn ($q) => $q->where('user_id', $user->id))
            ->orderBy('name')
            ->get();

        $bonuses = Bonus::when(! $user->isAdmin(), fn ($q) => $q->where('user_id', $user->id))
            ->orderBy('name')
            ->get();

        $selectedBonuses = $room->bonuses->pluck('id')->toArray();

        return view('admin.rooms.edit', compact('room', 'boardingHouses', 'bonuses', 'selectedBonuses'));
    }

    public function update(Request $request, Room $room)
    {
        $user = Auth::user();

        if (! $user->ownsOrIsAdmin($room->boardingHouse->user_id)) {
            abort(403, 'Anda tidak berhak mengubah kamar ini.');
        }

        $validated = $request->validate([
            'name'              => ['required', 'string', 'max:255'],
            'boarding_house_id' => ['required', 'integer', 'exists:boarding_houses,id'],
            'room_type'         => ['required', 'string', 'max:100'],
            'square_feet'       => ['required', 'numeric', 'min:1'],
            'capacity'          => ['required', 'integer', 'min:1'],
            'price_per_month'   => ['required', 'integer', 'min:1'],
            'is_available'      => ['required', 'boolean'],
            'bonus_ids'         => ['nullable', 'array'],
            'bonus_ids.*'       => ['integer', 'exists:bonuses,id'],
            'images'            => ['nullable', 'array'],
            'images.*'          => ['image', 'mimes:jpeg,png,jpg,webp', 'max:4096'],
        ]);

        $newBoardingHouse = BoardingHouse::findOrFail($validated['boarding_house_id']);
        if (! $user->ownsOrIsAdmin($newBoardingHouse->user_id)) {
            abort(403, 'Anda tidak dapat memindahkan kamar ke kos milik pengguna lain.');
        }

        $allowedBonusIds = [];
        if (! empty($validated['bonus_ids'])) {
            $allowedBonusIds = Bonus::whereIn('id', $validated['bonus_ids'])
                ->when(! $user->isAdmin(), fn ($q) => $q->where('user_id', $user->id))
                ->pluck('id')
                ->all();
        }

        DB::transaction(function () use ($request, $room, $validated, $allowedBonusIds) {
            $room->update([
                'name'              => $validated['name'],
                'boarding_house_id' => $validated['boarding_house_id'],
                'room_type'         => $validated['room_type'],
                'square_feet'       => $validated['square_feet'],
                'capacity'          => $validated['capacity'],
                'price_per_month'   => $validated['price_per_month'],
                'is_available'      => $validated['is_available'],
            ]);

            $room->bonuses()->sync($allowedBonusIds);

            if ($request->hasFile('images')) {
                foreach ($request->file('images') as $image) {
                    $path = $image->store('rooms', 'public');
                    $room->images()->create(['image' => $path]);
                }
            }
        });

        return redirect()->route('rooms.index')
            ->with('success', 'Data kamar berhasil diperbarui.');
    }

    public function destroy(Room $room)
    {
        if (! Auth::user()->ownsOrIsAdmin($room->boardingHouse->user_id)) {
            abort(403, 'Anda tidak berhak menghapus kamar ini.');
        }

        $hasActiveBooking = Transaction::where('room_id', $room->id)
            ->whereIn('payment_status', ['pending', 'paid'])
            ->exists();

        if ($hasActiveBooking) {
            return redirect()->route('rooms.index')
                ->with('error', 'Kamar tidak dapat dihapus karena masih memiliki transaksi aktif.');
        }

        foreach ($room->images as $img) {
            if ($img->image) {
                Storage::disk('public')->delete($img->image);
            }
        }

        $room->delete();

        return redirect()->route('rooms.index')
            ->with('success', 'Kamar berhasil dihapus.');
    }
}
