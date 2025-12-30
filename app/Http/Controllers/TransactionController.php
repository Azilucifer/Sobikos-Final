<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use App\Models\Room;
use App\Models\BoardingHouse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage; // Wajib buat hapus/cek gambar
use Carbon\Carbon; // Wajib buat hitung tanggal

class TransactionController extends Controller
{
    // =================================================================
    // BAGIAN 1: CUSTOMER / PENYEWA (LOGIKA BOOKING BARU)
    // =================================================================

    // Method ini yang dipanggil saat user klik "AJUKAN SEWA"
    public function store(Request $request, $slug, $roomSlug)
    {
        // 1. Validasi Input (Sesuai Form Baru)
        $request->validate([
            'phone_number'   => 'required|numeric',
            'start_date'     => 'required|date',
            // UPDATE: Hapus 'after:start_date' supaya bisa booking 1 hari (tanggal sama)
            'end_date'       => 'required|date', 
            'payment_method' => 'required|in:BNI,QRIS,CASH',
            'payment_type'   => 'required|in:FULL,DP',
            // Gambar wajib diupload kalau bukan CASH
            'payment_proof'  => 'required_if:payment_method,BNI,QRIS|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        // 2. Ambil Data Kamar & Kos
        // Pastikan parameter di route web.php sesuai ($slug, $roomSlug)
        $boardingHouse = BoardingHouse::where('slug', $slug)->firstOrFail();
        $room = Room::where('id', $roomSlug)->firstOrFail();

        // 3. Cek Ketersediaan Kamar (Biar gak double booking)
        if (!$room->is_available) {
            return redirect()->back()->with('error', 'Maaf, kamar ini sudah terisi.');
        }

        // 4. Hitung Durasi & Total Harga (Logika Baru)
        $startDate = Carbon::parse($request->start_date);
        $endDate   = Carbon::parse($request->end_date);
        
        // Hitung selisih hari
        $days = $startDate->diffInDays($endDate); 

        // UPDATE: LOGIKA MINIMAL 1 HARI (Supaya harga tidak Rp 0)
        if ($days < 1) {
            $days = 1;
        }

        // Rumus: (Harga Per Bulan / 30) * Total Hari
        $pricePerDay = $room->price_per_month / 30;
        $totalAmount = ceil($days * $pricePerDay); // Bulatkan ke atas

        // 5. Hitung Sisa Bayar (Jika DP)
        $remainingAmount = 0;
        if ($request->payment_type === 'DP') {
            // Logika: User bayar 50% dulu, sisanya nanti
            // Total tagihan tetap Full, tapi sisa tagihan dicatat
            $remainingAmount = $totalAmount * 0.5; 
        }

        // 6. Proses Upload Gambar Bukti Bayar
        $proofPath = null;
        if ($request->hasFile('payment_proof')) {
            $proofPath = $request->file('payment_proof')->store('assets/bukti_bayar', 'public');
        }

        // 7. Simpan ke Database
        Transaction::create([
            'code'              => 'TRX-' . mt_rand(10000, 99999) . '-' . Carbon::now()->format('dmY'),
            'user_id'           => Auth::id(),
            'boarding_house_id' => $boardingHouse->id,
            'room_id'           => $room->id,
            'name'              => Auth::user()->name,
            'email'             => Auth::user()->email,
            'phone_number'      => $request->phone_number,
            'payment_method'    => $request->payment_method,
            'payment_status'    => 'pending', // Default Pending
            'start_date'        => $startDate,
            'end_date'          => $endDate,
            'duration'          => $days, // Simpan total hari yang benar
            'total_amount'      => $totalAmount,
            'payment_type'      => $request->payment_type,     // FULL / DP
            'remaining_amount'  => $remainingAmount,           // Sisa hutang
            'payment_proof'     => $proofPath,                 // Foto bukti
        ]);

        // ============================================================
        // UPDATE KRUSIAL: LANGSUNG KUNCI KAMAR SAAT BOOKING MASUK
        // ============================================================
        // Ini mencegah orang lain booking kamar yang sama saat admin belum verifikasi
        $room->update(['is_available' => false]); 

        // 8. Redirect Sukses
        return redirect()->route('front.index')->with('success', 'Booking Berhasil! Kamar telah diamankan untuk Anda sementara menunggu konfirmasi Admin.');
    }

    // =================================================================
    // BAGIAN 2: ADMIN / PEMILIK KOS (MANAJEMEN TRANSAKSI)
    // =================================================================

    public function index()
    {
        // Menampilkan transaksi milik kos user yang sedang login
        $transactions = Transaction::with(['user', 'room.boardingHouse'])
            ->whereHas('room.boardingHouse', function($query) {
                $query->where('user_id', Auth::id());
            })
            ->latest()
            ->get();

        return view('admin.transactions.index', compact('transactions'));
    }

    public function show(Transaction $transaction)
    {
        // Keamanan: Cek apakah transaksi ini milik kos admin yang login
        if ($transaction->room->boardingHouse->user_id != Auth::id()) {
            abort(403, 'Anda tidak berhak melihat transaksi ini.');
        }

        $transaction->load(['user', 'room', 'boardingHouse']);
        return view('admin.transactions.show', compact('transaction'));
    }

    public function update(Request $request, Transaction $transaction)
    {
        // Keamanan
        if ($transaction->room->boardingHouse->user_id != Auth::id()) {
            abort(403, 'Anda tidak berhak mengubah transaksi ini.');
        }

        // Validasi Status
        $request->validate([
            'payment_status' => 'required|in:pending,paid,failed'
        ]);

        // ============================================================
        // LOGIKA BARU: PELUNASAN DP & UPDATE STATUS
        // ============================================================
        
        // Jika admin kirim status 'paid', DAN transaksi sebelumnya adalah 'DP'
        // Maka kita anggap ini adalah pelunasan sisa pembayaran.
        if ($request->payment_status == 'paid' && $transaction->payment_type == 'DP') {
            $transaction->update([
                'payment_status'   => 'paid',
                'payment_type'     => 'FULL', // Ubah tipe jadi Lunas/Full
                'remaining_amount' => 0       // Nol-kan sisa hutang
            ]);
        } else {
            // Update status biasa (misal dari pending ke paid, atau pending ke failed)
            $transaction->update([
                'payment_status' => $request->payment_status
            ]);
        }

        // ============================================================
        // LOGIKA OTOMATIS: UPDATE KETERSEDIAAN KAMAR
        // ============================================================
        $room = $transaction->room;

        if ($room) {
            // Jika status PAID (Baik Lunas atau DP diterima) -> Kamar TETAP PENUH
            if ($request->payment_status == 'paid') {
                $room->update(['is_available' => false]);
            } 
            // Jika status FAILED (Ditolak) -> Kamar DIBUKA KEMBALI
            elseif ($request->payment_status == 'failed') {
                $room->update(['is_available' => true]);
            }
            // Jika status PENDING -> Biarkan sesuai kondisi awal (biasanya tertutup karena logic store)
        }

        return redirect()->back()
            ->with('success', 'Status transaksi diperbarui! Data pembayaran telah disesuaikan.');
    }

    public function destroy(Transaction $transaction)
    {
        // Keamanan
        if ($transaction->room->boardingHouse->user_id != Auth::id()) {
            abort(403, 'Anda tidak berhak menghapus transaksi ini.');
        }

        // 1. Buka kunci kamar sebelum hapus transaksi (Penting!)
        $room = $transaction->room;
        if($room) {
            $room->update(['is_available' => true]);
        }

        // 2. Hapus file bukti bayar dari penyimpanan (Opsional, biar bersih)
        if ($transaction->payment_proof && Storage::disk('public')->exists($transaction->payment_proof)) {
            Storage::disk('public')->delete($transaction->payment_proof);
        }

        // 3. Hapus data di database
        $transaction->delete();
        
        return redirect()->back()->with('success', 'Transaksi berhasil dihapus.');
    }
}