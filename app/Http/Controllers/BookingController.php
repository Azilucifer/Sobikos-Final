<?php

namespace App\Http\Controllers;

use App\Models\BoardingHouse;
use App\Models\Room;
use App\Models\Transaction;
use App\Models\Testimonial; 
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BookingController extends Controller
{
    // --- BAGIAN BOOKING (TIDAK BERUBAH) ---

    public function create($slug, Room $room)
    {
        $user = Auth::user();

        // 1. Cek Profil Lengkap
        if (empty($user->phone_number) || empty($user->avatar)) {
            return redirect()->route('profile.edit')
                             ->with('error', 'Halo! Mohon lengkapi Foto Profil dan Nomor WA dulu sebelum booking ya.');
        }

        // 2. Cek Ketersediaan
        if (!$room->is_available) {
            return redirect()->back()
                             ->with('error', 'Yah, telat! 😭 Kamar ini baru saja dipesan orang lain atau sedang penuh.');
        }

        $boardingHouse = BoardingHouse::where('slug', $slug)->firstOrFail();
        
        if($room->boarding_house_id != $boardingHouse->id) {
            abort(404);
        }

        return view('front.booking', compact('boardingHouse', 'room'));
    }

    public function store(Request $request, $slug, Room $room)
    {
        $request->validate([
            'start_date'   => 'required|date',
            'duration'     => 'required|integer|min:1',
            'phone_number' => 'required|numeric', 
        ]);

        // Double Check Ketersediaan
        if (!$room->is_available) {
            return redirect()->route('front.details', $slug)
                             ->with('error', 'Maaf banget, kamar ini sudah tidak tersedia saat kamu menekan tombol booking.');
        }

        $boardingHouse = BoardingHouse::where('slug', $slug)->firstOrFail();
        $totalAmount = $room->price_per_month * $request->duration;

        Transaction::create([
            'code'              => 'TRX-' . mt_rand(10000, 99999),
            'user_id'           => Auth::id(),
            'room_id'           => $room->id,
            'boarding_house_id' => $boardingHouse->id,
            'name'              => Auth::user()->name,
            'email'             => Auth::user()->email,
            'phone_number'      => $request->phone_number, 
            'start_date'        => $request->start_date,
            'duration'          => $request->duration,
            'total_amount'      => $totalAmount,
            'transaction_date'  => now(),
            'payment_status'    => 'pending', 
            'payment_method'    => 'manual',
        ]);

        return redirect()->route('front.my_bookings')
                         ->with('success', 'Booking Berhasil! Silakan lakukan pembayaran.');
    }

    public function index()
    {
        $transactions = Transaction::where('user_id', Auth::id())
                            ->with(['room', 'boardingHouse'])
                            ->latest()
                            ->get();

        return view('front.my_bookings', compact('transactions'));
    }

    // --- BAGIAN TESTIMONI (UPGRADED) 🚀 ---
    
    public function review(Transaction $transaction)
    {
        // Validasi Kepemilikan & Status Bayar
        if($transaction->user_id != Auth::id() || $transaction->payment_status != 'paid') {
            abort(403, 'Anda tidak berhak mereview transaksi ini.');
        }

        // CEK APAKAH SUDAH PERNAH REVIEW?
        // Kita kirim data review lama (jika ada) ke view agar bisa diedit
        $existingTestimonial = Testimonial::where('transaction_id', $transaction->id)->first();

        return view('front.review', compact('transaction', 'existingTestimonial'));
    }

    public function saveReview(Request $request, Transaction $transaction)
    {
        $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'content' => 'required|string|max:500',
        ]);

        if($transaction->user_id != Auth::id()) {
            abort(403);
        }

        // LOGIKA SAKTI: updateOrCreate ⚡
        // Cari data berdasarkan 'transaction_id'.
        // Jika ketemu -> Update. Jika tidak -> Create baru.
        Testimonial::updateOrCreate(
            [
                'transaction_id' => $transaction->id // Kunci pencarian (Unique Key)
            ],
            [
                'boarding_house_id' => $transaction->boarding_house_id,
                'user_id'           => Auth::id(),
                'rating'            => $request->rating,
                'content'           => $request->content,
            ]
        );

        return redirect()->route('front.details', $transaction->boardingHouse->slug)
                         ->with('success', 'Terima kasih! Ulasanmu berhasil disimpan.');
    }
}