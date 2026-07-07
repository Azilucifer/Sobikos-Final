@extends('layouts.front')

@section('content')

{{-- LEAFLET CSS & JS (CDN) --}}
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"
    integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin="" />
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"
    integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>

<style>
    /* Custom scrollbar untuk hasil pencarian */
    .search-results-container::-webkit-scrollbar { width: 6px; }
    .search-results-container::-webkit-scrollbar-track { background: transparent; }
    .search-results-container::-webkit-scrollbar-thumb { background: rgba(59, 130, 246, 0.3); border-radius: 3px; }
    .search-results-container::-webkit-scrollbar-thumb:hover { background: rgba(59, 130, 246, 0.5); }

    /* Animasi fade-in untuk hasil */
    @keyframes fadeSlideUp {
        from { opacity: 0; transform: translateY(10px); }
        to { opacity: 1; transform: translateY(0); }
    }
    .result-item { animation: fadeSlideUp 0.3s ease-out forwards; }
    .result-item:nth-child(1) { animation-delay: 0.05s; }
    .result-item:nth-child(2) { animation-delay: 0.10s; }
    .result-item:nth-child(3) { animation-delay: 0.15s; }
    .result-item:nth-child(4) { animation-delay: 0.20s; }
    .result-item:nth-child(5) { animation-delay: 0.25s; }

    /* Pulsing dot untuk marker custom */
    @keyframes pulse-ring {
        0% { transform: scale(0.5); opacity: 1; }
        80%, 100% { transform: scale(2.5); opacity: 0; }
    }
    .pulse-marker {
        width: 20px; height: 20px;
        border-radius: 50%;
        background: rgba(59, 130, 246, 0.9);
        border: 3px solid white;
        box-shadow: 0 2px 8px rgba(0,0,0,0.3);
    }
</style>

{{-- HERO HEADER --}}
<div class="relative bg-gradient-to-br from-blue-900 via-blue-800 to-indigo-900 py-16 overflow-hidden">
    {{-- Decorative shapes --}}
    <div class="absolute top-0 left-0 w-72 h-72 bg-blue-500 rounded-full mix-blend-multiply filter blur-3xl opacity-20 animate-pulse"></div>
    <div class="absolute bottom-0 right-0 w-96 h-96 bg-indigo-500 rounded-full mix-blend-multiply filter blur-3xl opacity-20 animate-pulse" style="animation-delay: 1s;"></div>

    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <div class="inline-flex items-center gap-2 bg-white/10 backdrop-blur-sm text-blue-200 text-sm font-medium px-4 py-2 rounded-full mb-6 border border-white/10">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
            Powered by OpenStreetMap & Nominatim
        </div>
        <h1 class="text-4xl md:text-5xl font-extrabold text-white mb-4 tracking-tight">
            Peta Lokasi <span class="text-yellow-400">Kos</span>
        </h1>
        <p class="text-blue-200 text-lg max-w-2xl mx-auto">
            Cari alamat dan temukan lokasi kos impianmu di seluruh Indonesia 🇮🇩
        </p>
    </div>
</div>

