@extends('layouts.admin')

@section('header', 'Ringkasan operasional')

@section('content')
    {{-- Kartu Metrik Utama (Permukaan Netral + 1 Fokus Aksen pada Antrean Verifikasi) --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
        {{-- 1. Pemasukan Bersih --}}
        <x-ui.card class="p-5 flex flex-col justify-between gap-3">
            <span class="text-xs font-medium text-muted-foreground">Pemasukan bersih diterima</span>
            <p class="text-2xl font-semibold tracking-tight text-foreground tabular-nums">
                Rp {{ number_format($totalRevenue, 0, ',', '.') }}
            </p>
            <p class="text-xs text-muted-foreground tabular-nums">
                @if(($totalReceivable ?? 0) > 0)
                    Piutang sisa DP: <span class="font-medium text-amber-800">Rp {{ number_format($totalReceivable, 0, ',', '.') }}</span>
                @else
                    Seluruh transaksi aktif telah lunas
                @endif
            </p>
        </x-ui.card>

        {{-- 2. Menunggu Konfirmasi (Satu-satunya kartu yang diberi aksen bila > 0) --}}
        <x-ui.card class="p-5 flex flex-col justify-between gap-3 {{ $pendingTransactions > 0 ? 'border-primary/40 bg-accent/50' : '' }}">
            <div class="flex items-center justify-between gap-2">
                <span class="text-xs font-medium {{ $pendingTransactions > 0 ? 'text-primary' : 'text-muted-foreground' }}">Menunggu konfirmasi</span>
                @if($pendingTransactions > 0)
                    <span class="size-2 rounded-full bg-primary" aria-hidden="true"></span>
                @endif
            </div>
            <p class="text-2xl font-semibold tracking-tight text-foreground tabular-nums">
                {{ $pendingTransactions }}
            </p>
            <div>
                @if($pendingTransactions > 0)
                    <a href="{{ route('transactions.index') }}" class="text-xs font-medium text-primary hover:underline">
                        Verifikasi bukti pembayaran &rarr;
                    </a>
                @else
                    <p class="text-xs text-muted-foreground">Tidak ada antrean tertunda</p>
                @endif
            </div>
        </x-ui.card>

        {{-- 3. Okupansi Kamar --}}
        <x-ui.card class="p-5 flex flex-col justify-between gap-3">
            <span class="text-xs font-medium text-muted-foreground">Okupansi pintu kamar</span>
            <div class="flex items-baseline gap-2">
                <p class="text-2xl font-semibold tracking-tight text-foreground tabular-nums">
                    {{ $occupiedRooms }}
                </p>
                <span class="text-sm text-muted-foreground tabular-nums">/ {{ $totalAllRooms }} terisi</span>
            </div>
            <p class="text-xs text-muted-foreground tabular-nums">
                Tersedia {{ $availableRooms }} kamar kosong siap sewa
            </p>
        </x-ui.card>

        {{-- 4. Properti & Total Pesanan --}}
        <x-ui.card class="p-5 flex flex-col justify-between gap-3">
            <span class="text-xs font-medium text-muted-foreground">Properti dikelola</span>
            <p class="text-2xl font-semibold tracking-tight text-foreground tabular-nums">
                {{ $totalKos }}
            </p>
            <p class="text-xs text-muted-foreground tabular-nums">
                Total {{ $totalTransactions }} riwayat transaksi tercatat
            </p>
        </x-ui.card>
    </div>

    {{-- Tabel Transaksi Terbaru --}}
    <x-ui.card class="overflow-hidden">
        <div class="px-6 py-4 border-b border-border flex items-center justify-between gap-4">
            <div>
                <h2 class="text-base font-semibold text-foreground">Pemesanan terbaru</h2>
                <p class="text-xs text-muted-foreground mt-0.5">Lima pengajuan sewa terakhir pada properti Anda.</p>
            </div>
            <x-ui.button href="{{ route('transactions.index') }}" variant="outline" size="sm">
                Lihat semua transaksi
            </x-ui.button>
        </div>

        @if($latestTransactions->count() > 0)
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="bg-muted/60 border-b border-border text-xs text-muted-foreground">
                        <tr>
                            <th class="px-6 py-3 font-medium">Kode</th>
                            <th class="px-6 py-3 font-medium">Penyewa</th>
                            <th class="px-6 py-3 font-medium">Properti & kamar</th>
                            <th class="px-6 py-3 font-medium">Nilai sewa</th>
                            <th class="px-6 py-3 font-medium">Status</th>
                            <th class="px-6 py-3 font-medium text-right">Tanggal pengajuan</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-border">
                        @foreach($latestTransactions as $trx)
                            <tr class="hover:bg-secondary/40 transition-colors">
                                <td class="px-6 py-4 font-mono text-xs font-medium text-foreground tabular-nums whitespace-nowrap">
                                    <a href="{{ route('transactions.show', $trx) }}" class="text-primary hover:underline">
                                        {{ $trx->code }}
                                    </a>
                                </td>
                                <td class="px-6 py-4">
                                    <p class="font-medium text-foreground">{{ $trx->name }}</p>
                                    <p class="text-xs text-muted-foreground">{{ $trx->email }}</p>
                                </td>
                                <td class="px-6 py-4">
                                    <p class="font-medium text-foreground">{{ $trx->boardingHouse->name ?? '-' }}</p>
                                    <p class="text-xs text-muted-foreground">{{ $trx->room->name ?? '-' }}</p>
                                </td>
                                <td class="px-6 py-4 font-medium text-foreground tabular-nums whitespace-nowrap">
                                    Rp {{ number_format($trx->total_amount, 0, ',', '.') }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    @if($trx->payment_status === 'paid' && $trx->payment_type === 'DP' && $trx->remaining_amount > 0)
                                        <x-ui.badge variant="warning">DP diterima</x-ui.badge>
                                    @elseif($trx->payment_status === 'paid')
                                        <x-ui.badge variant="success">Lunas</x-ui.badge>
                                    @elseif($trx->payment_status === 'pending')
                                        <x-ui.badge variant="warning">Menunggu</x-ui.badge>
                                    @else
                                        <x-ui.badge variant="destructive">Dibatalkan</x-ui.badge>
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-right whitespace-nowrap tabular-nums">
                                    <p class="text-sm text-foreground">{{ $trx->created_at->format('d M Y') }}</p>
                                    <p class="text-xs text-muted-foreground">{{ $trx->created_at->format('H:i') }} WIB</p>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="p-8 text-center text-sm text-muted-foreground">
                Belum ada transaksi penyewaan kamar yang masuk.
            </div>
        @endif
    </x-ui.card>
@endsection
