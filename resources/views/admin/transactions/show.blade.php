@extends('layouts.admin')

@section('header', 'Rincian transaksi ' . $transaction->code)

@section('content')
    <div class="w-full flex flex-col gap-6">
        {{-- Baris Kembali & Status Utama --}}
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div class="flex items-center gap-3">
                <x-ui.button href="{{ route('transactions.index') }}" variant="outline" size="sm">
                    &larr; Daftar transaksi
                </x-ui.button>
                <span class="text-xs text-muted-foreground tabular-nums">
                    Diajukan {{ \Carbon\Carbon::parse($transaction->created_at)->format('d M Y, H:i') }} WIB
                </span>
            </div>

            <div>
                @if($transaction->payment_status === 'paid' && $transaction->payment_type === 'DP' && $transaction->remaining_amount > 0)
                    <x-ui.badge variant="warning" class="px-3 py-1">DP diterima &bull; Menunggu pelunasan</x-ui.badge>
                @elseif($transaction->payment_status === 'paid')
                    <x-ui.badge variant="success" class="px-3 py-1">Disetujui &bull; Lunas</x-ui.badge>
                @elseif($transaction->payment_status === 'pending')
                    <x-ui.badge variant="warning" class="px-3 py-1">Menunggu verifikasi</x-ui.badge>
                @else
                    <x-ui.badge variant="destructive" class="px-3 py-1">Dibatalkan</x-ui.badge>
                @endif
            </div>
        </div>

        {{-- Grid Informasi Penyewa & Unit Kamar --}}
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            {{-- 1. Identitas Penyewa --}}
            <x-ui.card class="p-6 flex flex-col gap-4">
                <div class="pb-3 border-b border-border">
                    <h2 class="text-base font-semibold text-foreground">Data penyewa</h2>
                </div>

                <dl class="flex flex-col gap-3 text-sm">
                    <div>
                        <dt class="text-xs text-muted-foreground">Nama lengkap</dt>
                        <dd class="font-medium text-foreground mt-0.5">{{ $transaction->name }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs text-muted-foreground">Alamat email</dt>
                        <dd class="text-foreground mt-0.5">{{ $transaction->email }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs text-muted-foreground">Nomor WhatsApp</dt>
                        <dd class="mt-1 flex flex-wrap items-center gap-3">
                            <span class="font-mono font-medium text-foreground tabular-nums">{{ $transaction->phone_number }}</span>
                            @php
                                $waNumber = preg_replace('/[^0-9]/', '', (string) $transaction->phone_number);
                                if ($waNumber && str_starts_with($waNumber, '0')) {
                                    $waNumber = '62' . substr($waNumber, 1);
                                }
                            @endphp
                            @if($waNumber)
                                <x-ui.button
                                    href="https://wa.me/{{ $waNumber }}?text=Halo%20{{ urlencode($transaction->name) }},%20terkait%20pesanan%20kamar%20kode%20{{ $transaction->code }}..."
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    variant="secondary"
                                    size="sm"
                                >
                                    Hubungi penyewa
                                </x-ui.button>
                            @endif
                        </dd>
                    </div>
                </dl>
            </x-ui.card>

            {{-- 2. Unit Kamar & Periode --}}
            <x-ui.card class="p-6 flex flex-col gap-4">
                <div class="pb-3 border-b border-border">
                    <h2 class="text-base font-semibold text-foreground">Unit kamar & jadwal</h2>
                </div>

                <div class="flex items-start gap-3.5">
                    <img src="{{ Storage::url($transaction->boardingHouse->thumbnail) }}" alt="{{ $transaction->boardingHouse->name }}" class="size-16 rounded-lg object-cover border border-border shrink-0 bg-muted">
                    <div class="min-w-0">
                        <p class="text-sm font-semibold text-foreground truncate">{{ $transaction->boardingHouse->name }}</p>
                        <p class="text-xs text-muted-foreground mt-0.5">{{ $transaction->room->name }} ({{ $transaction->room->room_type }})</p>
                        <p class="text-xs text-muted-foreground mt-0.5">{{ $transaction->boardingHouse->city->name ?? '' }}</p>
                    </div>
                </div>

                <dl class="grid grid-cols-3 gap-3 rounded-lg border border-border bg-secondary/40 p-3.5 text-xs">
                    <div>
                        <dt class="text-muted-foreground">Mulai sewa</dt>
                        <dd class="font-medium text-foreground tabular-nums mt-0.5">{{ \Carbon\Carbon::parse($transaction->start_date)->format('d M Y') }}</dd>
                    </div>
                    <div>
                        <dt class="text-muted-foreground">Selesai sewa</dt>
                        <dd class="font-medium text-foreground tabular-nums mt-0.5">{{ $transaction->end_date ? \Carbon\Carbon::parse($transaction->end_date)->format('d M Y') : '-' }}</dd>
                    </div>
                    <div>
                        <dt class="text-muted-foreground">Durasi</dt>
                        <dd class="font-medium text-foreground tabular-nums mt-0.5">{{ $transaction->duration }} hari</dd>
                    </div>
                </dl>
            </x-ui.card>
        </div>

        {{-- Grid Rincian Tagihan & Bukti Pembayaran --}}
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            {{-- 3. Rincian Pembayaran --}}
            <x-ui.card class="p-6 flex flex-col gap-4">
                <div class="pb-3 border-b border-border">
                    <h2 class="text-base font-semibold text-foreground">Rincian pembayaran</h2>
                </div>

                @php
                    $paidPortion = max(0, (int) $transaction->total_amount - (int) $transaction->remaining_amount);
                @endphp

                <dl class="flex flex-col gap-2.5 text-sm">
                    <div class="flex items-center justify-between">
                        <dt class="text-muted-foreground">Total nilai sewa</dt>
                        <dd class="font-medium text-foreground tabular-nums">Rp {{ number_format($transaction->total_amount, 0, ',', '.') }}</dd>
                    </div>
                    <div class="flex items-center justify-between">
                        <dt class="text-muted-foreground">Metode pembayaran</dt>
                        <dd><x-ui.badge variant="outline">{{ $transaction->payment_method }}</x-ui.badge></dd>
                    </div>
                    <div class="flex items-center justify-between">
                        <dt class="text-muted-foreground">Skema pembayaran</dt>
                        <dd class="font-medium text-foreground">{{ $transaction->payment_type === 'DP' ? 'Uang muka (DP 50%)' : 'Bayar penuh (100%)' }}</dd>
                    </div>

                    <div class="my-1 border-t border-border"></div>

                    <div class="flex items-center justify-between">
                        <dt class="text-muted-foreground">Nominal dibayarkan</dt>
                        <dd class="text-base font-semibold text-foreground tabular-nums">Rp {{ number_format($paidPortion, 0, ',', '.') }}</dd>
                    </div>

                    @if($transaction->remaining_amount > 0)
                        <div class="rounded-lg border border-amber-200 bg-amber-50/80 p-3 flex items-center justify-between text-amber-900">
                            <dt class="text-xs font-medium">Sisa pelunasan DP</dt>
                            <dd class="text-sm font-semibold tabular-nums">Rp {{ number_format($transaction->remaining_amount, 0, ',', '.') }}</dd>
                        </div>
                    @endif
                </dl>
            </x-ui.card>

            {{-- 4. Bukti Pembayaran --}}
            <x-ui.card class="p-6 flex flex-col gap-4">
                <div class="pb-3 border-b border-border flex items-center justify-between gap-2">
                    <h2 class="text-base font-semibold text-foreground">Bukti pembayaran</h2>
                    @if($transaction->payment_proof)
                        <a href="{{ Storage::url($transaction->payment_proof) }}" target="_blank" rel="noopener noreferrer" class="text-xs font-medium text-primary hover:underline">
                            Buka ukuran penuh &rarr;
                        </a>
                    @endif
                </div>

                @if($transaction->payment_proof)
                    <a href="{{ Storage::url($transaction->payment_proof) }}" target="_blank" rel="noopener noreferrer" class="block overflow-hidden rounded-lg border border-border bg-muted">
                        <img src="{{ Storage::url($transaction->payment_proof) }}" alt="Bukti pembayaran {{ $transaction->code }}" class="max-h-64 w-full object-contain">
                    </a>
                @elseif($transaction->payment_method === 'CASH')
                    <div class="flex-1 flex flex-col items-center justify-center rounded-lg border border-dashed border-border bg-secondary/40 p-6 text-center">
                        <p class="text-sm font-medium text-foreground">Pembayaran tunai di lokasi</p>
                        <p class="text-xs text-muted-foreground mt-1 max-w-xs">Pastikan pembayaran tunai telah diterima secara langsung sebelum menyetujui transaksi ini.</p>
                    </div>
                @else
                    <div class="flex-1 flex items-center justify-center rounded-lg border border-dashed border-border bg-secondary/40 p-6 text-center text-sm text-muted-foreground">
                        Tidak ada berkas bukti pembayaran yang diunggah.
                    </div>
                @endif
            </x-ui.card>
        </div>

        {{-- Panel Tindakan Pengelola --}}
        <x-ui.card class="p-6 flex flex-col gap-4">
            <div>
                <h2 class="text-base font-semibold text-foreground">Tindakan verifikasi</h2>
                <p class="text-xs text-muted-foreground mt-0.5">Perubahan status akan otomatis menyesuaikan ketersediaan unit kamar terkait.</p>
            </div>

            <div class="flex flex-col sm:flex-row flex-wrap items-stretch sm:items-center justify-between gap-3 pt-2 border-t border-border">
                <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3">
                    @if($transaction->payment_status !== 'paid' || ($transaction->payment_status === 'paid' && $transaction->payment_type === 'DP'))
                        @if($transaction->payment_type === 'DP' && $transaction->payment_status === 'paid')
                            <form action="{{ route('transactions.update', $transaction) }}" method="POST"
                                  data-confirm="Konfirmasi bahwa sisa pelunasan DP telah diterima penuh?"
                                  data-confirm-title="Konfirmasi pelunasan DP"
                                  data-confirm-label="Ya, tandai lunas">
                                @csrf
                                @method('PUT')
                                <input type="hidden" name="payment_status" value="paid">
                                <input type="hidden" name="action" value="settle_dp">
                                <x-ui.button type="submit" class="w-full sm:w-auto">
                                    Konfirmasi pelunasan DP
                                </x-ui.button>
                            </form>
                        @else
                            <form action="{{ route('transactions.update', $transaction) }}" method="POST"
                                  data-confirm="Setujui pembayaran pesanan ini dan tandai kamar sebagai terisi?"
                                  data-confirm-title="Terima pembayaran"
                                  data-confirm-label="Ya, terima pembayaran">
                                @csrf
                                @method('PUT')
                                <input type="hidden" name="payment_status" value="paid">
                                <x-ui.button type="submit" class="w-full sm:w-auto">
                                    Terima pembayaran
                                </x-ui.button>
                            </form>
                        @endif
                    @endif

                    @if($transaction->payment_status !== 'failed')
                        <form action="{{ route('transactions.update', $transaction) }}" method="POST"
                              data-confirm="Batalkan transaksi ini dan buka kembali ketersediaan kamar?"
                              data-confirm-title="Batalkan transaksi"
                              data-confirm-label="Ya, batalkan"
                              data-confirm-variant="destructive">
                            @csrf
                            @method('PUT')
                            <input type="hidden" name="payment_status" value="failed">
                            <x-ui.button type="submit" variant="outline" class="w-full sm:w-auto text-destructive hover:bg-red-50">
                                Batalkan transaksi
                            </x-ui.button>
                        </form>
                    @endif
                </div>

                <form action="{{ route('transactions.destroy', $transaction) }}" method="POST"
                      data-confirm="Hapus catatan transaksi ini secara permanen? Tindakan ini tidak dapat dibatalkan."
                      data-confirm-title="Hapus riwayat transaksi"
                      data-confirm-label="Ya, hapus permanen"
                      data-confirm-variant="destructive">
                    @csrf
                    @method('DELETE')
                    <x-ui.button type="submit" variant="ghost" size="sm" class="w-full sm:w-auto text-muted-foreground hover:text-destructive">
                        Hapus riwayat
                    </x-ui.button>
                </form>
            </div>
        </x-ui.card>
    </div>
@endsection
