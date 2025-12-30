<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\BoardingHouse;
use App\Models\Transaction;
use App\Models\Room; 
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        // ==========================
        // GROUP 1: DATA ASET (BARIS ATAS)
        // ==========================

        // 1. Total Kos (Kartu Biru)
        $totalKos = BoardingHouse::where('user_id', $user->id)->count();

        // Siapkan Query Dasar Room (Milik User)
        $roomsQuery = Room::whereHas('boardingHouse', function($query) use ($user) {
            $query->where('user_id', $user->id);
        });

        // 2. Total Semua Kamar (Kartu Indigo/Ungu) - BARU DITAMBAHKAN
        $totalAllRooms = $roomsQuery->count(); 

        // 3. Status Kamar (Kartu Rose/Merah Muda)
        $occupiedRooms = $roomsQuery->clone()->where('is_available', false)->count(); // Terisi
        $availableRooms = $roomsQuery->clone()->where('is_available', true)->count(); // Kosong


        // ==========================
        // GROUP 2: DATA TRANSAKSI (BARIS BAWAH)
        // ==========================

        // Siapkan Query Dasar Transaksi (Milik User)
        $transactionsQuery = Transaction::whereHas('room.boardingHouse', function($query) use ($user) {
            $query->where('user_id', $user->id);
        });

        // 4. Total Transaksi (Kartu Kuning)
        $totalTransactions = $transactionsQuery->count();
        
        // 5. Transaksi Pending (Kartu Orange) - BARU DITAMBAHKAN
        // Ini penting buat notifikasi admin kalau ada kerjaan baru
        $pendingTransactions = $transactionsQuery->clone()
                                ->where('payment_status', 'pending')
                                ->count();

        // 6. Total Revenue (Kartu Hijau)
        // Hanya hitung yang PAID (Lunas)
        $totalRevenue = $transactionsQuery->clone()
                            ->where('payment_status', 'paid') 
                            ->sum('total_amount');


        // ==========================
        // GROUP 3: TABEL DATA (LIST BAWAH)
        // ==========================
        
        // 7. Ambil 5 Transaksi Terakhir - BARU DITAMBAHKAN
        $latestTransactions = $transactionsQuery->clone()
                                ->latest()
                                ->limit(5)
                                ->with(['user', 'room']) // Load relasi user & room biar query ringan
                                ->get();

        // Kirim semua variabel ke View
        return view('dashboard', compact(
            'totalKos', 
            'totalAllRooms',       // <--- Baru
            'occupiedRooms', 
            'availableRooms',
            'totalTransactions', 
            'pendingTransactions', // <--- Baru
            'totalRevenue',
            'latestTransactions'   // <--- Baru
        ));
    }
}