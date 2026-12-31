<?php

namespace App\Http\Controllers;

use App\Models\BoardingHouse;
use App\Models\Room;
use App\Models\Testimonial;
use App\Models\Transaction;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BookingController extends Controller
{
    public function create($slug, Room $room)
    {
        $boardingHouse = BoardingHouse::with('city')->where('slug', $slug)->firstOrFail();

        if ($room->boarding_house_id !== $boardingHouse->id) {
            abort(404);
        }

        $activeExtensionTransaction = Transaction::where('room_id', $room->id)
            ->where('user_id', Auth::id())
            ->where('payment_status', 'paid')
            ->whereDate('end_date', '>=', now()->toDateString())
            ->latest('end_date')
            ->first();

        if (! $room->is_available && ! $activeExtensionTransaction) {
            return redirect()->route('front.details', $slug)
                ->with('error', 'Kamar ini sedang terisi atau dalam proses pemesanan penyewa lain.');
        }

        $today = now()->startOfDay();
        $requestedStart = request('start_date');

        if ($requestedStart) {
            $parsed = Carbon::parse($requestedStart)->startOfDay();
            $suggestedStartDate = ($parsed->lt($today) ? $today : $parsed)->toDateString();
        } elseif ($activeExtensionTransaction && $activeExtensionTransaction->end_date) {
            $nextDate = Carbon::parse($activeExtensionTransaction->end_date)->addDay()->startOfDay();
            $suggestedStartDate = ($nextDate->lt($today) ? $today : $nextDate)->toDateString();
        } else {
            $suggestedStartDate = $today->toDateString();
        }

        return view('front.booking', compact(
            'boardingHouse',
            'room',
            'activeExtensionTransaction',
            'suggestedStartDate'
        ));
    }

    public function index()
    {
        $transactions = Transaction::where('user_id', Auth::id())
            ->with(['room', 'boardingHouse.city', 'boardingHouse.user'])
            ->latest()
            ->get();

        return view('front.my_bookings', compact('transactions'));
    }

    public function invoice(Transaction $transaction)
    {
        $transaction->load(['room', 'boardingHouse.city', 'boardingHouse.user', 'user']);

        $isOwnerOrAdmin = Auth::user()->ownsOrIsAdmin($transaction->boardingHouse->user_id);
        if (($transaction->user_id !== Auth::id() && ! $isOwnerOrAdmin) || $transaction->payment_status !== 'paid') {
            abort(403, 'Kwitansi hanya tersedia untuk transaksi yang sudah disetujui.');
        }

        return view('front.invoice', compact('transaction'));
    }

    public function review(Transaction $transaction)
    {
        if ($transaction->user_id !== Auth::id() || $transaction->payment_status !== 'paid') {
            abort(403, 'Anda tidak berhak memberikan ulasan pada transaksi ini.');
        }

        $existingTestimonial = Testimonial::where('transaction_id', $transaction->id)->first();

        return view('front.review', compact('transaction', 'existingTestimonial'));
    }

    public function saveReview(Request $request, Transaction $transaction)
    {
        if ($transaction->user_id !== Auth::id() || $transaction->payment_status !== 'paid') {
            abort(403, 'Anda tidak berhak memberikan ulasan pada transaksi ini.');
        }

        $validated = $request->validate([
            'rating'  => ['required', 'integer', 'min:1', 'max:5'],
            'content' => ['required', 'string', 'max:500'],
        ]);

        Testimonial::updateOrCreate(
            ['transaction_id' => $transaction->id],
            [
                'boarding_house_id' => $transaction->boarding_house_id,
                'user_id'           => Auth::id(),
                'rating'            => $validated['rating'],
                'content'           => $validated['content'],
            ]
        );

        return redirect()->route('front.details', $transaction->boardingHouse->slug)
            ->with('success', 'Ulasan Anda berhasil disimpan.');
    }
}
