<?php

namespace App\Http\Controllers;

use App\Models\BoardingHouse;
use App\Models\Bonus;
use App\Models\Room;
use App\Models\RoomImage; 
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class RoomController extends Controller
{
    public function index()
    {
        // FILTER: Hanya tampilkan kamar dari kos milik user yang login
        $rooms = Room::with('boardingHouse')
                    ->whereHas('boardingHouse', function($query){
                        $query->where('user_id', Auth::id());
                    })->latest()->get();
        
        return view('admin.rooms.index', compact('rooms'));
    }

    public function create()
    {
        // FILTER: Hanya tampilkan daftar kos milik sendiri
        $boardingHouses = BoardingHouse::where('user_id', Auth::id())->get();

        // REVISI PENTING DI SINI! 🛠️
        // Dulu: Bonus::all(); (Salah, bikin data double/muncul punya orang lain)
        // Sekarang: Filter berdasarkan user_id login
        $bonuses = Bonus::where('user_id', Auth::id())->get();
        
        return view('admin.rooms.create', compact('boardingHouses', 'bonuses'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'              => 'required|string|max:255',
            'boarding_house_id' => 'required|exists:boarding_houses,id',
            'room_type'         => 'required|string',
            'square_feet'       => 'required|numeric',
            'capacity'          => 'required|integer',
            'price_per_month'   => 'required|integer',
            'is_available'      => 'required|boolean', 
        ]);

        // KEAMANAN: Cek apakah boarding_house_id milik user ini?
        $boardingHouse = BoardingHouse::find($request->boarding_house_id);
        if ($boardingHouse->user_id != Auth::id()) {
            abort(403, 'Anda tidak berhak menambahkan kamar di kos ini.');
        }

        DB::transaction(function () use ($request) {
            $room = Room::create([
                'name'              => $request->name,
                'boarding_house_id' => $request->boarding_house_id,
                'room_type'         => $request->room_type,
                'square_feet'       => $request->square_feet,
                'capacity'          => $request->capacity,
                'price_per_month'   => $request->price_per_month,
                'is_available'      => $request->is_available, 
            ]);

            if ($request->has('bonus_ids')) {
                $room->bonuses()->attach($request->bonus_ids);
            }

            // Upload Foto
            if ($request->hasFile('images')) {
                foreach ($request->file('images') as $image) {
                    $path = $image->store('rooms', 'public');
                    $room->images()->create(['image' => $path]);
                }
            }
        });

        return redirect()->route('rooms.index')->with('success', 'Kamar berhasil dibuat!');
    }

    public function edit(Room $room)
    {
        // KEAMANAN: Cek apakah kamar ini milik user yang login?
        if($room->boardingHouse->user_id != Auth::id()) {
            abort(403);
        }
        
        // FILTER: Dropdown kos hanya punya sendiri
        $boardingHouses = BoardingHouse::where('user_id', Auth::id())->get();

        // REVISI PENTING DI SINI JUGA! 🛠️
        // Filter fasilitas biar yang muncul cuma punya sendiri
        $bonuses = Bonus::where('user_id', Auth::id())->get();
        
        $selectedBonuses = $room->bonuses->pluck('id')->toArray();

        return view('admin.rooms.edit', compact('room', 'boardingHouses', 'bonuses', 'selectedBonuses'));
    }

    public function update(Request $request, Room $room)
    {
        // KEAMANAN: Cek kepemilikan sebelum update
        if($room->boardingHouse->user_id != Auth::id()) {
            abort(403);
        }

        $request->validate([
            'name'              => 'required|string|max:255',
            'boarding_house_id' => 'required|exists:boarding_houses,id',
            'room_type'         => 'required|string',
            'square_feet'       => 'required|numeric',
            'capacity'          => 'required|integer',
            'price_per_month'   => 'required|integer',
            'is_available'      => 'required|boolean', 
        ]);

        // KEAMANAN: Cek pemindahan kos
        $newBoardingHouse = BoardingHouse::find($request->boarding_house_id);
        if ($newBoardingHouse->user_id != Auth::id()) {
            abort(403, 'Anda tidak bisa memindahkan kamar ke kos orang lain.');
        }

        DB::transaction(function () use ($request, $room) {
            $room->update([
                'name'              => $request->name,
                'boarding_house_id' => $request->boarding_house_id,
                'room_type'         => $request->room_type,
                'square_feet'       => $request->square_feet,
                'capacity'          => $request->capacity,
                'price_per_month'   => $request->price_per_month,
                'is_available'      => $request->is_available, 
            ]);

            $room->bonuses()->sync($request->bonus_ids ?? []);

            // Upload Foto
            if ($request->hasFile('images')) {
                foreach ($request->file('images') as $image) {
                    $path = $image->store('rooms', 'public');
                    $room->images()->create(['image' => $path]);
                }
            }
        });

        return redirect()->route('rooms.index')->with('success', 'Data kamar berhasil diperbarui!');
    }

    public function destroy(Room $room)
    {
        // KEAMANAN: Cek kepemilikan sebelum hapus
        if($room->boardingHouse->user_id != Auth::id()) {
            abort(403);
        }

        $room->delete();
        return redirect()->route('rooms.index')->with('success', 'Kamar dihapus.');
    }
}