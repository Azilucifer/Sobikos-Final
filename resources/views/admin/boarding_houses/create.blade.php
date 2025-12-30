@extends('layouts.admin')

@section('header')
    Upload Kos Baru
@endsection

@section('content')
    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">

                    <form method="POST" action="{{ route('boarding-houses.store') }}" enctype="multipart/form-data">
                        @csrf

                        <div class="mb-5">
                            <label class="block text-sm font-bold mb-2">Nama Kos</label>
                            <input type="text" name="name" class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500" placeholder="Contoh: Kos Amanah Jaya" required>
                        </div>

                        <div class="mb-5">
                            <label class="block text-sm font-bold mb-2">Foto Depan (Thumbnail)</label>
                            <input type="file" name="thumbnail" class="w-full border rounded-md p-2" required>
                        </div>

                        <div class="grid grid-cols-2 gap-5 mb-5">
                            <div>
                                <label class="block text-sm font-bold mb-2">Pilih Kota</label>
                                <select name="city_id" class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500" required>
                                    <option value="">-- Pilih Kota --</option>
                                    @foreach($cities as $city)
                                        <option value="{{ $city->id }}">{{ $city->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <label class="block text-sm font-bold mb-2">Kategori</label>
                                <select name="category_id" class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500" required>
                                    <option value="">-- Pilih Kategori --</option>
                                    @foreach($categories as $category)
                                        <option value="{{ $category->id }}">{{ $category->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="mb-5">
                            <label class="block text-sm font-bold mb-2">Deskripsi Lengkap</label>
                            <textarea name="description" rows="4" class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500" placeholder="Ceritakan fasilitas umum, lingkungan, dll..."></textarea>
                        </div>

                        <div class="mb-5">
                            <label class="block text-sm font-bold mb-2">Alamat Lengkap</label>
                            <textarea name="address" rows="2" class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500" placeholder="Jl. Sudirman No..."></textarea>
                        </div>

                        <div class="flex items-center gap-4">
                            <button type="submit" class="px-6 py-3 bg-blue-600 hover:bg-blue-700 text-white font-bold rounded-lg transition">
                                SIMPAN KOS
                            </button>
                            <a href="{{ route('boarding-houses.index') }}" class="text-gray-500 hover:text-gray-700 font-bold">Batal</a>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
@endsection