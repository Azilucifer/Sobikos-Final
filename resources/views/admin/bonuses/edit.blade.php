@extends('layouts.admin')

@section('header')
    Edit Fasilitas
@endsection

@section('content')
    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">

                    <form method="POST" action="{{ route('bonuses.update', $bonus) }}" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <div class="mb-5">
                            <label class="block text-sm font-bold mb-2">Nama Fasilitas</label>
                            <input type="text" name="name" value="{{ $bonus->name }}" class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500" required>
                        </div>

                        <div class="mb-5">
                            <label class="block text-sm font-bold mb-2">Icon Saat Ini</label>
                            <div class="mb-2">
                                <img src="{{ Storage::url($bonus->image) }}" class="w-20 h-20 object-cover rounded bg-gray-100 border">
                            </div>
                            
                            <label class="block text-sm font-bold mb-2 mt-4">Ganti Icon (Opsional)</label>
                            <input type="file" name="image" class="w-full border rounded-md p-2">
                        </div>

                        <div class="mb-5">
                            <label class="block text-sm font-bold mb-2">Keterangan Singkat</label>
                            <textarea name="description" rows="3" class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500" required>{{ $bonus->description }}</textarea>
                        </div>

                        <div class="flex items-center gap-4">
                            <button type="submit" class="px-6 py-3 bg-blue-600 hover:bg-blue-700 text-white font-bold rounded-lg transition">
                                UPDATE DATA
                            </button>
                            <a href="{{ route('bonuses.index') }}" class="text-gray-500 hover:text-gray-700 font-bold">Batal</a>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
@endsection