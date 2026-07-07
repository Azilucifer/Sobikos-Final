<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Room;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Validation\ValidationException;

class KamarApiController extends Controller
{
    /**
     * GET /api/kamars
     * Menampilkan semua data kamar (rooms) dalam format JSON.
     * Mendukung query parameter: ?status=tersedia / ?status=penuh
     */
    public function index(Request $request): JsonResponse
    {
        $query = Room::with(['boardingHouse:id,name,slug,address,city_id', 'boardingHouse.city:id,name']);

        // Filter berdasarkan status ketersediaan (opsional)
        if ($request->has('status')) {
            if ($request->status === 'tersedia') {
                $query->where('is_available', true);
            } elseif ($request->status === 'penuh') {
                $query->where('is_available', false);
            }
        }

        $rooms = $query->latest()->get();

        // Transform ke format response yang diminta (alias Indonesia)
        $data = $rooms->map(function ($room) {
            return [
                'id'               => $room->id,
                'nama_kamar'       => $room->name,
                'harga'            => $room->price_per_month,
                'harga_format'     => 'Rp ' . number_format($room->price_per_month, 0, ',', '.'),
                'tipe_kamar'       => $room->room_type,
                'luas_m2'          => $room->square_feet,
                'kapasitas'        => $room->capacity,
                'status_tersedia'  => $room->is_available ? true : false,
                'nama_kos'         => $room->boardingHouse->name ?? null,
                'alamat_kos'       => $room->boardingHouse->address ?? null,
                'kota'             => $room->boardingHouse->city->name ?? null,
            ];
        });

        return response()->json([
            'success' => true,
            'message' => 'Data kamar berhasil diambil.',
            'total'   => $data->count(),
            'data'    => $data,
        ], 200);
    }

    /**
     * GET /api/kamars/{id}
     * Menampilkan detail satu kamar berdasarkan ID.
     */
    public function show($id): JsonResponse
    {
        $room = Room::with(['boardingHouse:id,name,slug,address,city_id', 'boardingHouse.city:id,name', 'bonuses'])
                    ->find($id);

        if (!$room) {
            return response()->json([
                'success' => false,
                'message' => 'Kamar tidak ditemukan.',
            ], 404);
        }

        $data = [
            'id'               => $room->id,
            'nama_kamar'       => $room->name,
            'harga'            => $room->price_per_month,
            'harga_format'     => 'Rp ' . number_format($room->price_per_month, 0, ',', '.'),
            'tipe_kamar'       => $room->room_type,
            'luas_m2'          => $room->square_feet,
            'kapasitas'        => $room->capacity,
            'status_tersedia'  => $room->is_available ? true : false,
            'nama_kos'         => $room->boardingHouse->name ?? null,
            'alamat_kos'       => $room->boardingHouse->address ?? null,
            'kota'             => $room->boardingHouse->city->name ?? null,
            'fasilitas'        => $room->bonuses->pluck('name')->toArray(),
        ];

        return response()->json([
            'success' => true,
            'message' => 'Detail kamar berhasil diambil.',
            'data'    => $data,
        ], 200);
    }

    /**
     * POST /api/kamars
     * Menambahkan kamar baru ke database.
     */
    public function store(Request $request): JsonResponse
    {
        try {
            $validated = $request->validate([
                'boarding_house_id' => 'required|integer|exists:boarding_houses,id',
                'nama_kamar'        => 'required|string|max:255',
                'harga'             => 'required|numeric|min:0',
                'tipe_kamar'        => 'nullable|string|max:100',
                'luas_m2'           => 'nullable|numeric|min:0',
                'kapasitas'         => 'nullable|integer|min:1',
                'status_tersedia'   => 'nullable|boolean',
            ]);

            $room = Room::create([
                'boarding_house_id' => $validated['boarding_house_id'],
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
                    'status_tersedia' => $room->is_available,
                ],
            ], 201);

        } catch (ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal. Periksa data yang dikirim.',
                'errors'  => $e->errors(),
            ], 422);
        }
    }
}
