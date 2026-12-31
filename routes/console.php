<?php

use App\Models\Room;
use App\Models\Transaction;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Artisan::command('sobikos:release-expired-rooms', function () {
    $today = now()->toDateString();

    $expiredRoomIds = Room::where('is_available', false)
        ->whereDoesntHave('transactions', function ($q) use ($today) {
            $q->where('payment_status', 'pending')
                ->orWhere(function ($paid) use ($today) {
                    $paid->where('payment_status', 'paid')
                        ->whereDate('end_date', '>=', $today);
                });
        })
        ->whereHas('transactions', function ($q) use ($today) {
            $q->where('payment_status', 'paid')
                ->whereDate('end_date', '<', $today);
        })
        ->pluck('id');

    $count = $expiredRoomIds->isNotEmpty()
        ? Room::whereIn('id', $expiredRoomIds)->update(['is_available' => true])
        : 0;

    $this->info("Released {$count} expired room(s).");
})->purpose('Otomatis membuka kembali ketersediaan kamar yang masa sewanya telah berakhir');

Schedule::command('sobikos:release-expired-rooms')->daily();
