@extends('layouts.admin')

@section('header')
    Edit Kamar
@endsection

@section('content')
<div class="py-12">
    <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
        
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-2xl border border-gray-100">
            <div class="p-8 text-gray-900">

                <div class="flex justify-between items-center mb-8">
                    <div>
                        <h2 class="font-bold text-2xl text-gray-900">Edit Data Kamar</h2>
                        <p class="text-sm text-gray-500 mt-1">Perbarui informasi, harga, dan ketersediaan kamar.</p>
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

                <form method="POST" action="{{ route('rooms.update', $room) }}" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    {{-- Bagian 1: Informasi Dasar --}}
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
                        <div class="col-span-2">
                            <label class="block text-sm font-bold text-gray-700 mb-2">Pilih Kos</label>
                            <select name="boarding_house_id" class="w-full rounded-xl border-gray-300 focus:border-blue-500 focus:ring-blue-500 shadow-sm transition" required>
                                @foreach($boardingHouses as $kos)
                                    <option value="{{ $kos->id }}" {{ $kos->id == $room->boarding_house_id ? 'selected' : '' }}>
                                        {{ $kos->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-span-2">
                            <label class="block text-sm font-bold text-gray-700 mb-2">Nama Kamar</label>
                            <input type="text" name="name" value="{{ old('name', $room->name) }}" class="w-full rounded-xl border-gray-300 focus:border-blue-500 focus:ring-blue-500 shadow-sm transition" required>
                        </div>

                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-2">Tipe Kamar</label>
                            <input type="text" name="room_type" value="{{ old('room_type', $room->room_type) }}" class="w-full rounded-xl border-gray-300 focus:border-blue-500 focus:ring-blue-500 shadow-sm transition" required>
                        </div>

                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-2">Ukuran (m²)</label>
                            <input type="number" name="square_feet" value="{{ old('square_feet', $room->square_feet) }}" class="w-full rounded-xl border-gray-300 focus:border-blue-500 focus:ring-blue-500 shadow-sm transition" required>
                        </div>

                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-2">Kapasitas (Orang)</label>
                            <input type="number" name="capacity" value="{{ old('capacity', $room->capacity) }}" class="w-full rounded-xl border-gray-300 focus:border-blue-500 focus:ring-blue-500 shadow-sm transition" required>
                        </div>

                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-2">Harga per Bulan (Rp)</label>
                            <div class="relative">
                                <span class="absolute left-3 top-3 text-gray-500 font-bold">Rp</span>
                                <input type="number" name="price_per_month" value="{{ old('price_per_month', $room->price_per_month) }}" class="w-full pl-10 rounded-xl border-gray-300 focus:border-blue-500 focus:ring-blue-500 shadow-sm transition" required>
                            </div>
                        </div>
                    </div>

                    {{-- Bagian 2: Status (FOTO DIHAPUS) --}}
                    <div class="bg-gray-50 p-6 rounded-xl border border-gray-200 mb-8">
                        <h3 class="font-bold text-gray-900 mb-4">Pengaturan Status</h3>
                        
                        <div class="w-full">
                            <label class="block text-sm font-bold text-gray-700 mb-2">Status Ketersediaan</label>
                            <select name="is_available" class="w-full rounded-xl border-gray-300 focus:border-blue-500 focus:ring-blue-500 shadow-sm">
                                <option value="1" {{ $room->is_available ? 'selected' : '' }}>✅ Tersedia (Available)</option>
                                <option value="0" {{ !$room->is_available ? 'selected' : '' }}>⛔ Penuh (Occupied)</option>
                            </select>
                            <p class="text-xs text-gray-500 mt-2">*Jika "Penuh", kamar tidak akan muncul di pencarian user.</p>
                        </div>
                    </div>

                    {{-- Bagian 3: Fasilitas --}}
                    <div class="mb-8">
                        <label class="block text-sm font-bold text-gray-700 mb-3">Fasilitas Kamar</label>
                        <div class="grid grid-cols-2 md:grid-cols-3 gap-4">
                            @foreach($bonuses as $bonus)
                                <label class="relative flex items-center p-4 border rounded-xl hover:bg-blue-50 hover:border-blue-300 cursor-pointer transition {{ in_array($bonus->id, $selectedBonuses) ? 'bg-blue-50 border-blue-300 ring-1 ring-blue-300' : 'bg-white border-gray-200' }}">
                                    <input type="checkbox" name="bonus_ids[]" value="{{ $bonus->id }}" class="h-5 w-5 rounded text-blue-600 focus:ring-blue-500 border-gray-300" {{ in_array($bonus->id, $selectedBonuses) ? 'checked' : '' }}>
                                    <span class="ml-3 text-sm font-bold text-gray-700">{{ $bonus->name }}</span>
                                </label>
                            @endforeach
                        </div>
                    </div>

                    <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-4 rounded-xl shadow-lg transition transform hover:-translate-y-1 text-lg">
                        UPDATE DATA KAMAR 💾
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection