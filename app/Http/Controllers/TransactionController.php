<?php

namespace App\Http\Controllers;

use App\Models\BoardingHouse;
use App\Models\Room;
use App\Models\Transaction;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class TransactionController extends Controller
{
    public function store(Request $request, $slug, $roomSlug)
    {
        $validated = $request->validate([
            'phone_number'   => ['required', 'string', 'regex:/^[0-9+\-\s]{8,20}$/'],
            'start_date'     => ['required', 'date', 'after_or_equal:today'],
            'end_date'       => ['required', 'date', 'after:start_date'],
            'payment_method' => ['required', 'in:BNI,QRIS,CASH'],
            'payment_type'   => ['required', 'in:FULL,DP'],
            'payment_proof'  => ['required_if:payment_method,BNI,QRIS', 'nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:2048'],
        ]);

        $boardingHouse = BoardingHouse::where('slug', $slug)->firstOrFail();

        $startDate = Carbon::parse($validated['start_date'])->startOfDay();
        $endDate = Carbon::parse($validated['end_date'])->startOfDay();
        $days = (int) $startDate->diffInDays($endDate);

        if ($days < 1) {
            return redirect()->back()
                ->withInput()
                ->withErrors(['end_date' => 'Tanggal selesai sewa harus minimal 1 hari setelah tanggal mulai.']);
        }

        $user = Auth::user();

        $created = DB::transaction(function () use ($request, $validated, $boardingHouse, $roomSlug, $startDate, $endDate, $days, $user) {
            $room = Room::where('id', $roomSlug)
                ->where('boarding_house_id', $boardingHouse->id)
                ->lockForUpdate()
                ->firstOrFail();

            $isActiveTenantExtending = ! $room->is_available && Transaction::where('room_id', $room->id)
                ->where('user_id', $user->id)
                ->where('payment_status', 'paid')
                ->whereDate('end_date', '>=', now()->toDateString())
                ->exists();

            if (! $room->is_available && ! $isActiveTenantExtending) {
                return false;
            }

            $totalAmount = (int) ceil(($room->price_per_month / 30) * $days);
            $remainingAmount = $validated['payment_type'] === 'DP'
                ? (int) floor($totalAmount * 0.5)
                : 0;

            $proofPath = $request->hasFile('payment_proof')
                ? $request->file('payment_proof')->store('assets/bukti_bayar', 'public')
                : null;

            do {
                $code = 'TRX-'.now()->format('Ymd').'-'.strtoupper(Str::random(5));
            } while (Transaction::where('code', $code)->exists());

            Transaction::create([
                'code'              => $code,
                'user_id'           => $user->id,
                'boarding_house_id' => $boardingHouse->id,
                'room_id'           => $room->id,
                'name'              => $user->name,
                'email'             => $user->email,
                'phone_number'      => $validated['phone_number'],
                'payment_method'    => $validated['payment_method'],
                'payment_status'    => 'pending',
                'start_date'        => $startDate->toDateString(),
                'end_date'          => $endDate->toDateString(),
                'duration'          => $days,
                'total_amount'      => $totalAmount,
                'transaction_date'  => now()->toDateString(),
                'payment_type'      => $validated['payment_type'],
                'remaining_amount'  => $remainingAmount,
                'payment_proof'     => $proofPath,
            ]);

            $room->update(['is_available' => false]);

            if (empty($user->phone_number)) {
                $user->update(['phone_number' => $validated['phone_number']]);
            }

            return true;
        });

        if (! $created) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Kamar ini sudah terisi atau sedang diproses untuk penyewa lain.');
        }

        return redirect()->route('front.my_bookings')
            ->with('success', 'Pengajuan sewa berhasil dikirim. Kamar telah diamankan sambil menunggu konfirmasi pengelola.');
    }

    public function index()
    {
        $user = Auth::user();

        $transactions = Transaction::with(['user', 'room', 'boardingHouse'])
            ->when(! $user->isAdmin(), function ($query) use ($user) {
                $query->whereHas('room.boardingHouse', fn ($q) => $q->where('user_id', $user->id));
            })
            ->latest()
            ->get();

        return view('admin.transactions.index', compact('transactions'));
    }

    public function show(Transaction $transaction)
    {
        $transaction->load(['user', 'room.boardingHouse', 'boardingHouse']);

        if (! Auth::user()->ownsOrIsAdmin($transaction->room->boardingHouse->user_id)) {
            abort(403, 'Anda tidak berhak melihat transaksi ini.');
        }

        return view('admin.transactions.show', compact('transaction'));
    }

    public function update(Request $request, Transaction $transaction)
    {
        $transaction->load('room.boardingHouse');

        if (! Auth::user()->ownsOrIsAdmin($transaction->room->boardingHouse->user_id)) {
            abort(403, 'Anda tidak berhak mengubah transaksi ini.');
        }

        $validated = $request->validate([
            'payment_status' => ['required', 'in:pending,paid,failed'],
            'action'         => ['nullable', 'in:settle_dp'],
        ]);

        DB::transaction(function () use ($validated, $transaction) {
            $newStatus = $validated['payment_status'];
            $isSettlingDp = $newStatus === 'paid'
                && $transaction->payment_type === 'DP'
                && (($validated['action'] ?? null) === 'settle_dp' || $transaction->payment_status === 'paid');

            if ($isSettlingDp) {
                $transaction->update([
                    'payment_status'   => 'paid',
                    'payment_type'     => 'FULL',
                    'remaining_amount' => 0,
                ]);
            } elseif ($newStatus === 'paid' && $transaction->payment_type === 'FULL') {
                $transaction->update([
                    'payment_status'   => 'paid',
                    'remaining_amount' => 0,
                ]);
            } else {
                // Jika verifikasi awal DP (pending -> paid), tetap pertahankan payment_type = 'DP' & remaining_amount
                $transaction->update([
                    'payment_status' => $newStatus,
                ]);
            }

            $room = $transaction->room;
            if ($room) {
                if ($newStatus === 'paid') {
                    $room->update(['is_available' => false]);
                } elseif ($newStatus === 'failed') {
                    $hasOtherActive = Transaction::where('room_id', $room->id)
                        ->where('id', '!=', $transaction->id)
                        ->whereIn('payment_status', ['pending', 'paid'])
                        ->exists();

                    if (! $hasOtherActive) {
                        $room->update(['is_available' => true]);
                    }
                }
            }
        });

        return redirect()->back()
            ->with('success', 'Status transaksi dan ketersediaan kamar berhasil diperbarui.');
    }

    public function destroy(Transaction $transaction)
    {
        $transaction->load('room.boardingHouse');

        if (! Auth::user()->ownsOrIsAdmin($transaction->room->boardingHouse->user_id)) {
            abort(403, 'Anda tidak berhak menghapus transaksi ini.');
        }

        DB::transaction(function () use ($transaction) {
            $room = $transaction->room;

            if ($transaction->payment_proof && Storage::disk('public')->exists($transaction->payment_proof)) {
                Storage::disk('public')->delete($transaction->payment_proof);
            }

            $transaction->delete();

            if ($room) {
                $hasOtherActive = Transaction::where('room_id', $room->id)
                    ->whereIn('payment_status', ['pending', 'paid'])
                    ->exists();

                if (! $hasOtherActive) {
                    $room->update(['is_available' => true]);
                }
            }
        });

        return redirect()->route('transactions.index')
            ->with('success', 'Data transaksi berhasil dihapus.');
    }
}
