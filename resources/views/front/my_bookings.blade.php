@extends('layouts.front')

@section('content')
<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <h1 class="text-3xl font-bold text-gray-900 mb-2">Riwayat Booking Saya</h1>
    <p class="text-gray-500 mb-8">Cek status pembayaran kos impianmu di sini.</p>

    <div class="space-y-6">
        @forelse($transactions as $trx)
        <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 flex flex-col md:flex-row gap-6 hover:shadow-md transition">
            
            {{-- FOTO KOS --}}
            <div class="w-full md:w-48 h-48 flex-shrink-0 relative">
                {{-- PERBAIKAN 1: Pakai $trx->boardingHouse --}}
                <img src="{{ Storage::url($trx->boardingHouse->thumbnail) }}" class="w-full h-full object-cover rounded-xl">
                
                {{-- Badge Tipe Kamar --}}
                <span class="absolute top-2 left-2 bg-white/90 backdrop-blur text-xs font-bold px-2 py-1 rounded text-gray-800 border shadow-sm">
                    {{-- PERBAIKAN 2: Pakai $trx->room --}}
                    {{ $trx->room->name }}
                </span>
            </div>
            
            <div class="flex-1 w-full flex flex-col justify-between">
                {{-- ATAS: Nama Kos & Status --}}
                <div class="flex flex-col sm:flex-row justify-between items-start gap-2 mb-4">
                    <div>
                        {{-- PERBAIKAN 3: Nama Kos --}}
                        <h3 class="text-xl font-bold text-gray-900 leading-tight">{{ $trx->boardingHouse->name }}</h3>
                        <p class="text-gray-500 text-sm mt-1 flex items-center gap-1">
                            {{-- PERBAIKAN 4: Kota & Tipe --}}
                            📍 {{ $trx->boardingHouse->city->name }} 
                            <span class="text-gray-300 mx-1">|</span> 
                            {{ $trx->room->room_type }}
                        </p>
                    </div>

                    {{-- LABEL STATUS --}}
                    <div>
                        @if($trx->payment_status == 'paid')
                            <span class="bg-green-100 text-green-800 text-xs font-bold px-3 py-1 rounded-full border border-green-200 flex items-center gap-1">
                                ✅ DISETUJUI / LUNAS
                            </span>
                        @elseif($trx->payment_status == 'pending')
                            <span class="bg-yellow-100 text-yellow-800 text-xs font-bold px-3 py-1 rounded-full border border-yellow-200 flex items-center gap-1">
                                ⏳ MENUNGGU KONFIRMASI
                            </span>
                        @else
                            <span class="bg-red-100 text-red-800 text-xs font-bold px-3 py-1 rounded-full border border-red-200 flex items-center gap-1">
                                🚫 DIBATALKAN
                            </span>
                        @endif
                    </div>
                </div>

                {{-- TENGAH: Info Tanggal & Harga --}}
                <div class="grid grid-cols-2 gap-4 border-t border-b border-gray-100 py-3 mb-4">
                    <div>
                        <p class="text-xs text-gray-400 uppercase tracking-wide">Tanggal Sewa</p>
                        <p class="text-sm font-semibold text-gray-800">
                            {{ \Carbon\Carbon::parse($trx->start_date)->format('d M') }} 
                            - 
                            {{ \Carbon\Carbon::parse($trx->end_date)->format('d M Y') }}
                        </p>
                        <p class="text-xs text-gray-500 mt-1">({{ $trx->duration }} Hari)</p>
                    </div>
                    <div class="text-right">
                        <p class="text-xs text-gray-400 uppercase tracking-wide">Total Tagihan</p>
                        <p class="text-lg font-bold text-blue-600">Rp {{ number_format($trx->total_amount, 0, ',', '.') }}</p>
                        
                        {{-- Info DP / Lunas --}}
                        @if($trx->payment_type == 'DP')
                             <span class="text-xs font-bold text-orange-500 bg-orange-50 px-2 py-0.5 rounded border border-orange-100">
                                 Uang Muka (DP)
                             </span>
                        @else
                             <span class="text-xs font-bold text-green-600 bg-green-50 px-2 py-0.5 rounded border border-green-100">
                                 Bayar Penuh
                             </span>
                        @endif
                    </div>
                </div>

                {{-- BAWAH: ACTION BUTTONS --}}
                <div class="flex flex-col sm:flex-row justify-between items-center gap-4">
                    
                    {{-- KIRI: Kode Booking --}}
                    <div class="w-full sm:w-auto">
                        <p class="text-xs text-gray-400 mb-1">Kode Booking</p>
                        <p class="font-mono font-bold text-gray-700 bg-gray-100 px-2 py-1 rounded inline-block">
                            {{ $trx->code }}
                        </p>
                    </div>

                    {{-- KANAN: Tombol Aksi --}}
                    <div class="w-full sm:w-auto flex flex-col sm:flex-row gap-3">

                        {{-- TOMBOL WA PEMILIK --}}
                        @php
                            // PERBAIKAN 5: Ambil user dari boardingHouse lewat $trx
                            $ownerPhone = $trx->boardingHouse->user->phone_number ?? '628123456789';
                            $ownerPhone = preg_replace('/[^0-9]/', '', $ownerPhone);
                            if(substr($ownerPhone, 0, 1) == '0') { $ownerPhone = '62' . substr($ownerPhone, 1); }
                        @endphp
                        <a href="https://wa.me/{{ $ownerPhone }}?text=Halo%20Pemilik%20{{ urlencode($trx->boardingHouse->name) }},%20saya%20mau%20tanya%20soal%20booking:%20{{ $trx->code }}" 
                           target="_blank"
                           class="border border-green-500 text-green-600 hover:bg-green-50 font-bold py-2 px-4 rounded-lg text-sm transition flex items-center justify-center gap-2">
                            Hubungi
                        </a>

                        @if($trx->payment_status == 'paid')
                            {{-- TOMBOL ULASAN --}}
                            <a href="{{ route('front.review', $trx->id) }}" class="bg-yellow-400 hover:bg-yellow-500 text-yellow-900 font-bold py-2 px-4 rounded-lg shadow-sm transition flex items-center justify-center gap-2 text-sm">
                                ⭐ Beri Ulasan
                            </a>

                            {{-- TOMBOL PERPANJANG --}}
                            <a href="{{ route('front.booking', [$trx->boardingHouse->slug, $trx->room->id]) }}?start_date={{ \Carbon\Carbon::parse($trx->end_date)->addDay()->format('Y-m-d') }}" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded-lg shadow-sm transition flex items-center justify-center gap-2 text-sm">
                                🔄 Perpanjang
                            </a>
                        @endif

                    </div>
                </div>

            </div>
        </div>
        @empty
        <div class="text-center py-16 bg-gray-50 rounded-xl border-2 border-dashed border-gray-200">
            <p class="text-gray-500 mb-4 text-lg">Kamu belum pernah booking kos.</p>
            <a href="{{ route('front.index') }}" class="inline-block bg-blue-600 text-white font-bold px-8 py-3 rounded-lg hover:bg-blue-700 transition">
                Cari Kos Sekarang
            </a>
        </div>
        @endforelse
    </div>
</div>
@endsection