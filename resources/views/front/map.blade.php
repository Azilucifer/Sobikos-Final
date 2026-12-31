@extends('layouts.front')

@section('title', 'Peta Lokasi Kos — SobiKos')

@push('head')
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"
          integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin="" />
@endpush

@section('content')
    <section class="border-b border-border bg-card">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 sm:py-10">
            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4">
                <div>
                    <h1 class="text-2xl sm:text-3xl font-semibold tracking-tight text-foreground">Peta lokasi kos di Indonesia</h1>
                    <p class="mt-1.5 text-sm text-muted-foreground max-w-2xl">
                        Telusuri area jalan dan kampus melalui OpenStreetMap atau pilih langsung properti kos terdaftar untuk memusatkan peta.
                    </p>
                </div>
                <x-ui.badge variant="secondary" class="self-start sm:self-auto tabular-nums">
                    {{ $boardingHouses->count() }} properti terdaftar
                </x-ui.badge>
            </div>
        </div>
    </section>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
            {{-- Panel Kiri: Pencarian Alamat & Daftar Kos --}}
            <div class="lg:col-span-4 flex flex-col gap-5">
                {{-- Pencarian Alamat --}}
                <x-ui.card class="p-5">
                    <label for="searchInput" class="block text-sm font-medium text-foreground mb-2">Cari alamat atau area</label>
                    <div class="flex gap-2">
                        <x-ui.input
                            id="searchInput"
                            placeholder="Contoh: Sukabirus, Bandung"
                            autocomplete="off"
                            class="flex-1"
                        />
                        <x-ui.button type="button" onclick="searchLocation()" id="searchBtn" size="icon" aria-label="Cari lokasi di peta">
                            <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
                            </svg>
                        </x-ui.button>
                    </div>
                    <p id="mapFeedback" class="text-xs text-muted-foreground mt-2">Pencarian dibatasi khusus wilayah Indonesia.</p>
                </x-ui.card>

                {{-- Hasil Pencarian Nominatim --}}
                <x-ui.card id="searchResults" class="overflow-hidden hidden">
                    <div class="px-5 py-3 bg-secondary/70 border-b border-border flex items-center justify-between">
                        <h2 class="text-xs font-semibold text-foreground">Hasil pencarian peta</h2>
                        <button type="button" onclick="document.getElementById('searchResults').classList.add('hidden')" class="text-xs text-muted-foreground hover:text-foreground cursor-pointer">
                            Tutup
                        </button>
                    </div>
                    <div id="resultsList" class="max-h-[260px] overflow-y-auto divide-y divide-border"></div>
                </x-ui.card>

                {{-- Daftar Properti SobiKos --}}
                <x-ui.card class="overflow-hidden">
                    <div class="px-5 py-3.5 bg-secondary/70 border-b border-border flex items-center justify-between gap-2">
                        <h2 class="text-sm font-semibold text-foreground tabular-nums">Properti SobiKos ({{ $boardingHouses->count() }})</h2>
                        <form method="GET" action="{{ route('front.map') }}">
                            <label for="mapCityFilter" class="sr-only">Filter kota</label>
                            <select id="mapCityFilter" name="city" onchange="this.form.submit()" class="rounded-md border-input bg-card py-1 pl-2.5 pr-7 text-xs text-foreground focus:border-primary focus:ring-ring/20">
                                <option value="">Semua kota</option>
                                @foreach($cities as $city)
                                    <option value="{{ $city->slug }}" {{ ($cityFilter ?? '') == $city->slug ? 'selected' : '' }}>
                                        {{ $city->name }}
                                    </option>
                                @endforeach
                            </select>
                        </form>
                    </div>

                    <div class="max-h-[380px] overflow-y-auto divide-y divide-border">
                        @forelse($boardingHouses as $kos)
                            <div class="p-4 flex flex-col gap-2.5 hover:bg-secondary/40 transition-colors">
                                <div class="flex items-start justify-between gap-2">
                                    <div class="min-w-0">
                                        <h3 class="text-sm font-medium text-foreground truncate">{{ $kos->name }}</h3>
                                        <p class="text-xs text-muted-foreground truncate mt-0.5">{{ $kos->city->name }} &bull; {{ $kos->category->name }}</p>
                                    </div>
                                    <span class="text-xs font-semibold text-foreground tabular-nums shrink-0">
                                        Rp {{ number_format($kos->rooms_min_price_per_month ?? 0, 0, ',', '.') }}
                                    </span>
                                </div>

                                <div class="flex items-center gap-2">
                                    <x-ui.button
                                        type="button"
                                        variant="secondary"
                                        size="sm"
                                        onclick="locatePropertyOnMap(@js($kos->address . ', ' . $kos->city->name), @js($kos->name), @js(route('front.details', $kos->slug)), @js($kos->latitude !== null ? (float) $kos->latitude : null), @js($kos->longitude !== null ? (float) $kos->longitude : null))"
                                    >
                                        Tampilkan di peta
                                    </x-ui.button>
                                    <x-ui.button href="{{ route('front.details', $kos->slug) }}" variant="outline" size="sm">
                                        Lihat kamar
                                    </x-ui.button>
                                </div>
                            </div>
                        @empty
                            <div class="p-6 text-center text-xs text-muted-foreground">
                                Belum ada properti terdaftar pada filter kota ini.
                            </div>
                        @endforelse
                    </div>
                </x-ui.card>
            </div>

            {{-- Panel Kanan: Peta Interaktif --}}
            <div class="lg:col-span-8">
                <x-ui.card class="overflow-hidden">
                    <div class="px-5 py-3 bg-secondary/50 border-b border-border flex items-center justify-between gap-2">
                        <span id="mapLiveLabel" class="inline-flex items-center gap-2 text-xs font-medium text-foreground">
                            <span class="size-2 rounded-full bg-emerald-600" aria-hidden="true"></span>
                            Peta interaktif wilayah Indonesia
                        </span>
                        <span id="coordsDisplay" class="text-xs text-muted-foreground font-mono tabular-nums">
                            -2.5000, 118.0000
                        </span>
                    </div>
                    <div id="map" class="h-[460px] sm:h-[580px] w-full z-0"></div>
                </x-ui.card>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"
            integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>
    <script>
        const map = L.map('map').setView([-2.5, 118.0], 5);

        L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 19,
            attribution: '&copy; OpenStreetMap contributors'
        }).addTo(map);

        const markersLayer = L.layerGroup().addTo(map);
        const feedbackEl = document.getElementById('mapFeedback');

        function escapeHtml(value) {
            return String(value ?? '')
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;')
                .replace(/'/g, '&#39;');
        }

        map.on('mousemove', function(e) {
            document.getElementById('coordsDisplay').textContent =
                e.latlng.lat.toFixed(4) + ', ' + e.latlng.lng.toFixed(4);
        });

        async function searchLocation() {
            const query = document.getElementById('searchInput').value.trim();
            if (!query) {
                feedbackEl.textContent = 'Ketik nama jalan, kampus, atau kota terlebih dahulu.';
                return;
            }

            feedbackEl.textContent = 'Mencari koordinat lokasi...';

            try {
                const url = 'https://nominatim.openstreetmap.org/search?' + new URLSearchParams({
                    q: query,
                    format: 'json',
                    addressdetails: 1,
                    limit: 8,
                    countrycodes: 'id'
                });

                const response = await fetch(url, {
                    headers: {
                        'Accept': 'application/json',
                        'User-Agent': 'SobiKos/1.0'
                    }
                });

                if (!response.ok) throw new Error('HTTP ' + response.status);
                const data = await response.json();

                markersLayer.clearLayers();
                const resultsContainer = document.getElementById('searchResults');
                const resultsList = document.getElementById('resultsList');
                resultsList.innerHTML = '';
                resultsContainer.classList.remove('hidden');

                if (data.length === 0) {
                    feedbackEl.textContent = 'Lokasi tidak ditemukan. Coba kata kunci yang lebih spesifik.';
                    resultsList.innerHTML = '<div class="p-5 text-center text-xs text-muted-foreground">Tidak ada titik lokasi yang cocok.</div>';
                    return;
                }

                feedbackEl.textContent = data.length + ' titik lokasi ditemukan.';
                const bounds = [];

                data.forEach((place, index) => {
                    const lat = parseFloat(place.lat);
                    const lon = parseFloat(place.lon);
                    bounds.push([lat, lon]);

                    const title = escapeHtml(place.display_name.split(',')[0]);
                    const safeDisplay = escapeHtml(place.display_name);
                    L.marker([lat, lon])
                        .addTo(markersLayer)
                        .bindPopup(`<div style="min-width:190px;"><strong>${title}</strong><p style="font-size:12px;color:#57534e;margin:4px 0 0;">${safeDisplay}</p></div>`);

                    const btn = document.createElement('button');
                    btn.type = 'button';
                    btn.onclick = () => flyToLocation(lat, lon, index);
                    btn.className = 'w-full text-left px-4 py-3 hover:bg-secondary/60 transition-colors flex items-start gap-3 cursor-pointer';
                    btn.innerHTML = `
                        <span class="size-6 rounded-md bg-secondary border border-border text-foreground text-xs font-medium inline-flex items-center justify-center shrink-0 tabular-nums">${index + 1}</span>
                        <span class="min-w-0 flex-1">
                            <span class="block text-sm font-medium text-foreground truncate">${title}</span>
                            <span class="block text-xs text-muted-foreground line-clamp-2 mt-0.5">${safeDisplay}</span>
                        </span>
                    `;
                    resultsList.appendChild(btn);
                });

                if (bounds.length > 0) {
                    map.fitBounds(bounds, { padding: [48, 48], maxZoom: 15 });
                }
            } catch (error) {
                console.error(error);
                feedbackEl.textContent = 'Gagal menghubungi layanan peta. Periksa koneksi internet Anda.';
            }
        }

        function flyToLocation(lat, lon, index) {
            map.flyTo([lat, lon], 16, { duration: 1.0 });
            const markers = markersLayer.getLayers();
            if (markers[index]) {
                setTimeout(() => markers[index].openPopup(), 500);
            }
        }

        async function locatePropertyOnMap(addressQuery, kosName, detailUrl, savedLat = null, savedLng = null) {
            document.getElementById('searchInput').value = addressQuery;

            const safeKosName = escapeHtml(kosName);
            const safeAddress = escapeHtml(addressQuery);
            const safeDetailUrl = escapeHtml(detailUrl);

            if (savedLat !== null && savedLng !== null) {
                markersLayer.clearLayers();
                map.flyTo([savedLat, savedLng], 16, { duration: 1.0 });
                L.marker([savedLat, savedLng])
                    .addTo(markersLayer)
                    .bindPopup(`<div style="min-width:190px;"><strong>${safeKosName}</strong><p style="font-size:12px;color:#57534e;margin:4px 0 6px;">${safeAddress}</p><a href="${safeDetailUrl}" style="font-size:12px;font-weight:600;color:#1e3a8a;">Lihat kamar &rarr;</a></div>`)
                    .openPopup();
                feedbackEl.textContent = 'Menampilkan koordinat tersimpan untuk ' + kosName + '.';
                return;
            }

            feedbackEl.textContent = 'Memusatkan peta ke alamat kos...';

            try {
                const url = 'https://nominatim.openstreetmap.org/search?' + new URLSearchParams({
                    q: addressQuery,
                    format: 'json',
                    limit: 1,
                    countrycodes: 'id'
                });
                const response = await fetch(url, {
                    headers: { 'Accept': 'application/json', 'User-Agent': 'SobiKos/1.0' }
                });
                const data = await response.json();

                markersLayer.clearLayers();
                if (data.length > 0) {
                    const lat = parseFloat(data[0].lat);
                    const lon = parseFloat(data[0].lon);
                    map.flyTo([lat, lon], 16, { duration: 1.0 });
                    L.marker([lat, lon])
                        .addTo(markersLayer)
                        .bindPopup(`<div style="min-width:190px;"><strong>${safeKosName}</strong><p style="font-size:12px;color:#57534e;margin:4px 0 6px;">${safeAddress}</p><a href="${safeDetailUrl}" style="font-size:12px;font-weight:600;color:#1e3a8a;">Lihat kamar &rarr;</a></div>`)
                        .openPopup();
                    feedbackEl.textContent = 'Menampilkan lokasi ' + kosName + '.';
                } else {
                    feedbackEl.textContent = 'Nama jalan spesifik belum terindeks di peta publik. Silakan klik Lihat kamar untuk detail alamat.';
                }
            } catch (err) {
                console.error(err);
                feedbackEl.textContent = 'Gagal memuat koordinat kos.';
            }
        }

        document.getElementById('searchInput').addEventListener('keydown', function(e) {
            if (e.key === 'Enter') {
                e.preventDefault();
                searchLocation();
            }
        });
    </script>
@endpush