{{-- MAIN CONTENT --}}
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 -mt-8 pb-16 relative z-10">
    <div class="grid grid-cols-1 lg:grid-cols-4 gap-6">

        {{-- PANEL KIRI: SEARCH --}}
        <div class="lg:col-span-1 space-y-4">
            {{-- Search Card --}}
            <div class="bg-white rounded-2xl shadow-xl border border-gray-100 p-6">
                <h2 class="font-bold text-gray-900 text-lg mb-4 flex items-center gap-2">
                    <span class="w-8 h-8 bg-blue-100 rounded-lg flex items-center justify-center">
                        <svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                    </span>
                    Cari Alamat
                </h2>

                <div class="relative">
                    <input type="text" id="searchInput"
                        placeholder="Ketik alamat, nama jalan, kota..."
                        class="w-full pl-4 pr-12 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition text-sm bg-gray-50 focus:bg-white"
                        autocomplete="off">
                    <button onclick="searchLocation()" id="searchBtn"
                        class="absolute right-2 top-1/2 -translate-y-1/2 bg-blue-600 hover:bg-blue-700 text-white p-2 rounded-lg transition-all duration-200 hover:shadow-lg active:scale-95">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                    </button>
                </div>
                <p class="text-xs text-gray-400 mt-2">Tekan Enter atau klik tombol cari. Hasil dibatasi wilayah Indonesia.</p>
            </div>

            {{-- Search Results --}}
            <div id="searchResults" class="bg-white rounded-2xl shadow-xl border border-gray-100 overflow-hidden hidden">
                <div class="px-5 py-3 bg-gradient-to-r from-blue-50 to-indigo-50 border-b border-gray-100">
                    <h3 class="font-bold text-sm text-blue-900 flex items-center gap-2">
                        <svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path></svg>
                        Hasil Pencarian
                    </h3>
                </div>
                <div id="resultsList" class="search-results-container max-h-[400px] overflow-y-auto p-3 space-y-2">
                    {{-- Hasil pencarian diisi via JavaScript --}}
                </div>
            </div>

            {{-- Info Card --}}
            <div class="bg-gradient-to-br from-amber-50 to-yellow-50 rounded-2xl border border-amber-100 p-5">
                <h3 class="font-bold text-amber-900 text-sm mb-2 flex items-center gap-2">
                    <svg class="w-4 h-4 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    Tips Pencarian
                </h3>
                <ul class="text-xs text-amber-800 space-y-1.5">
                    <li class="flex items-start gap-1.5">
                        <span class="text-amber-500 mt-0.5">•</span>
                        Gunakan nama jalan lengkap untuk hasil akurat
                    </li>
                    <li class="flex items-start gap-1.5">
                        <span class="text-amber-500 mt-0.5">•</span>
                        Tambahkan nama kota (misal: "Jl. Sudirman, Bandung")
                    </li>
                    <li class="flex items-start gap-1.5">
                        <span class="text-amber-500 mt-0.5">•</span>
                        Klik marker di peta untuk melihat detail lokasi
                    </li>
                </ul>
            </div>
        </div>

        {{-- PANEL KANAN: MAP --}}
        <div class="lg:col-span-3">
            <div class="bg-white rounded-2xl shadow-xl border border-gray-100 overflow-hidden">
                {{-- Map header bar --}}
                <div class="px-5 py-3 bg-gradient-to-r from-gray-50 to-white border-b border-gray-100 flex items-center justify-between">
                    <div class="flex items-center gap-2">
                        <span class="w-2.5 h-2.5 bg-green-500 rounded-full animate-pulse"></span>
                        <span class="text-sm font-medium text-gray-700">Peta Interaktif Indonesia</span>
                    </div>
                    <div id="coordsDisplay" class="text-xs text-gray-400 font-mono">
                        -2.5000, 118.0000
                    </div>
                </div>
                {{-- Map container --}}
                <div id="map" style="height: 600px; width: 100%;"></div>
            </div>
        </div>

    </div>
</div>

{{-- LOADING OVERLAY --}}
<div id="loadingOverlay" class="fixed inset-0 bg-black/30 backdrop-blur-sm z-[9999] hidden flex items-center justify-center">
    <div class="bg-white rounded-2xl p-8 shadow-2xl flex flex-col items-center gap-4">
        <div class="w-12 h-12 border-4 border-blue-200 border-t-blue-600 rounded-full animate-spin"></div>
        <p class="text-gray-700 font-medium">Mencari lokasi...</p>
    </div>
</div>

