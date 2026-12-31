<?php

namespace App\Http\Controllers;

use App\Models\BoardingHouse;
use App\Models\Room;
use App\Models\Transaction;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $isAdmin = $user->isAdmin();

        $totalKos = BoardingHouse::when(! $isAdmin, fn ($q) => $q->where('user_id', $user->id))->count();

        $roomsQuery = Room::when(! $isAdmin, function ($query) use ($user) {
            $query->whereHas('boardingHouse', fn ($q) => $q->where('user_id', $user->id));
        });

        $totalAllRooms = $roomsQuery->count();
        $occupiedRooms = $roomsQuery->clone()->where('is_available', false)->count();
        $availableRooms = $roomsQuery->clone()->where('is_available', true)->count();

        $transactionsQuery = Transaction::when(! $isAdmin, function ($query) use ($user) {
            $query->whereHas('room.boardingHouse', fn ($q) => $q->where('user_id', $user->id));
        });

        $totalTransactions = $transactionsQuery->count();

        $pendingTransactions = $transactionsQuery->clone()
            ->where('payment_status', 'pending')
            ->count();

        $paidQuery = $transactionsQuery->clone()->where('payment_status', 'paid');

        // Hanya hitung uang riil yang sudah masuk (total tagihan dikurangi sisa piutang DP)
        $totalRevenue = (int) $paidQuery->clone()
            ->selectRaw('COALESCE(SUM(total_amount - remaining_amount), 0) as net_revenue')
            ->value('net_revenue');

        $totalReceivable = (int) $paidQuery->clone()->sum('remaining_amount');

        $latestTransactions = $transactionsQuery->clone()
            ->latest()
            ->limit(5)
            ->with(['user', 'room', 'boardingHouse'])
            ->get();

        return view('dashboard', compact(
            'totalKos',
            'totalAllRooms',
            'occupiedRooms',
            'availableRooms',
            'totalTransactions',
            'pendingTransactions',
            'totalRevenue',
            'totalReceivable',
            'latestTransactions'
        ));
    }
}
