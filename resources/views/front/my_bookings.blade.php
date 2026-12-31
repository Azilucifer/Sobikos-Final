@extends('layouts.front')

@section('title', 'Pesanan Saya — SobiKos')

@section('content')
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
        <div class="mb-8 flex flex-col sm:flex-row sm:items-end justify-between gap-4">
            <div>
                <h1 class="text-2xl sm:text-3xl font-semibold tracking-tight text-foreground">Pesanan kamar saya</h1>
                <p class="mt-1 text-sm text-muted-foreground">Pantau status verifikasi pembayaran, rincian masa sewa, dan perpanjangan kamar.</p>
            </div>
            <x-ui.badge variant="secondary" class="self-start sm:self-auto tabular-nums">
                {{ $transactions->count() }} riwayat pesanan
            </x-ui.badge>
        </div>

        @if(session('success'))
            <x-ui.alert variant="success" title="Berhasil" class="mb-6">
                {{ session('success') }}
            </x-ui.alert>
        @endif

        @if(session('error'))
            <x-ui.alert variant="destructive" title="Perhatian" class="mb-6">
                {{ session('error') }}
            </x-ui.alert>
        @endif

        <div class="flex flex-col gap-5">
            @forelse($transactions as $trx)
                <x-ui.card class="p-5 sm:p-6 flex flex-col md:flex-row gap-5">
                    {{-- Thumbnail Kos --}}
                    <a href="{{ route('front.details', $trx->boardingHouse->slug) }}" class="w-full md:w-44 h-44 md:h-auto shrink-0 overflow-hidden rounded-lg border border-border bg-muted block">
                        <img src="{{ Storage::url($trx->boardingHouse->thumbnail) }}" alt="{{ $trx->boardingHouse->name }}" class="size-full object-cover">
                    </a>

                    <div class="flex-1 min-w-0 flex flex-col justify-between gap-4">
                        {{-- Baris Atas: Judul & Status --}}
                        <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-2">
                            <div class="min-w-0">
                                <div class="flex flex-wrap items-center gap-2 text-xs text-muted-foreground mb-1">
                                    <span class="font-mono tabular-nums text-foreground font-medium">{{ $trx->code }}</span>
                                    <span aria-hidden="true">&bull;</span>
                                    <span>{{ $trx->boardingHouse->city->name }}</span>
                                </div>
                                <h2 class="text-lg font-semibold text-foreground truncate">
                                    <a href="{{ route('front.details', $trx->boardingHouse->slug) }}" class="hover:text-primary transition-colors">
                                        {{ $trx->boardingHouse->name }}
                                    </a>
                                </h2>
                                <p class="text-sm text-muted-foreground mt-0.5">
                                    {{ $trx->room->name }} ({{ $trx->room->room_type }})
                                </p>
                            </div>

                            <div class="shrink-0">
                                @if($trx->payment_status === 'paid' && $trx->payment_type === 'DP' && $trx->remaining_amount > 0)
                                    <x-ui.badge variant="warning">DP diterima &bull; Belum lunas</x-ui.badge>
                                @elseif($trx->payment_status === 'paid')
                                    <x-ui.badge variant="success">Disetujui &bull; Lunas</x-ui.badge>
                                @elseif($trx->payment_status === 'pending')
                                    <x-ui.badge variant="warning">Menunggu konfirmasi</x-ui.badge>
                                @else
                                    <x-ui.badge variant="destructive">Dibatalkan</x-ui.badge>
                                @endif
                            </div>
                        </div>

                        {{-- Stepper Progres Status --}}
                        @php
                            $isFailed = $trx->payment_status === 'failed';
                            $isPaid = $trx->payment_status === 'paid';
                            $isFullPaid = $isPaid && (int) $trx->remaining_amount === 0;
                        @endphp
                        <ol class="grid grid-cols-3 gap-2 text-xs" aria-label="Progres status pesanan">
                            <li class="flex items-center gap-1.5 rounded-md border border-emerald-200 bg-emerald-50/70 px-2.5 py-1.5 text-emerald-900 font-medium">
                                <span class="size-1.5 rounded-full bg-emerald-600 shrink-0" aria-hidden="true"></span>
                                <span class="truncate">1. Diajukan</span>
                            </li>
                            <li class="flex items-center gap-1.5 rounded-md border px-2.5 py-1.5 font-medium {{ $isFailed ? 'border-red-200 bg-red-50/70 text-red-800' : ($isPaid ? 'border-emerald-200 bg-emerald-50/70 text-emerald-900' : 'border-amber-200 bg-amber-50/80 text-amber-900') }}">
                                <span class="size-1.5 rounded-full shrink-0 {{ $isFailed ? 'bg-red-600' : ($isPaid ? 'bg-emerald-600' : 'bg-amber-500') }}" aria-hidden="true"></span>
                                <span class="truncate">{{ $isFailed ? '2. Dibatalkan' : ($isPaid ? '2. Terverifikasi' : '2. Menunggu cek') }}</span>
                            </li>
                            <li class="flex items-center gap-1.5 rounded-md border px-2.5 py-1.5 font-medium {{ $isFullPaid ? 'border-emerald-200 bg-emerald-50/70 text-emerald-900' : ($isPaid ? 'border-amber-200 bg-amber-50/80 text-amber-900' : 'border-border bg-secondary/40 text-muted-foreground') }}">
                                <span class="size-1.5 rounded-full shrink-0 {{ $isFullPaid ? 'bg-emerald-600' : ($isPaid ? 'bg-amber-500' : 'bg-stone-300') }}" aria-hidden="true"></span>
                                <span class="truncate">{{ $isFullPaid ? '3. Lunas' : ($isPaid ? '3. DP diterima' : '3. Pelunasan') }}</span>
                            </li>
                        </ol>

                        {{-- Baris Tengah: Jadwal & Tagihan --}}
                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 rounded-lg border border-border bg-secondary/40 p-3.5 text-sm">
                            <div>
                                <p class="text-xs text-muted-foreground">Periode sewa</p>
                                <p class="font-medium text-foreground tabular-nums mt-0.5">
                                    {{ \Carbon\Carbon::parse($trx->start_date)->format('d M Y') }} &ndash; {{ $trx->end_date ? \Carbon\Carbon::parse($trx->end_date)->format('d M Y') : '-' }}
                                </p>
                                <p class="text-xs text-muted-foreground tabular-nums">{{ $trx->duration }} hari</p>
                            </div>

                            <div>
                                <p class="text-xs text-muted-foreground">Metode & skema</p>
                                <p class="font-medium text-foreground mt-0.5">{{ $trx->payment_method }} &bull; {{ $trx->payment_type === 'DP' ? 'DP 50%' : 'Bayar penuh' }}</p>
                                @if($trx->remaining_amount > 0)
                                    <p class="text-xs text-amber-800 font-medium tabular-nums">Sisa pelunasan: Rp {{ number_format($trx->remaining_amount, 0, ',', '.') }}</p>
                                @endif
                            </div>

                            <div class="sm:text-right">
                                <p class="text-xs text-muted-foreground">Total nilai sewa</p>
                                <p class="text-base font-semibold text-foreground tabular-nums mt-0.5">
                                    Rp {{ number_format($trx->total_amount, 0, ',', '.') }}
                                </p>
                            </div>
                        </div>

                        {{-- Baris Bawah: Aksi --}}
                        <div class="flex flex-wrap items-center justify-end gap-2.5">
                            @php
                                $rawOwnerPhone = $trx->boardingHouse->user?->phone_number;
                                $ownerPhone = $rawOwnerPhone ? preg_replace('/[^0-9]/', '', $rawOwnerPhone) : null;
                                if ($ownerPhone && str_starts_with($ownerPhone, '0')) {
                                    $ownerPhone = '62' . substr($ownerPhone, 1);
                                }
                            @endphp

                            @if($ownerPhone)
                                <x-ui.button
                                    href="https://wa.me/{{ $ownerPhone }}?text=Halo%20Pengelola%20{{ urlencode($trx->boardingHouse->name) }},%20saya%20ingin%20konfirmasi%20pesanan%20kode%20{{ $trx->code }}"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    variant="outline"
                                    size="sm"
                                >
                                    Hubungi pengelola
                                </x-ui.button>
                            @endif

                            @if($trx->payment_status === 'paid')
                                <x-ui.button href="{{ route('front.booking.invoice', $trx->id) }}" target="_blank" variant="outline" size="sm">
                                    Cetak kwitansi
                                </x-ui.button>

                                <x-ui.button href="{{ route('front.review', $trx->id) }}" variant="secondary" size="sm">
                                    Tulis ulasan
                                </x-ui.button>

                                <x-ui.button
                                    href="{{ route('front.booking', [$trx->boardingHouse->slug, $trx->room->id]) }}?start_date={{ $trx->end_date ? \Carbon\Carbon::parse($trx->end_date)->addDay()->format('Y-m-d') : now()->format('Y-m-d') }}"
                                    size="sm"
                                >
                                    Perpanjang sewa
                                </x-ui.button>
                            @endif
                        </div>
                    </div>
                </x-ui.card>
            @empty
                <x-ui.empty
                    title="Belum ada riwayat pemesanan"
                    description="Anda belum mengajukan sewa kamar kos. Pilih properti yang sesuai kebutuhan Anda di katalog utama."
                >
                    <x-ui.button href="{{ route('front.index') }}">
                        Cari kos
                    </x-ui.button>
                </x-ui.empty>
            @endforelse
        </div>
    </div>
@endsection
