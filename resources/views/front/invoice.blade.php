<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Kwitansi {{ $transaction->code }} — SobiKos</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo-sobikos.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Mono:wght@400;500&family=Hanken+Grotesk:wght@400;500;600;700&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-stone-100 text-foreground font-sans antialiased py-8 px-4 print:bg-white print:py-0 print:px-0" style="background-image: none;">
    @php
        $paidAmount = max(0, (int) $transaction->total_amount - (int) $transaction->remaining_amount);
        $isFullyPaid = (int) $transaction->remaining_amount === 0;
    @endphp

    <div class="max-w-3xl mx-auto">
        {{-- Tombol Aksi (disembunyikan saat cetak) --}}
        <div class="mb-5 flex items-center justify-between gap-3 print:hidden">
            <a href="{{ route('front.my_bookings') }}" class="inline-flex h-9 items-center rounded-lg border border-border bg-card px-3.5 text-sm font-medium text-foreground hover:bg-secondary transition-colors">
                &larr; Kembali ke pesanan
            </a>
            <button
                type="button"
                onclick="window.print()"
                class="inline-flex h-9 items-center gap-2 rounded-lg bg-primary px-4 text-sm font-medium text-primary-foreground hover:bg-primary/90 transition-colors cursor-pointer"
            >
                Cetak / Simpan PDF
            </button>
        </div>

        {{-- Lembar Kwitansi --}}
        <div class="rounded-xl border border-border bg-white p-6 sm:p-10 shadow-sm print:border-0 print:shadow-none print:rounded-none">
            <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-4 pb-6 border-b border-border">
                <div>
                    <img src="{{ asset('images/logo-sobikos.png') }}" alt="SobiKos" class="h-8 w-auto object-contain">
                    <p class="mt-2 text-xs text-muted-foreground">Bukti Pembayaran Sewa Hunian Kos Resmi</p>
                </div>
                <div class="sm:text-right">
                    <p class="text-xs uppercase tracking-wider text-muted-foreground font-medium">Nomor Kwitansi</p>
                    <p class="font-mono text-base font-semibold text-foreground mt-0.5">{{ $transaction->code }}</p>
                    <div class="mt-2">
                        @if($isFullyPaid)
                            <span class="inline-flex items-center rounded-full border border-emerald-200 bg-emerald-50 px-3 py-0.5 text-xs font-semibold text-emerald-800">LUNAS</span>
                        @else
                            <span class="inline-flex items-center rounded-full border border-amber-200 bg-amber-50 px-3 py-0.5 text-xs font-semibold text-amber-800">DP DITERIMA</span>
                        @endif
                    </div>
                </div>
            </div>

            {{-- Identitas Penyewa & Properti --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 py-6 border-b border-border text-sm">
                <div>
                    <p class="text-xs font-medium uppercase tracking-wider text-muted-foreground mb-2">Diterima dari</p>
                    <p class="font-semibold text-foreground">{{ $transaction->name }}</p>
                    <p class="text-muted-foreground mt-0.5">{{ $transaction->email }}</p>
                    <p class="font-mono text-xs text-muted-foreground mt-0.5">{{ $transaction->phone_number }}</p>
                </div>
                <div>
                    <p class="text-xs font-medium uppercase tracking-wider text-muted-foreground mb-2">Properti & Unit Kamar</p>
                    <p class="font-semibold text-foreground">{{ $transaction->boardingHouse->name }}</p>
                    <p class="text-muted-foreground mt-0.5">{{ $transaction->room->name }} ({{ $transaction->room->room_type }})</p>
                    <p class="text-xs text-muted-foreground mt-0.5">{{ $transaction->boardingHouse->address }}, {{ $transaction->boardingHouse->city->name }}</p>
                </div>
            </div>

            {{-- Rincian Periode & Tagihan --}}
            <div class="py-6 border-b border-border">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="border-b border-border text-left text-xs uppercase tracking-wider text-muted-foreground">
                            <th class="pb-2.5 font-medium">Keterangan</th>
                            <th class="pb-2.5 font-medium text-right">Jumlah</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-border/70">
                        <tr>
                            <td class="py-3.5">
                                <p class="font-medium text-foreground">Sewa {{ $transaction->room->name }} ({{ $transaction->duration }} hari)</p>
                                <p class="text-xs text-muted-foreground mt-0.5">
                                    Periode: {{ \Carbon\Carbon::parse($transaction->start_date)->format('d M Y') }} s.d. {{ $transaction->end_date ? \Carbon\Carbon::parse($transaction->end_date)->format('d M Y') : '-' }}
                                </p>
                            </td>
                            <td class="py-3.5 text-right font-medium tabular-nums">
                                Rp {{ number_format($transaction->total_amount, 0, ',', '.') }}
                            </td>
                        </tr>
                        <tr>
                            <td class="py-3 text-muted-foreground">Metode & Skema Pembayaran</td>
                            <td class="py-3 text-right font-medium text-foreground">
                                {{ $transaction->payment_method }} &bull; {{ $transaction->payment_type === 'DP' ? 'DP 50%' : 'Bayar Penuh' }}
                            </td>
                        </tr>
                        <tr>
                            <td class="py-3 font-semibold text-foreground">Total Dibayarkan</td>
                            <td class="py-3 text-right text-base font-bold text-primary tabular-nums">
                                Rp {{ number_format($paidAmount, 0, ',', '.') }}
                            </td>
                        </tr>
                        @if($transaction->remaining_amount > 0)
                            <tr>
                                <td class="py-3 text-amber-800 font-medium">Sisa Pelunasan DP</td>
                                <td class="py-3 text-right font-semibold text-amber-800 tabular-nums">
                                    Rp {{ number_format($transaction->remaining_amount, 0, ',', '.') }}
                                </td>
                            </tr>
                        @endif
                    </tbody>
                </table>
            </div>

            {{-- Footer Kwitansi --}}
            <div class="pt-6 flex flex-col sm:flex-row sm:items-center justify-between gap-2 text-xs text-muted-foreground">
                <p>Tanggal terbit: {{ \Carbon\Carbon::parse($transaction->updated_at)->format('d M Y, H:i') }} WIB</p>
                <p>Dokumen ini dihasilkan secara otomatis oleh sistem SobiKos dan sah sebagai bukti sewa.</p>
            </div>
        </div>
    </div>
</body>
</html>
