@extends('layouts.front')

@section('content')
<div class="max-w-xl mx-auto px-4 py-12">
    
    {{-- ALERT ERROR --}}
    @if($errors->any())
        <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-6 rounded shadow-sm">
            <strong class="font-bold">Whoops!</strong>
            <span class="block sm:inline">Ada yang kurang nih.</span>
            <ul class="list-disc list-inside text-sm mt-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="bg-white rounded-2xl shadow-lg border border-gray-100 overflow-hidden">
        
        {{-- HEADER: INFO KOS YANG DIREVIEW --}}
        <div class="bg-blue-600 p-6 text-center">
            {{-- LOGIKA JUDUL: Cek apakah ini Edit atau Baru --}}
            <h1 class="text-2xl font-bold text-white mb-2">
                {{ isset($existingTestimonial) ? 'Edit Ulasan' : 'Beri Ulasan' }}
            </h1>
            <p class="text-blue-100 text-sm">
                {{ isset($existingTestimonial) ? 'Perbarui pengalamanmu ngekos di sini.' : 'Bagikan pengalamanmu ngekos di sini.' }}
            </p>
        </div>

        <div class="p-8">
            {{-- INFO PRODUK SINGKAT --}}
            <div class="flex items-center gap-4 mb-8 bg-gray-50 p-4 rounded-xl border border-gray-100">
                <img src="{{ Storage::url($transaction->boardingHouse->thumbnail) }}" class="w-16 h-16 rounded-lg object-cover">
                <div>
                    <h3 class="font-bold text-gray-900">{{ $transaction->boardingHouse->name }}</h3>
                    <p class="text-xs text-gray-500">{{ $transaction->room->name }}</p>
                </div>
            </div>

            {{-- FORM REVIEW --}}
            {{-- Pastikan route ini sesuai dengan web.php (front.booking.save_review) --}}
            <form action="{{ route('front.booking.save_review', $transaction->id) }}" method="POST">
                @csrf

                {{-- INPUT RATING (BINTANG) --}}
                <div class="mb-6">
                    <label class="block text-sm font-bold text-gray-700 mb-3">Rating Kepuasan (1-5)</label>
                    <div class="flex gap-4 justify-center bg-gray-50 p-4 rounded-xl border border-dashed border-gray-300">
                        
                        {{-- LOGIKA RATING: 
                             Kita cek apakah ada data lama ($existingTestimonial->rating).
                             Jika ada, tambahkan attribute 'checked' ke input yang sesuai.
                        --}}
                        @for($i = 1; $i <= 5; $i++)
                            <label class="cursor-pointer flex flex-col items-center gap-1 hover:scale-110 transition group">
                                <input type="radio" name="rating" value="{{ $i }}" class="w-5 h-5 text-blue-600 focus:ring-blue-500 cursor-pointer" 
                                    {{ (old('rating') ?? ($existingTestimonial->rating ?? 0)) == $i ? 'checked' : '' }} required>
                                <span class="text-xs {{ $i == 5 ? 'font-bold text-blue-600' : 'text-gray-500' }} group-hover:text-blue-600 transition">
                                    {{ $i }} ⭐
                                </span>
                            </label>
                        @endfor

                    </div>
                </div>

                {{-- INPUT KOMENTAR --}}
                <div class="mb-6">
                    <label class="block text-sm font-bold text-gray-700 mb-2">Ceritakan Pengalamanmu</label>
                    {{-- LOGIKA CONTENT: Isi textarea dengan data lama jika ada --}}
                    <textarea name="content" rows="4" 
                              class="w-full rounded-xl border-gray-300 focus:border-blue-500 focus:ring-blue-500 shadow-sm"
                              placeholder="Fasilitasnya lengkap, ibu kosnya ramah, bersih banget..." required>{{ old('content') ?? ($existingTestimonial->content ?? '') }}</textarea>
                </div>

                {{-- TOMBOL SUBMIT --}}
                <div class="flex flex-col gap-4 mt-8">
                    <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-4 rounded-xl shadow-lg shadow-blue-600/30 transition transform hover:-translate-y-1 text-lg">
                        {{ isset($existingTestimonial) ? 'Update Ulasan 🔄' : 'Kirim Ulasan Sekarang 🚀' }}
                    </button>
                    
                    <a href="{{ route('front.my_bookings') }}" class="w-full text-center text-gray-500 font-bold py-3 hover:text-gray-700 hover:bg-gray-50 rounded-xl transition">
                        Batal, kembali ke Riwayat
                    </a>
                </div>

            </form>
        </div>
    </div>
</div>
@endsection