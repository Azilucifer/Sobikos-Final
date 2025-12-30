@extends('layouts.admin')

@section('header')
    Edit Boarding House
@endsection

@section('content')
<div class="py-12">
    <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
        
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-2xl border border-gray-100">
            <div class="p-8 text-gray-900">

                <div class="flex justify-between items-center mb-8">
                    <div>
                        <h2 class="font-bold text-2xl text-gray-900">Edit Informasi Kos</h2>
                        <p class="text-sm text-gray-500 mt-1">Ubah data umum kos kamu di sini.</p>
                    </div>
                    <a href="{{ route('boarding-houses.index') }}" class="inline-flex items-center px-4 py-2 bg-gray-100 text-gray-700 font-bold rounded-xl hover:bg-gray-200 transition">
                        &larr; Kembali
                    </a>
                </div>

                <hr class="mb-8 border-gray-100">

                {{-- Alert Error --}}
                @if($errors->any())
                    <div class="bg-red-50 text-red-600 p-4 rounded-xl mb-6 border border-red-100">
                        <ul class="list-disc list-inside">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('boarding-houses.update', $boardingHouse) }}" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    {{-- Main Thumbnail --}}
                    <div class="mb-6">
                        <label class="block text-sm font-bold text-gray-700 mb-2">Main Thumbnail</label>
                        
                        {{-- Tampilkan gambar lama jika ada --}}
                        @if($boardingHouse->thumbnail)
                            <div class="mb-3">
                                <img src="{{ Storage::url($boardingHouse->thumbnail) }}" class="h-40 w-auto rounded-lg shadow-sm border border-gray-200 object-cover">
                            </div>
                        @endif

                        <input type="file" name="thumbnail" class="block w-full text-sm text-gray-500
                                  file:mr-4 file:py-2.5 file:px-4
                                  file:rounded-xl file:border-0
                                  file:text-sm file:font-bold
                                  file:bg-blue-50 file:text-blue-700
                                  hover:file:bg-blue-100 transition" />
                        <p class="text-xs text-gray-500 mt-2">Biarkan kosong jika tidak ingin mengubah gambar.</p>
                    </div>

                    {{-- Name --}}
                    <div class="mb-6">
                        <label class="block text-sm font-bold text-gray-700 mb-2">Nama Kos</label>
                        <input type="text" name="name" value="{{ old('name', $boardingHouse->name) }}" class="w-full rounded-xl border-gray-300 focus:border-blue-500 focus:ring-blue-500 shadow-sm transition" placeholder="Contoh: Kos Putra Sejahtera" required>
                    </div>

                    {{-- City & Category --}}
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-2">Kota</label>
                            <select name="city_id" class="w-full rounded-xl border-gray-300 focus:border-blue-500 focus:ring-blue-500 shadow-sm transition" required>
                                <option value="">Pilih Kota</option>
                                @foreach($cities as $city)
                                    <option value="{{ $city->id }}" {{ $city->id == $boardingHouse->city_id ? 'selected' : '' }}>
                                        {{ $city->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-2">Kategori</label>
                            <select name="category_id" class="w-full rounded-xl border-gray-300 focus:border-blue-500 focus:ring-blue-500 shadow-sm transition" required>
                                <option value="">Pilih Kategori</option>
                                @foreach($categories as $category)
                                    <option value="{{ $category->id }}" {{ $category->id == $boardingHouse->category_id ? 'selected' : '' }}>
                                        {{ $category->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    {{-- NOTE: KOLOM PRICE SUDAH SAYA HAPUS DI SINI --}}

                    {{-- Description --}}
                    <div class="mb-6">
                        <label class="block text-sm font-bold text-gray-700 mb-2">Deskripsi</label>
                        <textarea name="description" rows="4" class="w-full rounded-xl border-gray-300 focus:border-blue-500 focus:ring-blue-500 shadow-sm transition" placeholder="Ceritakan kelebihan kos ini..." required>{{ old('description', $boardingHouse->description) }}</textarea>
                    </div>

                    {{-- Address --}}
                    <div class="mb-8">
                        <label class="block text-sm font-bold text-gray-700 mb-2">Alamat Lengkap</label>
                        <textarea name="address" rows="3" class="w-full rounded-xl border-gray-300 focus:border-blue-500 focus:ring-blue-500 shadow-sm transition" placeholder="Jalan, RT/RW, Patokan..." required>{{ old('address', $boardingHouse->address) }}</textarea>
                    </div>

                    <div class="flex gap-4">
                        <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-4 rounded-xl shadow-lg transition transform hover:-translate-y-1 text-lg">
                            UPDATE DATA KOS 🏠
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection