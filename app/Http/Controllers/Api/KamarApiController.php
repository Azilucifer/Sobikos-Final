<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\BoardingHouse;
use App\Models\Room;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class KamarApiController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = Room::with(['boardingHouse:id,name,slug,address,city_id', 'boardingHouse.city:id,name']);

        if ($request->has('status')) {
            if ($request->status === 'tersedia') {
                $query->where('is_available', true);
            } elseif ($request->status === 'penuh') {
                $query->where('is_available', false);
            }
        }

        $rooms = $query->latest()->get();

        $data = $rooms->map(function ($room) {
            return [
                'id'              => $room->id,
                'nama_kamar'      => $room->name,
                'harga'           => $room->price_per_month,
                'harga_format'    => 'Rp '.number_format($room->price_per_month, 0, ',', '.'),
                'tipe_kamar'      => $room->room_type,
                'luas_m2'         => $room->square_feet,
                'kapasitas'       => $room->capacity,
                'status_tersedia' => (bool) $room->is_available,
                'nama_kos'        => $room->boardingHouse->name ?? null,
                'alamat_kos'      => $room->boardingHouse->address ?? null,
                'kota'            => $room->boardingHouse->city->name ?? null,
            ];
        });

        return response()->json([
            'success' => true,
            'message' => 'Data kamar berhasil diambil.',
            'total'   => $data->count(),
            'data'    => $data,
        ], 200);
    }

    public function show($id): JsonResponse
    {
        $room = Room::with(['boardingHouse:id,name,slug,address,city_id', 'boardingHouse.city:id,name', 'bonuses'])
            ->find($id);

        if (! $room) {
            return response()->json([
                'success' => false,
                'message' => 'Kamar tidak ditemukan.',
            ], 404);
        }

        $data = [
            'id'              => $room->id,
            'nama_kamar'      => $room->name,
            'harga'           => $room->price_per_month,
            'harga_format'    => 'Rp '.number_format($room->price_per_month, 0, ',', '.'),
            'tipe_kamar'      => $room->room_type,
            'luas_m2'         => $room->square_feet,
            'kapasitas'       => $room->capacity,
            'status_tersedia' => (bool) $room->is_available,
            'nama_kos'        => $room->boardingHouse->name ?? null,
            'alamat_kos'      => $room->boardingHouse->address ?? null,
            'kota'            => $room->boardingHouse->city->name ?? null,
            'fasilitas'       => $room->bonuses->pluck('name')->toArray(),
        ];

        return response()->json([
            'success' => true,
            'message' => 'Detail kamar berhasil diambil.',
            'data'    => $data,
        ], 200);
    }

    public function store(Request $request): JsonResponse
    {
        $user = $this->resolveAuthenticatedUser($request);

        if (! $user) {
            return response()->json([
                'success' => false,
                'message' => 'Autentikasi diperlukan untuk menambahkan data kamar.',
            ], 401);
        }

        if (! $user->isManager()) {
            return response()->json([
                'success' => false,
                'message' => 'Hanya pemilik kos atau administrator yang dapat menambahkan kamar.',
            ], 403);
        }

        try {
            $validated = $request->validate([
                'boarding_house_id' => ['required', 'integer', 'exists:boarding_houses,id'],
                'nama_kamar'        => ['required', 'string', 'max:255'],
                'harga'             => ['required', 'integer', 'min:1'],
                'tipe_kamar'        => ['nullable', 'string', 'max:100'],
                'luas_m2'           => ['nullable', 'numeric', 'min:0'],
                'kapasitas'         => ['nullable', 'integer', 'min:1'],
                'status_tersedia'   => ['nullable', 'boolean'],
            ]);

            $boardingHouse = BoardingHouse::findOrFail($validated['boarding_house_id']);

            if (! $user->ownsOrIsAdmin($boardingHouse->user_id)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Anda tidak berhak menambahkan kamar pada properti kos milik pengguna lain.',
                ], 403);
            }

            $room = Room::create([
                'boarding_house_id' => $boardingHouse->id,
                'name'              => $validated['nama_kamar'],
                'price_per_month'   => $validated['harga'],
                'room_type'         => $validated['tipe_kamar'] ?? 'Standard',
                'square_feet'       => $validated['luas_m2'] ?? 0,
                'capacity'          => $validated['kapasitas'] ?? 1,
                'is_available'      => $validated['status_tersedia'] ?? true,
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Kamar berhasil ditambahkan.',
                'data'    => [
                    'id'              => $room->id,
                    'nama_kamar'      => $room->name,
                    'harga'           => $room->price_per_month,
                    'status_tersedia' => (bool) $room->is_available,
                ],
            ], 201);
        } catch (ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal. Periksa kembali data yang dikirim.',
                'errors'  => $e->errors(),
            ], 422);
        }
    }

    private function resolveAuthenticatedUser(Request $request): ?User
    {
        if (Auth::check()) {
            return Auth::user();
        }

        $email = $request->getUser();
        $password = $request->getPassword();

        if ($email && $password !== null) {
            $user = User::where('email', $email)->first();
            if ($user && Hash::check($password, $user->password)) {
                return $user;
            }
        }

        return null;
    }
}
