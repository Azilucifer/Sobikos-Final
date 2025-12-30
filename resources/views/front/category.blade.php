@extends('layouts.front')

@section('content')

{{-- CONTAINER UTAMA --}}
<div class="bg-gray-50 min-h-screen py-10">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        {{-- ================= HEADER CARD (MODERN BLUE STYLE - LEBIH RAPI) ================= --}}
        {{-- Radius diubah jadi rounded-3xl biar tidak terlalu bulat ekstrim --}}
        <div class="bg-blue-800 rounded-3xl p-8 mb-8 border border-blue-700 shadow-xl flex flex-col md:flex-row justify-between items-start md:items-center gap-6 relative overflow-hidden">
            
            {{-- Hiasan Background --}}
            <div class="absolute top-0 right-0 w-64 h-64 bg-white opacity-5 rounded-full -mr-16 -mt-16 blur-3xl"></div>
            <div class="absolute bottom-0 left-0 w-40 h-40 bg-blue-500 opacity-20 rounded-full -ml-10 -mb-10 blur-2xl"></div>
            
            <div class="relative z-10">
                {{-- Breadcrumb --}}
                <a href="{{ route('front.index') }}" class="inline-flex items-center text-sm font-bold text-blue-200 hover:text-white mb-3 transition duration-300">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
                    Kembali ke Beranda
                </a>
                
                {{-- Judul Besar --}}
                <h1 class="text-3xl md:text-4xl font-extrabold text-white tracking-tight">
                    Kategori: <span class="text-yellow-400">{{ $category->name }}</span>
                </h1>
                <p class="text-blue-100 mt-2 text-base max-w-lg">
                    Temukan rekomendasi kos-kosan terbaik khusus untuk kategori {{ strtolower($category->name) }} dengan fasilitas lengkap.
                </p>
            </div>

            {{-- Badge Statistik --}}
            {{-- Radius disesuaikan jadi rounded-2xl --}}
            <div class="relative z-10 flex items-center gap-3 bg-white px-5 py-3 rounded-2xl shadow-lg min-w-[180px]">
                <div class="bg-blue-800 text-white p-2.5 rounded-full shadow-md">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                </div>
                
                <div>
                    <p class="text-[10px] text-gray-400 font-bold uppercase tracking-widest leading-tight">Total Properti</p>
                    <p class="text-xl font-bold text-gray-900 leading-none mt-0.5">
                        {{ $boardingHouses->count() }} 
                        <span class="text-xs font-medium text-gray-400">Unit</span>
                    </p>
                </div>
            </div>
        </div>


        {{-- ================= LISTING KOS (FIXED HEIGHT CSS) ================= --}}
        @if($boardingHouses->count() > 0)
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                @foreach($boardingHouses as $kos)
                
                {{-- CARD UTAMA --}}
                {{-- Radius diubah jadi rounded-2xl (Standar Kartu Modern) --}}
                <div class="bg-white rounded-2xl shadow-sm hover:shadow-xl transition-all duration-300 border border-gray-100 overflow-hidden group flex flex-col h-full">
                    
                    {{-- 1. PEMBUNGKUS GAMBAR (FIXED HEIGHT) --}}
                    {{-- style="height: 250px" memaksa tinggi gambar rata --}}
                    <div class="relative w-full overflow-hidden bg-gray-200" style="height: 250px !important;">
                        
                        {{-- 2. GAMBAR (Object Cover) --}}
                        <img src="{{ Storage::url($kos->thumbnail) }}" 
                             alt="{{ $kos->name }}" 
                             class="w-full h-full object-cover transition duration-700 group-hover:scale-110"
                             style="height: 100%; width: 100%; object-fit: cover;">
                        
                        {{-- Gradient Overlay --}}
                        <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-transparent to-transparent opacity-60 group-hover:opacity-80 transition duration-300"></div>
                        
                        {{-- Badge Kategori --}}
                        <span class="absolute top-4 right-4 bg-white/95 backdrop-blur text-blue-900 text-xs font-bold px-3 py-1.5 rounded-full shadow-sm border border-gray-100 z-10">
                            {{ $kos->category->name }}
                        </span>

                        {{-- Harga --}}
                        <div class="absolute bottom-4 left-4 text-white z-10">
                             <p class="text-xs font-light opacity-90 mb-1">Mulai dari</p>
                             <p class="font-bold text-xl">Rp {{ number_format($kos->rooms->min('price_per_month') ?? 0, 0, ',', '.') }}<span class="text-sm font-normal opacity-80">/bln</span></p>
                        </div>
                    </div>
                    
                    {{-- 3. KONTEN --}}
                    <div class="p-6 flex-1 flex flex-col">
                        <div class="flex items-center text-xs font-bold text-gray-400 mb-3 uppercase tracking-wide">
                            <svg class="w-4 h-4 mr-1 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                            {{ $kos->city->name }}
                        </div>
                        
                        <h3 class="text-xl font-bold text-gray-900 mb-4 leading-snug group-hover:text-blue-800 transition line-clamp-2">
                            {{ $kos->name }}
                        </h3>
                        
                        <div class="mt-auto">
                            <a href="{{ route('front.details', $kos->slug) }}" class="block w-full text-center bg-gray-50 hover:bg-blue-800 border border-gray-100 hover:border-blue-800 text-gray-700 hover:text-white py-3 rounded-xl font-bold transition duration-300">
                                Lihat Detail
                            </a>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>

        @else
            {{-- ================= EMPTY STATE ================= --}}
            <div class="flex justify-center mt-12 mb-12">
                {{-- Radius disesuaikan jadi rounded-3xl --}}
                <div class="bg-white rounded-3xl px-8 py-12 text-center border border-gray-200 shadow-sm max-w-sm w-full relative">
                    
                    <div class="bg-blue-50 w-20 h-20 rounded-full flex items-center justify-center mx-auto mb-6">
                        <svg class="w-10 h-10 text-blue-800" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>

                    <h3 class="text-xl font-bold text-gray-900 mb-2">Belum Ada Kosan</h3>
                    <p class="text-gray-500 mb-8 text-sm leading-relaxed">
                        Kategori <span class="font-bold text-gray-800">{{ $category->name }}</span> belum tersedia saat ini.
                    </p>

                    <a href="{{ route('front.index') }}" class="inline-flex items-center justify-center px-8 py-3 bg-blue-800 text-white font-bold rounded-full hover:bg-blue-900 transition-all duration-300 shadow-lg shadow-blue-800/20 text-sm">
                        Cari Kategori Lain
                    </a>
                </div>
            </div>
        @endif

    </div>
</div>

@endsection