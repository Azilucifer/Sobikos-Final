@extends('layouts.front')

@section('title', $boardingHouse->name . ' — SobiKos')

@push('head')
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"
          integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin="" />
@endpush

@section('content')
    @php
        $totalRoomsCount = $boardingHouse->rooms->count();
        $availableRoomsCount = $boardingHouse->rooms->where('is_available', true)->count();
        $bonuses = $boardingHouse->rooms->pluck('bonuses')->flatten()->unique('id');
    @endphp

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 sm:py-10">
        {{-- Breadcrumb --}}
        <nav aria-label="Breadcrumb" class="mb-5 flex flex-wrap items-center gap-2 text-xs text-muted-foreground">
            <a href="{{ route('front.index') }}" class="hover:text-foreground transition-colors">Beranda</a>
            <span aria-hidden="true">/</span>
            <a href="{{ route('category.show', $boardingHouse->category->slug) }}" class="hover:text-foreground transition-colors">{{ $boardingHouse->category->name }}</a>
            <span aria-hidden="true">/</span>
            <span class="text-foreground font-medium truncate max-w-[240px]">{{ $boardingHouse->name }}</span>
        </nav>

        {{-- Pesan Status --}}
        @if(session('error'))
            <x-ui.alert variant="destructive" title="Tidak dapat melanjutkan" class="mb-6">
                {{ session('error') }}
            </x-ui.alert>
        @endif

        @if(session('success'))
            <x-ui.alert variant="success" title="Berhasil disimpan" class="mb-6">
                {{ session('success') }}
            </x-ui.alert>
        @endif

        {{-- Header Properti --}}
        <div class="mb-8 flex flex-col gap-5">
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-4">
                <div class="min-w-0">
                    <div class="flex flex-wrap items-center gap-2 mb-2.5">
                        <x-ui.badge variant="secondary">{{ $boardingHouse->category->name }}</x-ui.badge>
                        <x-ui.badge variant="outline">{{ $boardingHouse->city->name }}</x-ui.badge>
                        <span class="inline-flex items-center gap-1.5 text-xs text-muted-foreground tabular-nums ml-1">
                            <span class="size-1.5 rounded-full {{ $availableRoomsCount > 0 ? 'bg-emerald-600' : 'bg-stone-400' }}" aria-hidden="true"></span>
                            Tersedia {{ $availableRoomsCount }} dari {{ $totalRoomsCount }} kamar
                        </span>
                    </div>
                    <h1 class="text-2xl sm:text-3xl md:text-4xl font-medium tracking-[-0.022em] text-foreground">{{ $boardingHouse->name }}</h1>
                    <p class="mt-1.5 text-sm text-muted-foreground flex items-start gap-1.5">
                        <svg class="size-4 shrink-0 mt-0.5 text-muted-foreground" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1 1 15 0Z" />
                        </svg>
                        <span>{{ $boardingHouse->address }}, {{ $boardingHouse->city->name }}</span>
                    </p>
                </div>
            </div>

            <div class="aspect-[16/9] md:aspect-[21/9] w-full overflow-hidden rounded-xl border border-border bg-muted">
                <img src="{{ Storage::url($boardingHouse->thumbnail) }}" alt="{{ $boardingHouse->name }}" class="size-full object-cover">
            </div>
        </div>

        {{-- Grid Utama --}}
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
            {{-- Kolom Kiri: Informasi, Fasilitas, Peta, Ulasan --}}
            <div class="lg:col-span-7 xl:col-span-8 flex flex-col gap-8">
                {{-- Deskripsi --}}
                <x-ui.card class="p-6">
                    <h2 class="text-lg font-semibold text-foreground mb-3">Deskripsi hunian</h2>
                    <p class="text-sm sm:text-base text-muted-foreground leading-relaxed whitespace-pre-line max-w-prose">{{ $boardingHouse->description }}</p>
                </x-ui.card>

                {{-- Fasilitas --}}
                <x-ui.card class="p-6">
                    <div class="flex items-baseline justify-between gap-2 mb-4">
                        <h2 class="text-lg font-semibold text-foreground">Fasilitas kamar & properti</h2>
                        <span class="text-xs text-muted-foreground tabular-nums">{{ $bonuses->count() }} fasilitas</span>
                    </div>

                    @if($bonuses->count() > 0)
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            @foreach($bonuses as $bonus)
                                <div class="flex items-start gap-3 rounded-lg border border-border bg-background p-3.5">
                                    <div class="size-9 rounded-lg bg-card border border-border flex items-center justify-center text-primary shrink-0">
                                        @if($bonus->image && \Illuminate\Support\Facades\Storage::disk('public')->exists($bonus->image))
                                            <img src="{{ Storage::url($bonus->image) }}" alt="{{ $bonus->name }}" class="size-5 object-contain">
                                        @else
                                            <x-facility-icon :name="$bonus->icon" class="size-4 text-primary" />
                                        @endif
                                    </div>
                                    <div class="min-w-0">
                                        <h3 class="text-sm font-medium text-foreground truncate">{{ $bonus->name }}</h3>
                                        <p class="text-xs text-muted-foreground line-clamp-2 mt-0.5">{{ $bonus->description }}</p>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <p class="text-sm text-muted-foreground">Belum ada rincian fasilitas tambahan yang dicatat.</p>
                    @endif
                </x-ui.card>

                {{-- Lokasi di Peta --}}
                <x-ui.card class="overflow-hidden">
                    <div class="p-6 pb-4 flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                        <div>
                            <h2 class="text-lg font-semibold text-foreground">Titik lokasi properti</h2>
                            <p class="text-xs text-muted-foreground mt-0.5">{{ $boardingHouse->address }}, {{ $boardingHouse->city->name }}</p>
                        </div>
                        <a href="{{ route('front.map', ['city' => $boardingHouse->city->slug]) }}" class="text-xs font-medium text-primary hover:underline">
                            Buka peta kota {{ $boardingHouse->city->name }}
                        </a>
                    </div>

                    <div id="detailMap" class="h-[320px] w-full border-t border-b border-border z-0"></div>

                    <div class="px-6 py-3 bg-secondary/50 flex items-center justify-between text-xs text-muted-foreground">
                        <span id="mapStatus" class="inline-flex items-center gap-2">
                            <span class="size-2 rounded-full bg-amber-500" aria-hidden="true"></span>
                            Memuat titik koordinat alamat...
                        </span>
                        <span>OpenStreetMap</span>
                    </div>
                </x-ui.card>

                {{-- Ulasan Penghuni --}}
                <x-ui.card class="p-6">
                    <div class="flex items-baseline justify-between gap-2 mb-4">
                        <h2 class="text-lg font-semibold text-foreground">Ulasan penghuni</h2>
                        <span class="text-xs text-muted-foreground tabular-nums">{{ $boardingHouse->testimonials->count() }} ulasan</span>
                    </div>

                    @if($boardingHouse->testimonials->count() > 0)
                        <div class="flex flex-col gap-4">
                            @foreach($boardingHouse->testimonials as $testi)
                                <div class="rounded-lg border border-border bg-background p-4 flex items-start gap-3.5">
                                    <x-ui.avatar
                                        size="sm"
                                        :name="$testi->user->name ?? 'Penghuni'"
                                        :src="$testi->user && $testi->user->avatar ? Storage::url($testi->user->avatar) : null"
                                    />
                                    <div class="flex-1 min-w-0">
                                        <div class="flex flex-wrap items-center justify-between gap-2">
                                            <p class="text-sm font-medium text-foreground">{{ $testi->user->name ?? 'Penghuni' }}</p>
                                            <span class="text-xs text-muted-foreground">{{ $testi->created_at->format('d M Y') }}</span>
                                        </div>
                                        <div class="inline-flex items-center gap-0.5 mt-1 mb-2" aria-label="Rating {{ $testi->rating }} dari 5">
                                            @for($i = 1; $i <= 5; $i++)
                                                <svg class="size-3.5 {{ $i <= $testi->rating ? 'fill-current text-amber-500' : 'fill-current text-stone-200' }}" viewBox="0 0 20 20" aria-hidden="true">
                                                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 0 0 .95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 0 0-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 0 0-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 0 0-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 0 0 .951-.69l1.07-3.292Z" />
                                                </svg>
                                            @endfor
                                        </div>
                                        <p class="font-serif italic text-[15px] text-foreground/85 leading-relaxed">&ldquo;{{ $testi->content }}&rdquo;</p>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <p class="text-sm text-muted-foreground">Belum ada ulasan penghuni pada kos ini.</p>
                    @endif
                </x-ui.card>
            </div>

            {{-- Kolom Kanan: Pilih Kamar --}}
            <div class="lg:col-span-5 xl:col-span-4 lg:sticky lg:top-24">
                <x-ui.card class="p-6">
                    <div class="pb-4 mb-4 border-b border-border flex items-baseline justify-between gap-2">
                        <div>
                            <h2 class="text-lg font-semibold text-foreground">Pilih unit kamar</h2>
                            <p class="text-xs text-muted-foreground mt-0.5 tabular-nums">
                                {{ $availableRoomsCount }} kamar kosong dari {{ $totalRoomsCount }} pintu
                            </p>
                        </div>
                    </div>

                    <div class="flex flex-col gap-3 max-h-[560px] overflow-y-auto pr-0.5">
                        @forelse($boardingHouse->rooms as $room)
                            <div class="rounded-lg border p-4 flex flex-col gap-3 {{ $room->is_available ? 'border-border bg-card' : 'border-border/70 bg-secondary/50 opacity-80' }}">
                                <div class="flex items-start justify-between gap-3">
                                    <div class="min-w-0">
                                        <h3 class="text-sm font-semibold text-foreground truncate">{{ $room->name }}</h3>
                                        <p class="text-xs text-muted-foreground mt-0.5 tabular-nums">
                                            {{ $room->room_type }} &bull; {{ $room->square_feet }} m&sup2; &bull; Maks. {{ $room->capacity }} orang
                                        </p>
                                    </div>
                                    @if($room->is_available)
                                        <x-ui.badge variant="success">Tersedia</x-ui.badge>
                                    @else
                                        <x-ui.badge variant="secondary">Terisi</x-ui.badge>
                                    @endif
                                </div>

                                <div class="pt-3 border-t border-border flex items-center justify-between gap-3">
                                    <div>
                                        <p class="text-sm font-semibold text-foreground tabular-nums">
                                            Rp {{ number_format($room->price_per_month, 0, ',', '.') }}
                                        </p>
                                        <p class="text-xs text-muted-foreground">per bulan</p>
                                    </div>

                                    @if($room->is_available)
                                        <x-ui.button href="{{ route('front.booking', [$boardingHouse->slug, $room->id]) }}" size="sm">
                                            Pesan kamar
                                        </x-ui.button>
                                    @else
                                        <x-ui.button type="button" variant="secondary" size="sm" disabled>
                                            Kamar terisi
                                        </x-ui.button>
                                    @endif
                                </div>
                            </div>
                        @empty
                            <p class="text-sm text-muted-foreground text-center py-6">Belum ada unit kamar yang didaftarkan.</p>
                        @endforelse
                    </div>
                </x-ui.card>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"
            integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const detailMap = L.map('detailMap').setView([-2.5, 118.0], 5);
            L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
                maxZoom: 19,
                attribution: '&copy; OpenStreetMap'
            }).addTo(detailMap);

            const address = @json($boardingHouse->address . ', ' . $boardingHouse->city->name . ', Indonesia');
            const url = 'https://nominatim.openstreetmap.org/search?' + new URLSearchParams({
                q: address,
                format: 'json',
                limit: 1,
                countrycodes: 'id'
            });

            fetch(url, { headers: { 'Accept': 'application/json', 'User-Agent': 'SobiKos/1.0' } })
                .then(res => res.json())
                .then(data => {
                    const statusEl = document.getElementById('mapStatus');
                    if (data.length > 0) {
                        const lat = parseFloat(data[0].lat);
                        const lon = parseFloat(data[0].lon);
                        detailMap.setView([lat, lon], 16);
                        L.marker([lat, lon]).addTo(detailMap)
                            .bindPopup(@json($boardingHouse->name . ' — ' . $boardingHouse->address))
                            .openPopup();
                        statusEl.innerHTML = '<span class="size-2 rounded-full bg-emerald-600" aria-hidden="true"></span> Titik koordinat alamat ditampilkan';
                    } else {
                        statusEl.innerHTML = '<span class="size-2 rounded-full bg-stone-400" aria-hidden="true"></span> Titik spesifik jalan belum terindeks di peta publik';
                    }
                })
                .catch(() => {
                    document.getElementById('mapStatus').innerHTML =
                        '<span class="size-2 rounded-full bg-red-600" aria-hidden="true"></span> Gagal memuat layanan peta';
                });
        });
    </script>
@endpush
