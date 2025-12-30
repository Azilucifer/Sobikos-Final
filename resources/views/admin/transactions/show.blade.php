@extends('layouts.admin')

@section('header')
    Detail Transaksi #{{ $transaction->code }}
@endsection

@section('content')
    <div class="py-12">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">
            
            @if(session('success'))
                <div class="mb-6 bg-green-100 border-l-4 border-green-500 text-green-700 p-4 rounded shadow-sm">
                    <p class="font-bold">Berhasil!</p>
                    <p>{{ session('success') }}</p>
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-8 text-gray-900">
                    
                    {{-- HEADER & STATUS --}}
                    <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-8 pb-6 border-b gap-4">
                        <div>
                            <h2 class="text-2xl font-bold text-gray-800">Detail Pesanan</h2>
                            <p class="text-gray-500 text-sm">Kode: <span class="font-mono font-bold">{{ $transaction->code }}</span></p>
                            <p class="text-gray-500 text-sm">Dibuat pada: {{ \Carbon\Carbon::parse($transaction->created_at)->format('d M Y, H:i') }}</p>
                        </div>
                        <div>
                            @if($transaction->payment_status == 'paid')
                                @if($transaction->payment_type == 'DP')
                                    <span class="bg-blue-100 text-blue-800 text-lg font-bold px-5 py-2 rounded-full border border-blue-200 shadow-sm flex items-center gap-2">
                                        🔹 DP DITERIMA (BELUM LUNAS)
                                    </span>
                                @else
                                    <span class="bg-green-100 text-green-800 text-lg font-bold px-5 py-2 rounded-full border border-green-200 shadow-sm flex items-center gap-2">
                                        ✅ SUDAH LUNAS / DISETUJUI
                                    </span>
                                @endif
                            @elseif($transaction->payment_status == 'pending')
                                <span class="bg-yellow-100 text-yellow-800 text-lg font-bold px-5 py-2 rounded-full border border-yellow-200 shadow-sm flex items-center gap-2">
                                    ⏳ MENUNGGU KONFIRMASI
                                </span>
                            @elseif($transaction->payment_status == 'failed')
                                <span class="bg-red-100 text-red-800 text-lg font-bold px-5 py-2 rounded-full border border-red-200 shadow-sm flex items-center gap-2">
                                    🚫 DIBATALKAN / GAGAL
                                </span>
                            @endif
                        </div>
                    </div>

                    {{-- GRID INFORMASI UTAMA --}}
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-8">
                        
                        {{-- 1. DATA PENYEWA --}}
                        <div class="bg-gray-50 p-6 rounded-xl border relative">
                            <h3 class="font-bold text-lg mb-4 text-gray-800 border-b pb-2 flex items-center gap-2">
                                👤 Data Penyewa
                            </h3>
                            <div class="space-y-3">
                                <div>
                                    <p class="text-xs text-gray-500 uppercase tracking-wide">Nama Lengkap</p>
                                    <p class="font-bold text-gray-900 text-lg">{{ $transaction->name }}</p>
                                </div>
                                <div>
                                    <p class="text-xs text-gray-500 uppercase tracking-wide">Email</p>
                                    <p class="font-semibold text-gray-700">{{ $transaction->email }}</p>
                                </div>
                                <div>
                                    <p class="text-xs text-gray-500 uppercase tracking-wide">Nomor WhatsApp</p>
                                    <div class="flex items-center gap-3 mt-1">
                                        <p class="font-mono font-bold text-gray-800 text-lg">{{ $transaction->phone_number }}</p>
                                        
                                        @php
                                            $waNumber = preg_replace('/[^0-9]/', '', $transaction->phone_number);
                                            if(substr($waNumber, 0, 1) == '0'){ $waNumber = '62' . substr($waNumber, 1); }
                                        @endphp

                                        <a href="https://wa.me/{{ $waNumber }}?text=Halo%20kak%20{{ $transaction->name }},%20admin%20Sobikos%20disini..." 
                                           target="_blank" 
                                           class="bg-green-100 text-green-700 px-3 py-1 rounded-md text-xs font-bold hover:bg-green-200 transition flex items-center gap-1">
                                            Chat WA 📞
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- 2. INFO KAMAR --}}
                        <div class="bg-gray-50 p-6 rounded-xl border">
                            <h3 class="font-bold text-lg mb-4 text-gray-800 border-b pb-2 flex items-center gap-2">
                                🏠 Info Kamar
                            </h3>
                            <div class="flex gap-4 mb-4">
                                <img src="{{ Storage::url($transaction->boardingHouse->thumbnail) }}" class="w-24 h-24 object-cover rounded-lg border shadow-sm">
                                <div>
                                    <p class="font-bold text-gray-900 text-lg leading-tight">{{ $transaction->boardingHouse->name }}</p>
                                    <p class="text-sm text-gray-500 mt-1">{{ $transaction->room->name }} ({{ $transaction->room->room_type }})</p>
                                    <p class="text-xs text-gray-400 mt-1">📍 {{ $transaction->boardingHouse->city->name }}</p>
                                </div>
                            </div>
                            <div class="space-y-2 text-sm bg-white p-3 rounded border">
                                <div class="flex justify-between">
                                    <span class="text-gray-500">Check-in</span>
                                    <span class="font-semibold">{{ \Carbon\Carbon::parse($transaction->start_date)->format('d M Y') }}</span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-gray-500">Check-out</span>
                                    <span class="font-semibold">
                                        {{ $transaction->end_date ? \Carbon\Carbon::parse($transaction->end_date)->format('d M Y') : '-' }}
                                    </span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-gray-500">Total Durasi</span>
                                    <span class="font-semibold">{{ $transaction->duration }} Hari</span>
                                </div>
                            </div>
                        </div>

                    </div>

                    {{-- GRID PEMBAYARAN & BUKTI BAYAR --}}
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-8">
                        
                        {{-- 3. RINCIAN TAGIHAN --}}
                        <div class="bg-blue-50 p-8 rounded-xl border border-blue-100">
                            <h3 class="font-bold text-lg mb-4 text-blue-900 border-b border-blue-200 pb-2">💰 Rincian Pembayaran</h3>
                            
                            <div class="flex justify-between items-center mb-2">
                                <span class="text-gray-600">Total Tagihan Sewa</span>
                                <span class="font-bold text-gray-800">Rp {{ number_format($transaction->total_amount, 0, ',', '.') }}</span>
                            </div>

                            <div class="flex justify-between items-center mb-2">
                                <span class="text-gray-600">Metode Pembayaran</span>
                                <span class="font-bold bg-white px-2 py-1 rounded border text-sm">
                                    {{ $transaction->payment_method }}
                                </span>
                            </div>

                            <div class="flex justify-between items-center mb-2">
                                <span class="text-gray-600">Tipe Pembayaran</span>
                                <span class="font-bold {{ $transaction->payment_type == 'DP' ? 'text-orange-600' : 'text-green-600' }}">
                                    {{ $transaction->payment_type == 'DP' ? 'UANG MUKA (DP)' : 'LUNAS (FULL)' }}
                                </span>
                            </div>

                            <div class="border-t border-blue-200 my-4 border-dashed"></div>

                            {{-- LOGIKA TAMPILAN DP --}}
                            @if($transaction->payment_type == 'DP')
                                <div class="flex justify-between items-center mb-1">
                                    <span class="text-gray-600">Yang Sudah Dibayar (DP)</span>
                                    <span class="font-bold text-green-600">Rp {{ number_format($transaction->total_amount - $transaction->remaining_amount, 0, ',', '.') }}</span>
                                </div>
                                <div class="flex justify-between items-center bg-red-100 p-3 rounded-lg border border-red-200">
                                    <span class="font-bold text-red-800">SISA KEKURANGAN</span>
                                    <span class="text-xl font-extrabold text-red-800">Rp {{ number_format($transaction->remaining_amount, 0, ',', '.') }}</span>
                                </div>
                                <p class="text-xs text-red-500 mt-2">*Admin wajib menagih sisa kekurangan saat penyewa datang.</p>
                            @else
                                <div class="flex justify-between items-center">
                                    <span class="text-xl font-bold text-blue-800">Total Dibayar</span>
                                    <span class="text-2xl font-extrabold text-blue-800">Rp {{ number_format($transaction->total_amount, 0, ',', '.') }}</span>
                                </div>
                            @endif
                        </div>

                        {{-- 4. BUKTI PEMBAYARAN --}}
                        <div class="bg-gray-50 p-6 rounded-xl border flex flex-col justify-center items-center text-center">
                            <h3 class="font-bold text-lg mb-4 text-gray-800 w-full border-b pb-2 text-left">📸 Bukti Transfer</h3>
                            
                            @if($transaction->payment_proof)
                                <div class="group relative">
                                    <img src="{{ Storage::url($transaction->payment_proof) }}" class="max-h-64 rounded-lg shadow-md border hover:opacity-90 transition">
                                    <a href="{{ Storage::url($transaction->payment_proof) }}" target="_blank" class="absolute inset-0 flex items-center justify-center bg-black bg-opacity-50 opacity-0 group-hover:opacity-100 transition rounded-lg text-white font-bold">
                                        🔍 Lihat Full Size
                                    </a>
                                </div>
                                <p class="text-xs text-gray-500 mt-2">Klik gambar untuk memperbesar</p>
                            @elseif($transaction->payment_method == 'CASH')
                                <div class="p-6 bg-yellow-50 border border-yellow-200 rounded-lg text-yellow-800">
                                    <svg class="w-12 h-12 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                                    <p class="font-bold">Pembayaran Tunai (CASH)</p>
                                    <p class="text-sm">Tidak ada bukti upload. Pastikan uang diterima saat ketemu.</p>
                                </div>
                            @else
                                <div class="p-6 bg-gray-200 rounded-lg text-gray-500">
                                    <p>Belum ada bukti pembayaran yang diupload.</p>
                                </div>
                            @endif
                        </div>

                    </div>

                    {{-- TOMBOL AKSI (UPDATE STATUS: FINAL FIX) --}}
                    <div class="bg-gray-50 p-6 rounded-xl border border-gray-200 shadow-inner mt-8">
                        <h4 class="font-bold text-gray-800 mb-4 text-lg border-b pb-2">⚙️ Aksi Admin (Update Status)</h4>
                        <div class="flex flex-col md:flex-row gap-4">
                            
                            {{-- 1. TOMBOL TERIMA / PELUNASAN --}}
                            {{-- Logic: Muncul jika status bukan 'paid' ATAU (status 'paid' TAPI tipe masih 'DP') --}}
                            @if($transaction->payment_status != 'paid' || ($transaction->payment_status == 'paid' && $transaction->payment_type == 'DP'))
                                <form action="{{ route('transactions.update', $transaction) }}" method="POST" class="flex-1">
                                    @csrf
                                    @method('PUT')
                                    <input type="hidden" name="payment_status" value="paid">
                                    
                                    <button type="submit" class="w-full bg-green-600 hover:bg-green-700 text-white font-bold py-4 rounded-xl shadow-lg transition flex justify-center items-center gap-2 transform hover:-translate-y-1" onclick="return confirm('Yakin update status pembayaran?')">
                                        @if($transaction->payment_type == 'DP' && $transaction->payment_status == 'paid')
                                            💰 KONFIRMASI PELUNASAN (UBAH JADI FULL)
                                        @else
                                            ✅ TERIMA PEMBAYARAN
                                        @endif
                                    </button>
                                </form>
                            @endif

                            {{-- 2. TOMBOL BATALKAN (Muncul selama status bukan 'failed') --}}
                            @if($transaction->payment_status != 'failed')
                                <form action="{{ route('transactions.update', $transaction) }}" method="POST" class="flex-1">
                                    @csrf
                                    @method('PUT')
                                    <input type="hidden" name="payment_status" value="failed">
                                    <button type="submit" class="w-full bg-white border-2 border-red-500 text-red-600 hover:bg-red-50 font-bold py-4 rounded-xl shadow-sm transition flex justify-center items-center gap-2" onclick="return confirm('Yakin ingin menolak/membatalkan? Stok kamar akan dibuka kembali.')">
                                        🚫 BATALKAN TRANSAKSI
                                    </button>
                                </form>
                            @endif

                        </div>
                    </div>
                    
                    <div class="mt-8 text-center pt-6">
                        <a href="{{ route('transactions.index') }}" class="text-gray-500 font-bold hover:text-blue-600 hover:underline transition">
                            &larr; Kembali ke Daftar Transaksi
                        </a>
                    </div>

                </div>
            </div>
        </div>
    </div>
@endsection