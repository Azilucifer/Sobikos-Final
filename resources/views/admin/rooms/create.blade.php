@extends('layouts.admin')

@section('header')
    Tambah Kamar Baru
@endsection

@section('content')
<div class="py-12">
    <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
        
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-2xl border border-gray-100">
            <div class="p-8 text-gray-900">

                <div class="flex justify-between items-center mb-8">
                    <div>
                        <h2 class="font-bold text-2xl text-gray-900">Buat Kamar Baru</h2>
                        <p class="text-sm text-gray-500 mt-1">Isi detail kamar untuk mulai menyewakan.</p>
                    </div>
                    <a href="{{ route('rooms.index') }}" class="inline-flex items-center px-4 py-2 bg-gray-100 text-gray-700 font-bold rounded-xl hover:bg-gray-200 transition">
                        &larr; Kembali
                    </a>
                </div>

                <hr class="mb-8 border-gray-100">

                @if($errors->any())
                    <div class="bg-red-50 text-red-600 p-4 rounded-xl mb-6 border border-red-100">
                        <ul class="list-disc list-inside">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('rooms.store') }}" enctype="multipart/form-data">
                    @csrf

                    {{-- 1. Info Dasar --}}
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
                        
                        <div class="col-span-2">
                            <label class="block text-sm font-bold text-gray-700 mb-2">Pilih Kos</label>
                            <select name="boarding_house_id" class="w-full rounded-xl border-gray-300 focus:border-blue-500 focus:ring-blue-500 shadow-sm transition" required>
                                <option value="">-- Pilih Kos --</option>
                                @foreach($boardingHouses as $kos)
                                    <option value="{{ $kos->id }}">{{ $kos->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-span-2">
                            <label class="block text-sm font-bold text-gray-700 mb-2">Nama Kamar</label>
                            <input type="text" name="name" value="{{ old('name') }}" class="w-full rounded-xl border-gray-300 focus:border-blue-500 focus:ring-blue-500 shadow-sm transition" placeholder="Contoh: Kamar Mawar 01" required>
                        </div>

                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-2">Tipe Kamar</label>
                            <input type="text" name="room_type" value="{{ old('room_type') }}" class="w-full rounded-xl border-gray-300 focus:border-blue-500 focus:ring-blue-500 shadow-sm transition" placeholder="Deluxe / Standard" required>
                        </div>

                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-2">Ukuran (m²)</label>
                            <input type="number" name="square_feet" value="{{ old('square_feet') }}" class="w-full rounded-xl border-gray-300 focus:border-blue-500 focus:ring-blue-500 shadow-sm transition" required>
                        </div>

                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-2">Kapasitas (Orang)</label>
                            <input type="number" name="capacity" value="{{ old('capacity') }}" class="w-full rounded-xl border-gray-300 focus:border-blue-500 focus:ring-blue-500 shadow-sm transition" required>
                        </div>

                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-2">Harga per Bulan (Rp)</label>
                            <div class="relative">
                                <span class="absolute left-3 top-3 text-gray-500 font-bold">Rp</span>
                                <input type="number" name="price_per_month" value="{{ old('price_per_month') }}" class="w-full pl-10 rounded-xl border-gray-300 focus:border-blue-500 focus:ring-blue-500 shadow-sm transition" required>
                            </div>
                        </div>
                    </div>

                    {{-- 2. Status (FOTO DIHAPUS) --}}
                    <div class="bg-gray-50 p-6 rounded-xl border border-gray-200 mb-8">
                        <h3 class="font-bold text-gray-900 mb-4">Status Ketersediaan</h3>
                        
                        <div class="w-full">
                            <label class="block text-sm font-bold text-gray-700 mb-2">Status Awal</label>
                            <select name="is_available" class="w-full rounded-xl border-gray-300 focus:border-blue-500 focus:ring-blue-500 shadow-sm">
                                <option value="1">✅ Tersedia (Available)</option>
                                <option value="0">⛔ Penuh (Occupied)</option>
                            </select>
                            <p class="text-xs text-gray-500 mt-2">*Kamar penuh tidak akan muncul di hasil pencarian.</p>
                        </div>
                    </div>

                    {{-- 3. Fasilitas --}}
                    <div class="mb-8">
                        <label class="block text-sm font-bold text-gray-700 mb-3">Fasilitas Kamar</label>
                        <div class="grid grid-cols-2 md:grid-cols-3 gap-4">
                            @foreach($bonuses as $bonus)
                                <label class="relative flex items-center p-4 border rounded-xl hover:bg-blue-50 hover:border-blue-300 cursor-pointer transition bg-white border-gray-200">
                                    <input type="checkbox" name="bonus_ids[]" value="{{ $bonus->id }}" class="h-5 w-5 rounded text-blue-600 focus:ring-blue-500 border-gray-300">
                                    <span class="ml-3 text-sm font-bold text-gray-700">{{ $bonus->name }}</span>
                                </label>
                            @endforeach
                        </div>
                    </div>

                    <div class="flex gap-4">
                        <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-4 rounded-xl shadow-lg transition transform hover:-translate-y-1 text-lg">
                            SIMPAN KAMAR BARU 💾
                        </button>
                    </div>

                </form>

            </div>
        </div>
    </div>
</div>
@endsection