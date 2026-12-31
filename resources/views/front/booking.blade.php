@extends('layouts.front')

@section('title', 'Pesan Kamar ' . $room->name . ' — SobiKos')

@section('content')
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-8 sm:py-10">
        {{-- Breadcrumb --}}
        <nav aria-label="Breadcrumb" class="mb-6 flex flex-wrap items-center gap-2 text-xs text-muted-foreground">
            <a href="{{ route('front.index') }}" class="hover:text-foreground transition-colors">Beranda</a>
            <span aria-hidden="true">/</span>
            <a href="{{ route('front.details', $boardingHouse->slug) }}" class="hover:text-foreground transition-colors truncate max-w-[200px]">{{ $boardingHouse->name }}</a>
            <span aria-hidden="true">/</span>
            <span class="text-foreground font-medium">Pemesanan kamar</span>
        </nav>

        <div class="mb-6">
            <h1 class="text-2xl sm:text-3xl font-semibold tracking-tight text-foreground">
                {{ !empty($activeExtensionTransaction) ? 'Perpanjang masa sewa kamar' : 'Ajukan pemesanan kamar' }}
            </h1>
            <p class="mt-1 text-sm text-muted-foreground">Lengkapi jadwal sewa dan metode pembayaran untuk mengamankan unit kamar Anda.</p>
        </div>

        @if(session('error'))
            <x-ui.alert variant="destructive" title="Pemesanan tidak dapat diproses" class="mb-6">
                {{ session('error') }}
            </x-ui.alert>
        @endif

        @if(!empty($activeExtensionTransaction))
            <x-ui.alert variant="default" title="Perpanjangan sewa penghuni aktif" class="mb-6">
                Anda tercatat sebagai penghuni aktif pada unit ini. Tanggal mulai telah disesuaikan otomatis setelah periode sewa sebelumnya berakhir.
            </x-ui.alert>
        @endif

        <form id="bookingForm" action="{{ route('front.booking.store', [$boardingHouse->slug, $room->id]) }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
                {{-- Kolom Kiri: Formulir --}}
                <div class="lg:col-span-7 flex flex-col gap-6">
                    {{-- Data Penyewa --}}
                    <x-ui.card class="p-6 flex flex-col gap-5">
                        <div class="border-b border-border pb-3">
                            <h2 class="text-base font-semibold text-foreground">Data penyewa</h2>
                        </div>

                        <div class="rounded-lg border border-border bg-secondary/50 p-4 flex items-center gap-3.5">
                            <x-ui.avatar
                                :name="Auth::user()->name"
                                :src="Auth::user()->avatar ? Storage::url(Auth::user()->avatar) : null"
                            />
                            <div class="min-w-0">
                                <p class="text-sm font-medium text-foreground truncate">{{ Auth::user()->name }}</p>
                                <p class="text-xs text-muted-foreground truncate">{{ Auth::user()->email }}</p>
                            </div>
                        </div>

                        <x-ui.field name="phone_number" label="Nomor WhatsApp aktif" for="phone_number" hint="Digunakan oleh pengelola kos untuk konfirmasi serah terima kunci.">
                            <x-ui.input
                                id="phone_number"
                                type="tel"
                                name="phone_number"
                                :value="old('phone_number', Auth::user()->phone_number)"
                                placeholder="081234567890"
                                required
                            />
                        </x-ui.field>
                    </x-ui.card>

                    {{-- Jadwal Sewa --}}
                    <x-ui.card class="p-6 flex flex-col gap-5">
                        <div class="border-b border-border pb-3">
                            <h2 class="text-base font-semibold text-foreground">Jadwal masa sewa</h2>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <x-ui.field name="start_date" label="Tanggal mulai" for="start_date">
                                <x-ui.input
                                    id="start_date"
                                    type="date"
                                    name="start_date"
                                    min="{{ now()->toDateString() }}"
                                    :value="old('start_date', $suggestedStartDate ?? request('start_date'))"
                                    required
                                />
                            </x-ui.field>

                            <x-ui.field name="end_date" label="Tanggal selesai" for="end_date">
                                <x-ui.input
                                    id="end_date"
                                    type="date"
                                    name="end_date"
                                    min="{{ now()->addDay()->toDateString() }}"
                                    :value="old('end_date')"
                                    required
                                />
                            </x-ui.field>
                        </div>

                        <p id="duration_info" class="text-xs font-medium text-muted-foreground hidden"></p>
                    </x-ui.card>

                    {{-- Metode & Opsi Pembayaran --}}
                    <x-ui.card class="p-6 flex flex-col gap-6">
                        <div class="border-b border-border pb-3">
                            <h2 class="text-base font-semibold text-foreground">Pembayaran</h2>
                        </div>

                        <fieldset class="flex flex-col gap-3">
                            <legend class="text-sm font-medium text-foreground mb-1">Metode pembayaran</legend>

                            <label class="flex items-start gap-3 rounded-lg border border-input bg-card p-4 cursor-pointer transition-colors has-[:checked]:border-primary has-[:checked]:bg-accent/60">
                                <input type="radio" name="payment_method" value="BNI" class="mt-0.5 size-4 border-input text-primary focus:ring-ring"
                                       {{ old('payment_method') === 'BNI' ? 'checked' : '' }} required onchange="toggleProof(true)">
                                <span class="min-w-0">
                                    <span class="block text-sm font-medium text-foreground">Transfer Bank BNI</span>
                                    <span class="block text-xs text-muted-foreground mt-0.5 tabular-nums">Rekening 1234-5678-90 a.n. Pengelola SobiKos</span>
                                </span>
                            </label>

                            <label class="flex items-start gap-3 rounded-lg border border-input bg-card p-4 cursor-pointer transition-colors has-[:checked]:border-primary has-[:checked]:bg-accent/60">
                                <input type="radio" name="payment_method" value="QRIS" class="mt-0.5 size-4 border-input text-primary focus:ring-ring"
                                       {{ old('payment_method') === 'QRIS' ? 'checked' : '' }} onchange="toggleProof(true)">
                                <span class="min-w-0">
                                    <span class="block text-sm font-medium text-foreground">QRIS Dompet Digital & M-Banking</span>
                                    <span class="block text-xs text-muted-foreground mt-0.5">Unggah tangkapan layar bukti pembayaran QRIS</span>
                                </span>
                            </label>

                            <label class="flex items-start gap-3 rounded-lg border border-input bg-card p-4 cursor-pointer transition-colors has-[:checked]:border-primary has-[:checked]:bg-accent/60">
                                <input type="radio" name="payment_method" value="CASH" class="mt-0.5 size-4 border-input text-primary focus:ring-ring"
                                       {{ old('payment_method') === 'CASH' ? 'checked' : '' }} onchange="toggleProof(false)">
                                <span class="min-w-0">
                                    <span class="block text-sm font-medium text-foreground">Bayar tunai di lokasi</span>
                                    <span class="block text-xs text-muted-foreground mt-0.5">Pembayaran dilakukan langsung saat serah terima kunci</span>
                                </span>
                            </label>

                            @error('payment_method')
                                <p class="text-xs font-medium text-destructive">{{ $message }}</p>
                            @enderror
                        </fieldset>

                        <fieldset class="flex flex-col gap-2.5">
                            <legend class="text-sm font-medium text-foreground mb-1">Skema pelunasan</legend>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                <label class="flex items-center gap-3 rounded-lg border border-input bg-card p-3.5 cursor-pointer transition-colors has-[:checked]:border-primary has-[:checked]:bg-accent/60">
                                    <input type="radio" name="payment_type" value="FULL" class="size-4 border-input text-primary focus:ring-ring"
                                           {{ old('payment_type', 'FULL') === 'FULL' ? 'checked' : '' }}>
                                    <span class="text-sm font-medium text-foreground">Bayar lunas (100%)</span>
                                </label>
                                <label class="flex items-center gap-3 rounded-lg border border-input bg-card p-3.5 cursor-pointer transition-colors has-[:checked]:border-primary has-[:checked]:bg-accent/60">
                                    <input type="radio" name="payment_type" value="DP" class="size-4 border-input text-primary focus:ring-ring"
                                           {{ old('payment_type') === 'DP' ? 'checked' : '' }}>
                                    <span class="text-sm font-medium text-foreground">Uang muka / DP (50%)</span>
                                </label>
                            </div>
                            @error('payment_type')
                                <p class="text-xs font-medium text-destructive">{{ $message }}</p>
                            @enderror
                        </fieldset>

                        <div id="proof_section" class="{{ in_array(old('payment_method'), ['BNI', 'QRIS']) ? '' : 'hidden' }}">
                            <x-ui.field name="payment_proof" label="Unggah bukti pembayaran" for="payment_proof" hint="Wajib diisi untuk metode Transfer BNI atau QRIS (JPG/PNG/WebP, maks. 2 MB).">
                                <input
                                    id="payment_proof"
                                    type="file"
                                    name="payment_proof"
                                    accept="image/*"
                                    class="block w-full text-sm text-muted-foreground file:mr-3 file:py-2 file:px-3.5 file:rounded-md file:border-0 file:text-xs file:font-medium file:bg-secondary file:text-foreground hover:file:bg-stone-200 border border-input rounded-lg p-1.5 bg-card cursor-pointer"
                                >
                            </x-ui.field>
                        </div>
                    </x-ui.card>
                </div>

                {{-- Kolom Kanan: Ringkasan Kamar & Tagihan --}}
                <div class="lg:col-span-5 lg:sticky lg:top-24">
                    <x-ui.card class="p-6 flex flex-col gap-5">
                        <div class="flex items-start gap-4 pb-5 border-b border-border">
                            <img src="{{ Storage::url($boardingHouse->thumbnail) }}" alt="{{ $boardingHouse->name }}" class="size-20 rounded-lg object-cover border border-border shrink-0">
                            <div class="min-w-0">
                                <p class="text-xs text-muted-foreground">{{ $boardingHouse->city->name }}</p>
                                <h2 class="text-base font-semibold text-foreground truncate mt-0.5">{{ $boardingHouse->name }}</h2>
                                <div class="mt-2 flex flex-wrap gap-1.5">
                                    <x-ui.badge variant="secondary">{{ $room->name }}</x-ui.badge>
                                    <x-ui.badge variant="outline">{{ $room->room_type }}</x-ui.badge>
                                </div>
                            </div>
                        </div>

                        <div class="flex flex-col gap-2.5 text-sm">
                            <div class="flex items-center justify-between text-muted-foreground">
                                <span>Tarif dasar kamar</span>
                                <span class="font-medium text-foreground tabular-nums">Rp {{ number_format($room->price_per_month, 0, ',', '.') }} / bln</span>
                            </div>
                            <div class="flex items-center justify-between text-muted-foreground">
                                <span>Durasi sewa</span>
                                <span id="summary_days" class="font-medium text-foreground tabular-nums">-</span>
                            </div>
                            <div class="flex items-center justify-between text-muted-foreground">
                                <span>Total nilai sewa</span>
                                <span id="summary_base_total" class="font-medium text-foreground tabular-nums">Rp 0</span>
                            </div>
                            <div id="summary_remaining_row" class="hidden flex items-center justify-between text-amber-800">
                                <span>Sisa pelunasan (50%)</span>
                                <span id="summary_remaining" class="font-medium tabular-nums">Rp 0</span>
                            </div>
                        </div>

                        <div class="pt-4 border-t border-border flex items-baseline justify-between gap-2">
                            <span class="text-sm font-medium text-foreground">Dibayar sekarang</span>
                            <span id="grand_total" class="text-xl font-semibold text-primary tabular-nums">Rp 0</span>
                        </div>

                        <x-ui.button type="submit" size="lg" class="w-full">
                            Ajukan sewa kamar
                        </x-ui.button>
                    </x-ui.card>
                </div>
            </div>
        </form>
    </div>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const startDateInput = document.getElementById('start_date');
            const endDateInput = document.getElementById('end_date');
            const durationInfo = document.getElementById('duration_info');
            const summaryDays = document.getElementById('summary_days');
            const summaryBaseTotal = document.getElementById('summary_base_total');
            const summaryRemainingRow = document.getElementById('summary_remaining_row');
            const summaryRemaining = document.getElementById('summary_remaining');
            const grandTotal = document.getElementById('grand_total');
            const proofSection = document.getElementById('proof_section');
            const paymentTypeRadios = document.querySelectorAll('input[name="payment_type"]');

            const pricePerMonth = {{ (int) $room->price_per_month }};
            const pricePerDay = pricePerMonth / 30;
            const fmt = (val) => 'Rp ' + new Intl.NumberFormat('id-ID').format(val);

            function calculateTotal() {
                if (!startDateInput.value || !endDateInput.value) return;

                const start = new Date(startDateInput.value + 'T00:00:00');
                const end = new Date(endDateInput.value + 'T00:00:00');

                if (isNaN(start) || isNaN(end)) return;

                const diffDays = Math.round((end - start) / (1000 * 60 * 60 * 24));

                if (diffDays < 1) {
                    durationInfo.textContent = 'Tanggal selesai harus minimal 1 hari setelah tanggal mulai.';
                    durationInfo.className = 'text-xs font-medium text-destructive';
                    summaryDays.textContent = '-';
                    summaryBaseTotal.textContent = 'Rp 0';
                    grandTotal.textContent = 'Rp 0';
                    summaryRemainingRow.classList.add('hidden');
                    return;
                }

                durationInfo.textContent = `Durasi sewa terhitung ${diffDays} hari.`;
                durationInfo.className = 'text-xs font-medium text-muted-foreground tabular-nums';

                const fullTotal = Math.ceil(diffDays * pricePerDay);
                const isDP = document.querySelector('input[name="payment_type"]:checked')?.value === 'DP';
                const remaining = isDP ? Math.floor(fullTotal * 0.5) : 0;
                const payNow = fullTotal - remaining;

                summaryDays.textContent = diffDays + ' hari';
                summaryBaseTotal.textContent = fmt(fullTotal);
                grandTotal.textContent = fmt(payNow);

                if (isDP) {
                    summaryRemaining.textContent = fmt(remaining);
                    summaryRemainingRow.classList.remove('hidden');
                } else {
                    summaryRemainingRow.classList.add('hidden');
                }
            }

            window.toggleProof = function(show) {
                proofSection.classList.toggle('hidden', !show);
            };

            startDateInput.addEventListener('change', calculateTotal);
            endDateInput.addEventListener('change', calculateTotal);
            paymentTypeRadios.forEach(radio => radio.addEventListener('change', calculateTotal));

            calculateTotal();
        });
    </script>
@endpush
