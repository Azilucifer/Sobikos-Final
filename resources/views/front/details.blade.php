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
        $reviewCount = $boardingHouse->testimonials->count();
        $avgRating = $reviewCount > 0 ? (float) $boardingHouse->testimonials->avg('rating') : null;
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
                        @if($reviewCount > 0 && $avgRating !== null)
                            <span class="inline-flex items-center gap-1 rounded-full border border-border bg-card px-2.5 py-0.5 text-xs font-medium text-foreground tabular-nums">
                                <svg class="size-3.5 fill-current text-amber-500 shrink-0" viewBox="0 0 20 20" aria-hidden="true">
                                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 0 0 .95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 0 0-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 0 0-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 0 0-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 0 0 .951-.69l1.07-3.292Z" />
                                </svg>
                                <span>{{ number_format($avgRating, 1) }}</span>
                                <span class="text-muted-foreground font-normal">({{ $reviewCount }} ulasan)</span>
                            </span>
                        @endif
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

                @php
                    $ownerPhone = preg_replace('/[^0-9]/', '', (string) ($boardingHouse->user->phone_number ?? ''));
                    if ($ownerPhone && str_starts_with($ownerPhone, '0')) {
                        $ownerPhone = '62' . substr($ownerPhone, 1);
                    }
                    $surveyMessage = rawurlencode("Halo, saya tertarik dengan {$boardingHouse->name} di SobiKos. Apakah saya bisa bertanya lebih lanjut atau menjadwalkan survei lokasi?");
                    $isFavorited = auth()->check() && auth()->user()->favoriteBoardingHouses()->where('boarding_house_id', $boardingHouse->id)->exists();
                @endphp
                <div class="flex flex-wrap items-center gap-2.5 shrink-0">
                    @auth
                        <form method="POST" action="{{ route('front.favorites.toggle', $boardingHouse) }}">
                            @csrf
                            <x-ui.button type="submit" variant="{{ $isFavorited ? 'secondary' : 'outline' }}">
                                <svg class="size-4 {{ $isFavorited ? 'fill-current text-rose-600' : 'text-muted-foreground' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12Z" />
                                </svg>
                                <span>{{ $isFavorited ? 'Tersimpan' : 'Simpan kos' }}</span>
                            </x-ui.button>
                        </form>
                    @endauth
                    @if($ownerPhone)
                        <x-ui.button
                            href="https://wa.me/{{ $ownerPhone }}?text={{ $surveyMessage }}"
                            target="_blank"
                            rel="noopener noreferrer"
                            variant="outline"
                        >
                            Tanya pemilik / Jadwalkan survei
                        </x-ui.button>
                    @endif
                </div>
            </div>

            @php
                $gallerySlides = collect([
                    [
                        'url'   => Storage::url($boardingHouse->thumbnail),
                        'label' => 'Foto Utama',
                    ],
                ])->merge(
                    $boardingHouse->images->map(fn ($img) => [
                        'url'   => Storage::url($img->image),
                        'label' => $img->label ?: 'Area Kos',
                    ])
                )->values();
            @endphp

            <div
                x-data="{
                    slides: @js($gallerySlides),
                    active: 0,
                    lightbox: false,
                    next() { this.active = (this.active + 1) % this.slides.length; },
                    prev() { this.active = (this.active - 1 + this.slides.length) % this.slides.length; }
                }"
                @keydown.escape.window="lightbox = false"
                @keydown.arrow-right.window="if (lightbox) next()"
                @keydown.arrow-left.window="if (lightbox) prev()"
                class="flex flex-col gap-3"
            >
                <div class="relative aspect-[16/9] md:aspect-[21/9] w-full overflow-hidden rounded-xl border border-border bg-muted group">
                    <img
                        :src="slides[active].url"
                        :alt="slides[active].label + ' — {{ $boardingHouse->name }}'"
                        @click="lightbox = true"
                        class="size-full object-cover cursor-zoom-in transition-opacity duration-200"
                    >

                    <div class="absolute left-3.5 bottom-3.5 flex items-center gap-2">
                        <span class="rounded-md bg-stone-950/75 px-3 py-1 text-xs font-medium text-white backdrop-blur-sm" x-text="slides[active].label"></span>
                        <span class="rounded-md bg-stone-950/65 px-2.5 py-1 text-xs text-white/90 tabular-nums backdrop-blur-sm" x-text="(active + 1) + ' / ' + slides.length"></span>
                    </div>

                    @if($gallerySlides->count() > 1)
                        <button
                            type="button"
                            @click.stop="prev()"
                            aria-label="Foto sebelumnya"
                            class="absolute left-3 top-1/2 -translate-y-1/2 size-9 rounded-full bg-card/90 border border-border text-foreground flex items-center justify-center shadow-sm hover:bg-card transition-colors cursor-pointer"
                        >
                            <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5 8.25 12l7.5-7.5" />
                            </svg>
                        </button>
                        <button
                            type="button"
                            @click.stop="next()"
                            aria-label="Foto berikutnya"
                            class="absolute right-3 top-1/2 -translate-y-1/2 size-9 rounded-full bg-card/90 border border-border text-foreground flex items-center justify-center shadow-sm hover:bg-card transition-colors cursor-pointer"
                        >
                            <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5" />
                            </svg>
                        </button>
                    @endif
                </div>

                @if($gallerySlides->count() > 1)
                    <div class="flex items-center gap-2.5 overflow-x-auto pb-1">
                        @foreach($gallerySlides as $idx => $slide)
                            <button
                                type="button"
                                @click="active = {{ $idx }}"
                                :class="active === {{ $idx }} ? 'ring-2 ring-primary border-primary' : 'border-border opacity-75 hover:opacity-100'"
                                class="relative shrink-0 w-28 sm:w-32 aspect-[16/10] rounded-lg overflow-hidden border bg-muted transition-all cursor-pointer"
                            >
                                <img src="{{ $slide['url'] }}" alt="{{ $slide['label'] }}" loading="lazy" class="size-full object-cover">
                                <span class="absolute inset-x-0 bottom-0 bg-stone-950/70 px-1.5 py-0.5 text-[10px] font-medium text-white truncate">
                                    {{ $slide['label'] }}
                                </span>
                            </button>
                        @endforeach
                    </div>
                @endif

                {{-- Lightbox Preview Ukuran Penuh --}}
                <div
                    x-cloak
                    x-show="lightbox"
                    x-transition.opacity.duration.150ms
                    @click="lightbox = false"
                    class="fixed inset-0 z-[100] bg-stone-950/85 backdrop-blur-sm flex items-center justify-center p-4"
                    role="dialog"
                    aria-modal="true"
                    aria-label="Galeri foto properti"
                >
                    <div @click.stop class="relative max-w-5xl w-full flex flex-col items-center gap-3">
                        <img :src="slides[active].url" :alt="slides[active].label" class="max-h-[82vh] w-auto max-w-full rounded-xl object-contain shadow-2xl">
                        <div class="flex items-center gap-3 text-sm text-white">
                            <span class="font-medium" x-text="slides[active].label"></span>
                            <span class="text-white/70 tabular-nums" x-text="'(' + (active + 1) + ' / ' + slides.length + ')'"></span>
                            <button type="button" @click="lightbox = false" class="ml-3 rounded-md bg-white/15 px-3 py-1 text-xs font-medium hover:bg-white/25 cursor-pointer">
                                Tutup
                            </button>
                        </div>
                    </div>
                </div>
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

                {{-- Peraturan Kos & Biaya Tambahan --}}
                @if($boardingHouse->house_rules || $boardingHouse->additional_fees)
                    <x-ui.card class="p-6">
                        <h2 class="text-lg font-semibold text-foreground mb-4">Peraturan kos & biaya tambahan</h2>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-5 text-sm">
                            @if($boardingHouse->house_rules)
                                <div class="rounded-lg border border-border bg-background p-4">
                                    <h3 class="text-xs font-semibold uppercase tracking-wider text-muted-foreground mb-2">Peraturan hunian</h3>
                                    <p class="text-foreground/90 whitespace-pre-line leading-relaxed">{{ $boardingHouse->house_rules }}</p>
                                </div>
                            @endif
                            @if($boardingHouse->additional_fees)
                                <div class="rounded-lg border border-border bg-background p-4">
                                    <h3 class="text-xs font-semibold uppercase tracking-wider text-muted-foreground mb-2">Biaya tambahan & ketentuan</h3>
                                    <p class="text-foreground/90 whitespace-pre-line leading-relaxed">{{ $boardingHouse->additional_fees }}</p>
                                </div>
                            @endif
                        </div>
                    </x-ui.card>
                @endif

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

                                @if($room->images->count() > 0)
                                    <div class="flex items-center gap-2 overflow-x-auto pb-0.5">
                                        @foreach($room->images->take(4) as $roomImg)
                                            <a href="{{ Storage::url($roomImg->image) }}" target="_blank" rel="noopener noreferrer" class="shrink-0 w-16 h-12 rounded-md overflow-hidden border border-border bg-muted hover:opacity-90 transition-opacity">
                                                <img src="{{ Storage::url($roomImg->image) }}" alt="Foto {{ $room->name }}" loading="lazy" class="size-full object-cover">
                                            </a>
                                        @endforeach
                                    </div>
                                @endif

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

            const savedLat = @json($boardingHouse->latitude !== null ? (float) $boardingHouse->latitude : null);
            const savedLng = @json($boardingHouse->longitude !== null ? (float) $boardingHouse->longitude : null);
            const statusEl = document.getElementById('mapStatus');

            if (savedLat !== null && savedLng !== null) {
                detailMap.setView([savedLat, savedLng], 16);
                L.marker([savedLat, savedLng]).addTo(detailMap)
                    .bindPopup(@json('<strong>' . e($boardingHouse->name) . '</strong><br>' . e($boardingHouse->address)))
                    .openPopup();
                if (statusEl) {
                    statusEl.innerHTML = '<span class="size-2 rounded-full bg-emerald-600" aria-hidden="true"></span> Koordinat lokasi tersimpan';
                }
                return;
            }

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