<script>
    // =============================
    // INISIALISASI PETA LEAFLET
    // =============================
    const map = L.map('map').setView([-2.5, 118.0], 5); // Center Indonesia

    // Tile Layer: OpenStreetMap
    L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
        maxZoom: 19,
        attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
    }).addTo(map);

    // Layer Group untuk markers hasil pencarian
    let markersLayer = L.layerGroup().addTo(map);

    // Update koordinat saat mouse bergerak di peta
    map.on('mousemove', function(e) {
        document.getElementById('coordsDisplay').textContent =
            e.latlng.lat.toFixed(4) + ', ' + e.latlng.lng.toFixed(4);
    });

    // =============================
    // FUNGSI PENCARIAN (NOMINATIM API)
    // =============================
    async function searchLocation() {
        const query = document.getElementById('searchInput').value.trim();

        if (!query) {
            alert('Masukkan alamat yang ingin dicari.');
            return;
        }

        // Tampilkan loading
        document.getElementById('loadingOverlay').classList.remove('hidden');
        document.getElementById('loadingOverlay').classList.add('flex');

        try {
            // ==========================================================
            // PANGGIL NOMINATIM API (PUBLIC GEOCODING)
            // PENTING: countrycodes=id membatasi hasil ke INDONESIA saja
            // ==========================================================
            const url = `https://nominatim.openstreetmap.org/search?` + new URLSearchParams({
                q: query,
                format: 'json',
                addressdetails: 1,
                limit: 8,
                countrycodes: 'id'  // <-- KHUSUS INDONESIA
            });

            const response = await fetch(url, {
                headers: {
                    'Accept': 'application/json',
                    // Nominatim meminta User-Agent yang jelas (policy mereka)
                    'User-Agent': 'SobiKos/1.0 (sobikos-app@example.com)'
                }
            });

            if (!response.ok) {
                throw new Error(`HTTP Error: ${response.status}`);
            }

            const data = await response.json();

            // Bersihkan markers sebelumnya
            markersLayer.clearLayers();

            const resultsContainer = document.getElementById('searchResults');
            const resultsList = document.getElementById('resultsList');
            resultsList.innerHTML = '';

            if (data.length === 0) {
                // Tidak ada hasil
                resultsContainer.classList.remove('hidden');
                resultsList.innerHTML = `
                    <div class="text-center py-8">
                        <svg class="w-12 h-12 text-gray-300 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        <p class="text-gray-500 font-medium text-sm">Tidak ditemukan</p>
                        <p class="text-gray-400 text-xs mt-1">Coba kata kunci lain atau lebih spesifik</p>
                    </div>`;
                return;
            }

            // Tampilkan hasil
            resultsContainer.classList.remove('hidden');

            const bounds = [];

            data.forEach((place, index) => {
                const lat = parseFloat(place.lat);
                const lon = parseFloat(place.lon);
                bounds.push([lat, lon]);

                // Tambahkan marker ke peta
                const marker = L.marker([lat, lon])
                    .addTo(markersLayer)
                    .bindPopup(`
                        <div style="min-width: 200px; font-family: 'Figtree', sans-serif;">
                            <h4 style="font-weight: 700; font-size: 14px; margin-bottom: 4px; color: #1e3a5f;">
                                ${place.display_name.split(',')[0]}
                            </h4>
                            <p style="font-size: 12px; color: #6b7280; line-height: 1.4;">
                                ${place.display_name}
                            </p>
                            <div style="margin-top: 8px; padding-top: 8px; border-top: 1px solid #e5e7eb; font-size: 11px; color: #9ca3af;">
                                📍 ${lat.toFixed(5)}, ${lon.toFixed(5)}
                            </div>
                        </div>
                    `);

                // Buat item di daftar hasil
                const typeLabel = place.type ? place.type.replace(/_/g, ' ') : 'lokasi';
                const resultItem = document.createElement('div');
                resultItem.className = 'result-item opacity-0';
                resultItem.innerHTML = `
                    <button onclick="flyToLocation(${lat}, ${lon}, ${index})"
                        class="w-full text-left p-3 rounded-xl hover:bg-blue-50 transition-all duration-200 group border border-transparent hover:border-blue-100 hover:shadow-sm">
                        <div class="flex items-start gap-3">
                            <span class="flex-shrink-0 w-8 h-8 bg-blue-100 text-blue-600 rounded-lg flex items-center justify-center text-xs font-bold group-hover:bg-blue-600 group-hover:text-white transition-colors">
                                ${index + 1}
                            </span>
                            <div class="flex-1 min-w-0">
                                <p class="font-semibold text-gray-900 text-sm truncate group-hover:text-blue-700 transition-colors">
                                    ${place.display_name.split(',')[0]}
                                </p>
                                <p class="text-xs text-gray-500 mt-0.5 line-clamp-2 leading-relaxed">
                                    ${place.display_name}
                                </p>
                                <span class="inline-block mt-1.5 text-[10px] font-medium text-blue-600 bg-blue-50 px-2 py-0.5 rounded-full capitalize">
                                    ${typeLabel}
                                </span>
                            </div>
                        </div>
                    </button>`;
                resultsList.appendChild(resultItem);
            });

            // Zoom ke area yang mencakup semua hasil
            if (bounds.length > 0) {
                map.fitBounds(bounds, { padding: [50, 50], maxZoom: 15 });
            }

        } catch (error) {
            console.error('Nominatim API Error:', error);
            alert('Gagal mengambil data lokasi. Pastikan koneksi internet aktif.');
        } finally {
            // Sembunyikan loading
            document.getElementById('loadingOverlay').classList.add('hidden');
            document.getElementById('loadingOverlay').classList.remove('flex');
        }
    }

    // =============================
    // FLY TO LOCATION (KLIK HASIL)
    // =============================
    function flyToLocation(lat, lon, index) {
        map.flyTo([lat, lon], 17, { duration: 1.5 });

        // Buka popup marker yang sesuai
        const markers = markersLayer.getLayers();
        if (markers[index]) {
            setTimeout(() => markers[index].openPopup(), 800);
        }
    }

    // =============================
    // EVENT: ENTER KEY UNTUK SEARCH
    // =============================
    document.getElementById('searchInput').addEventListener('keypress', function(e) {
        if (e.key === 'Enter') {
            searchLocation();
        }
    });
</script>

@endsection
