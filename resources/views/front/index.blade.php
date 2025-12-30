@extends('layouts.front')

@section('content')

{{-- SECTION 1: HERO / BANNER --}}
<section class="bg-blue-800 py-20 text-center relative overflow-hidden">
    <div class="absolute inset-0 opacity-10 bg-pattern"></div> 
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <h1 class="text-4xl md:text-6xl font-extrabold text-white mb-4 tracking-tight">
            Cari Kos Nyaman <br> <span class="text-yellow-400">Tanpa Ribet</span>
        </h1>
        <p class="text-blue-100 text-lg md:text-xl mb-8 max-w-2xl mx-auto">
            Temukan tempat tinggal impianmu dengan fasilitas lengkap, harga transparan, dan proses booking yang mudah.
        </p>
    </div>
</section>

{{-- SECTION 2: KATEGORI --}}
<section class="py-12 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h2 class="text-2xl font-bold text-gray-900 mb-6">Jelajahi Kategori</h2>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
            @foreach($categories as $category)
            
            {{-- PERBAIKAN DI SINI: GANTI LINK HREF --}}
            <a href="{{ route('category.show', $category->slug) }}" class="group block overflow-hidden rounded-xl relative shadow-lg hover:shadow-xl transition transform hover:-translate-y-1">
                
                <div class="absolute inset-0 bg-black bg-opacity-40 group-hover:bg-opacity-30 transition z-10"></div>
                <img src="{{ Storage::url($category->image) }}" alt="{{ $category->name }}" class="w-full h-32 object-cover transition duration-300 group-hover:scale-110">
                <div class="absolute inset-0 flex items-center justify-center z-20">
                    <h3 class="text-white font-bold text-lg tracking-wide">{{ $category->name }}</h3>
                </div>
            </a>
            @endforeach
        </div>
    </div>
</section>

{{-- SECTION 3: REKOMENDASI KOS --}}
<section class="py-12 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center mb-6">
            <h2 class="text-2xl font-bold text-gray-900">Kos Rekomendasi</h2>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            @foreach($boardingHouses as $kos)
            <div class="bg-white rounded-xl shadow-sm hover:shadow-md transition overflow-hidden border border-gray-100">
                <div class="relative h-48">
                    <img src="{{ Storage::url($kos->thumbnail) }}" alt="{{ $kos->name }}" class="w-full h-full object-cover">
                    <span class="absolute top-3 right-3 bg-white text-gray-800 text-xs font-bold px-2 py-1 rounded shadow">
                        {{ $kos->category->name }}
                    </span>
                </div>
                
                <div class="p-5">
                    <div class="flex items-center text-xs text-gray-500 mb-2">
                        <svg class="w-4 h-4 mr-1 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                        {{ $kos->city->name }}
                    </div>
                    
                    <h3 class="text-lg font-bold text-gray-900 mb-1 truncate">{{ $kos->name }}</h3>
                    
                    <p class="text-blue-600 font-bold mb-4">
                        Rp {{ number_format($kos->rooms->min('price_per_month') ?? 0, 0, ',', '.') }} 
                        <span class="text-gray-400 text-sm font-normal">/ bulan</span>
                    </p>

                    <a href="{{ route('front.details', $kos->slug) }}" class="block w-full text-center bg-blue-50 text-blue-700 font-bold py-2 rounded-lg hover:bg-blue-100 transition">
                        View Details
                    </a>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

{{-- SECTION 4: TESTIMONI --}}
<section class="py-12 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h2 class="text-2xl font-bold text-gray-900 mb-8 text-center">Kata Mereka</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            @foreach($testimonials as $testi)
            <div class="bg-gray-50 p-6 rounded-2xl border border-gray-100 flex items-start space-x-4">
                
                <div class="flex-shrink-0">
                    @if($testi->user && $testi->user->avatar)
                        <img class="w-12 h-12 rounded-full object-cover border-2 border-white shadow-sm" 
                             src="{{ Storage::url($testi->user->avatar) }}" 
                             alt="{{ $testi->user->name }}">
                    @else
                        <div class="w-12 h-12 rounded-full bg-gray-200 flex items-center justify-center text-gray-500 font-bold border-2 border-white shadow-sm">
                            {{ substr($testi->user->name ?? 'U', 0, 1) }}
                        </div>
                    @endif
                </div>

                <div>
                    <h4 class="font-bold text-gray-900">{{ $testi->user->name ?? 'Pengguna' }}</h4>
                    <div class="flex text-yellow-400 text-sm mb-2">
                        @for($i = 0; $i < $testi->rating; $i++)
                            ★
                        @endfor
                    </div>
                    <p class="text-gray-600 text-sm italic">"{{ $testi->content }}"</p>
                    <p class="text-xs text-blue-500 mt-2 font-semibold">Ngekos di {{ $testi->boardingHouse->name }}</p>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

@endsection