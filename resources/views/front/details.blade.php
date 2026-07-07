@extends('layouts.front')

@section('content')

{{-- SECTION 1: HEADER BANNER --}}
<div class="relative h-[50vh] bg-gray-900">
    <img src="{{ Storage::url($boardingHouse->thumbnail) }}" class="w-full h-full object-cover opacity-60">
    <div class="absolute inset-0 flex flex-col justify-center items-center text-white text-center px-4">
        <h1 class="text-4xl md:text-5xl font-extrabold mb-2 tracking-tight">{{ $boardingHouse->name }}</h1>
        <p class="text-xl bg-blue-600 px-6 py-2 rounded-full bg-opacity-90 font-semibold shadow-lg backdrop-blur-sm">
            {{ $boardingHouse->city->name }} &bull; {{ $boardingHouse->category->name }}
        </p>
    </div>
</div>

{{-- SECTION 2: KONTEN UTAMA --}}
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    {{-- ALERT ERROR (Untuk menangkap pesan error dari BookingController) --}}
    @if(session('error'))
        <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-8 rounded shadow-sm animate-pulse" role="alert">
            <p class="font-bold">Perhatian!</p>
            <p>{{ session('error') }}</p>
        </div>
    @endif
    
    @if(session('success'))
        <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-8 rounded shadow-sm" role="alert">
            <p class="font-bold">Berhasil!</p>
            <p>{{ session('success') }}</p>
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-12">
        
        {{-- KOLOM KIRI: INFO, FASILITAS, TESTIMONI --}}
        <div class="lg:col-span-2 space-y-12">
            
            {{-- TENTANG KOS --}}
            <div class="bg-white p-8 rounded-2xl shadow-sm border border-gray-100">
                <h2 class="text-2xl font-bold mb-4 text-gray-900 border-b pb-4">Tentang Kos Ini</h2>
                <p class="text-gray-600 leading-relaxed text-lg mb-6">{{ $boardingHouse->description }}</p>
                
                <div class="bg-gray-50 p-4 rounded-xl border border-gray-200">
                    <h3 class="font-bold text-gray-900 mb-1 flex items-center gap-2">
                        <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                        Alamat Lengkap:
                    </h3>
                    <p class="text-gray-600 ml-7">{{ $boardingHouse->address }}</p>
                </div>
            </div>

            {{-- PETA LOKASI KOS (TUGAS 1 - LEAFLET MINI MAP) --}}
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="p-6 pb-4">
                    <h2 class="text-2xl font-bold text-gray-900 flex items-center gap-2">
                        <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"></path></svg>
                        Lokasi di Peta
                    </h2>
                    <p class="text-gray-500 text-sm mt-1">Lokasi otomatis berdasarkan alamat kos</p>
                </div>
                <div id="detailMap" style="height: 350px; width: 100%;"></div>
                <div class="px-6 py-3 bg-gray-50 border-t border-gray-100 flex items-center justify-between">
                    <span id="mapStatus" class="text-xs text-gray-400 flex items-center gap-1.5">
                        <span class="w-2 h-2 bg-yellow-400 rounded-full animate-pulse"></span>
                        Mencari lokasi...
                    </span>
                    <a href="{{ route('front.map') }}" class="text-xs text-blue-600 hover:text-blue-800 font-medium transition flex items-center gap-1">
                        Buka Peta Lengkap
                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path></svg>
                    </a>
                </div>
            </div>

            {{-- Leaflet CSS & JS untuk Detail Map --}}
            <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"
                integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin="" />
            <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"
                integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>
            <script>
                document.addEventListener('DOMContentLoaded', function() {
                    // Inisialisasi peta mini di halaman detail
                    const detailMap = L.map('detailMap').setView([-2.5, 118.0], 5);
                    L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
                        maxZoom: 19,
                        attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a>'
                    }).addTo(detailMap);

                    // Auto-geocoding alamat kos via Nominatim API
                    const address = @json($boardingHouse->address . ', ' . $boardingHouse->city->name . ', Indonesia');
                    const url = `https://nominatim.openstreetmap.org/search?` + new URLSearchParams({
                        q: address,
                        format: 'json',
                        limit: 1,
                        countrycodes: 'id'
                    });

                    fetch(url, {
                        headers: { 'User-Agent': 'SobiKos/1.0' }
                    })
                    .then(res => res.json())
                    .then(data => {
                        const statusEl = document.getElementById('mapStatus');
                        if (data.length > 0) {
                            const lat = parseFloat(data[0].lat);
                            const lon = parseFloat(data[0].lon);
                            detailMap.setView([lat, lon], 16);
                            L.marker([lat, lon]).addTo(detailMap)
                                .bindPopup(`<b>{{ $boardingHouse->name }}</b><br>{{ $boardingHouse->address }}`)
                                .openPopup();
                            statusEl.innerHTML = '<span class="w-2 h-2 bg-green-500 rounded-full"></span> Lokasi ditemukan';
                        } else {
                            statusEl.innerHTML = '<span class="w-2 h-2 bg-red-400 rounded-full"></span> Lokasi tidak ditemukan di peta';
                        }
                    })
                    .catch(() => {
                        document.getElementById('mapStatus').innerHTML =
                            '<span class="w-2 h-2 bg-red-400 rounded-full"></span> Gagal memuat peta';
                    });
                });
            </script>

            {{-- FASILITAS UNGGULAN --}}
            <div>
                <h2 class="text-2xl font-bold mb-6 text-gray-900">Fasilitas Unggulan</h2>
                <div class="grid grid-cols-2 md:grid-cols-3 gap-4">
                    @php
                        // Logika: Ambil semua kamar -> Ambil bonusnya -> Ratakan listnya -> Hapus duplikat
                        $bonuses = $boardingHouse->rooms->pluck('bonuses')->flatten()->unique('id');
                    @endphp

                    @forelse($bonuses as $bonus)
                    <div class="bg-white p-4 rounded-xl border border-gray-100 flex items-center space-x-3 shadow-sm hover:shadow-md transition group">
                        <img src="{{ Storage::url($bonus->image) }}" class="w-10 h-10 object-contain group-hover:scale-110 transition duration-300">
                        <div>
                            <h4 class="font-bold text-gray-900 text-sm">{{ $bonus->name }}</h4>
                            <p class="text-xs text-gray-500">{{ Str::limit($bonus->description, 20) }}</p>
                        </div>
                    </div>
                    @empty
                    <div class="col-span-3 text-gray-400 italic">Belum ada data fasilitas.</div>
                    @endforelse
                </div>
            </div>

            {{-- REVIEW PENGHUNI (UPDATED LOGIC) --}}
            @if($boardingHouse->testimonials->count() > 0)
            <div>
                <h2 class="text-2xl font-bold mb-6 text-gray-900 flex items-center gap-2">
                    Review Penghuni 
                    <span class="text-sm font-normal text-gray-500 bg-gray-100 px-2 py-1 rounded-full">{{ $boardingHouse->testimonials->count() }}</span>
                </h2>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    @foreach($boardingHouse->testimonials as $testi)
                    <div class="bg-white p-5 rounded-2xl border border-gray-100 shadow-sm flex items-start space-x-4 hover:shadow-md transition">
                        
                        {{-- FOTO PROFIL (LOGIKA FIX: CEK USER AVATAR) --}}
                        <div class="flex-shrink-0">
                            @if($testi->user && $testi->user->avatar)
                                <img src="{{ Storage::url($testi->user->avatar) }}" 
                                     class="w-12 h-12 rounded-full object-cover border-2 border-white shadow-sm"
                                     alt="{{ $testi->user->name }}">
                            @else
                                <div class="w-12 h-12 rounded-full bg-blue-100 flex items-center justify-center text-blue-600 font-bold border-2 border-white shadow-sm text-lg">
                                    {{ substr($testi->user->name ?? 'U', 0, 1) }}
                                </div>
                            @endif
                        </div>

                        {{-- KONTEN TESTIMONI --}}
                        <div class="flex-1">
                            <div class="flex justify-between items-start mb-1">
                                <h4 class="font-bold text-gray-900 text-sm">{{ $testi->user->name ?? 'Pengguna' }}</h4>
                                <span class="text-xs text-gray-400">{{ $testi->created_at->diffForHumans() }}</span>
                            </div>
                            
                            <div class="flex text-yellow-400 text-xs mb-2">
                                @for($i = 0; $i < $testi->rating; $i++)
                                    <svg class="w-4 h-4 fill-current" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                                @endfor
                            </div>
                            
                            <p class="text-gray-600 text-sm italic leading-relaxed">"{{ $testi->content }}"</p>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
            @endif

        </div>

        {{-- KOLOM KANAN: PILIH KAMAR (STICKY) --}}
        <div class="lg:col-span-1">
            <div class="bg-white p-6 rounded-2xl shadow-lg border border-blue-50 sticky top-24">
                <div class="border-b border-gray-100 pb-4 mb-4">
                    <h3 class="text-xl font-bold text-gray-900">Pilih Kamar</h3>
                    <p class="text-gray-500 text-sm">Tersedia {{ $boardingHouse->rooms->where('is_available', true)->count() }} kamar kosong</p>
                </div>

                <div class="space-y-4 max-h-[600px] overflow-y-auto pr-1 custom-scrollbar">
                    @forelse($boardingHouse->rooms as $room)
                    <div class="border rounded-xl p-4 transition duration-200 relative group 
                        {{ $room->is_available 
                            ? 'hover:border-blue-500 hover:shadow-md bg-white border-gray-200' 
                            : 'opacity-70 bg-gray-50 border-gray-100 cursor-not-allowed' 
                        }}">
                        
                        <div class="flex justify-between items-start mb-3">
                            <div>
                                <h4 class="font-bold text-lg text-gray-900 group-hover:text-blue-700 transition">{{ $room->name }}</h4>
                                <p class="text-xs text-gray-500 bg-gray-100 px-2 py-1 rounded-md inline-block mt-1">
                                    {{ $room->room_type }} • {{ $room->square_feet }} m²
                                </p>
                            </div>
                            <div class="text-right">
                                <p class="font-bold text-blue-600 text-lg">Rp {{ number_format($room->price_per_month / 1000, 0) }}k</p>
                                <p class="text-[10px] text-gray-400 uppercase tracking-wide">per bulan</p>
                            </div>
                        </div>

                        {{-- LOGIKA TOMBOL BOOKING --}}
                        <div class="mt-4 pt-3 border-t border-gray-100 flex justify-between items-center">
                            @if($room->is_available)
                                <span class="flex items-center text-xs font-bold text-green-600 bg-green-50 px-2 py-1 rounded-full border border-green-100">
                                    <span class="w-2 h-2 bg-green-500 rounded-full mr-2 animate-pulse"></span>
                                    Tersedia
                                </span>
                                <a href="{{ route('front.booking', [$boardingHouse->slug, $room->id]) }}" 
                                   class="bg-blue-600 text-white text-sm font-bold px-5 py-2 rounded-lg hover:bg-blue-700 transition shadow-sm hover:shadow-lg transform hover:-translate-y-0.5">
                                    Pesan Sekarang
                                </a>
                            @else
                                <span class="flex items-center text-xs font-bold text-red-500 bg-red-50 px-2 py-1 rounded-full border border-red-100">
                                    <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                                    Penuh / Booked
                                </span>
                                <button disabled class="bg-gray-200 text-gray-400 text-sm font-bold px-4 py-2 rounded-lg cursor-not-allowed">
                                    Tidak Tersedia
                                </button>
                            @endif
                        </div>
                    </div>
                    @empty
                    <div class="text-center py-8 bg-gray-50 rounded-xl border border-dashed border-gray-300">
                        <p class="text-gray-500 text-sm">Belum ada kamar yang didaftarkan.</p>
                    </div>
                    @endforelse
                </div>
            </div>
        </div>

    </div>
</div>
@endsection