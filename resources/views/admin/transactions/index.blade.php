@extends('layouts.admin')

@section('header', 'Transaksi sewa')

@section('content')
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h2 class="text-base font-semibold text-foreground">Daftar pemesanan kamar</h2>
            <p class="text-sm text-muted-foreground">Periksa bukti pembayaran, setujui pengajuan sewa, dan konfirmasi pelunasan uang muka.</p>
        </div>
        <x-ui.badge variant="secondary" class="self-start sm:self-auto tabular-nums">
            {{ $transactions->count() }} transaksi
        </x-ui.badge>
    </div>

    @if($transactions->count() > 0)
        <x-ui.table>
            <thead class="bg-muted/60 border-b border-border text-xs text-muted-foreground">
                <tr>
                    <th scope="col" class="px-6 py-3.5 font-medium">Kode</th>
                    <th scope="col" class="px-6 py-3.5 font-medium">Penyewa</th>
                    <th scope="col" class="px-6 py-3.5 font-medium">Properti & kamar</th>
                    <th scope="col" class="px-6 py-3.5 font-medium">Nilai sewa</th>
                    <th scope="col" class="px-6 py-3.5 font-medium">Status</th>
                    <th scope="col" class="px-6 py-3.5 font-medium text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-border">
                @foreach($transactions as $trx)
                    <tr class="hover:bg-secondary/40 transition-colors">
                        <td class="px-6 py-4 font-mono text-xs font-medium text-foreground tabular-nums whitespace-nowrap">
                            {{ $trx->code }}
                        </td>
                        <td class="px-6 py-4">
                            <p class="font-medium text-foreground">{{ $trx->name }}</p>
                            <p class="text-xs text-muted-foreground">{{ $trx->email }}</p>
                        </td>
                        <td class="px-6 py-4">
                            <p class="font-medium text-foreground">{{ $trx->boardingHouse->name ?? '-' }}</p>
                            <p class="text-xs text-muted-foreground tabular-nums">{{ $trx->room->name ?? '-' }} &bull; {{ $trx->duration }} hari</p>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap tabular-nums">
                            <p class="font-medium text-foreground">Rp {{ number_format($trx->total_amount, 0, ',', '.') }}</p>
                            @if($trx->remaining_amount > 0)
                                <p class="text-xs text-amber-800">Sisa DP: Rp {{ number_format($trx->remaining_amount, 0, ',', '.') }}</p>
                            @endif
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
                        <td class="px-6 py-4 text-right whitespace-nowrap">
                            <x-ui.button href="{{ route('transactions.show', $trx) }}" variant="outline" size="sm">
                                Rincian
                            </x-ui.button>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </x-ui.table>
    @else
        <x-ui.empty
            title="Belum ada transaksi masuk"
            description="Pesanan sewa kamar dari penyewa akan tampil secara otomatis pada tabel ini."
        />
    @endif
@endsection
