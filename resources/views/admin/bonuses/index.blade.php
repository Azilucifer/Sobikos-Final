@extends('layouts.admin')

@section('header')
    Manajemen Fasilitas (Bonuses)
@endsection

@section('content')
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    
                    <div class="flex justify-between items-center mb-6">
                        <h3 class="text-lg font-bold">Daftar Fasilitas Tersedia</h3>
                        <a href="{{ route('bonuses.create') }}" class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg font-bold text-sm transition">
                            + Tambah Baru
                        </a>
                    </div>

                    <div class="relative overflow-x-auto">
                        <table class="w-full text-sm text-left text-gray-500">
                            <thead class="text-xs text-gray-700 uppercase bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3">Icon</th>
                                    <th class="px-6 py-3">Nama Fasilitas</th>
                                    <th class="px-6 py-3">Keterangan</th>
                                    <th class="px-6 py-3">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($bonuses as $bonus)
                                <tr class="bg-white border-b hover:bg-gray-50">
                                    <td class="px-6 py-4">
                                       <img src="{{ asset('storage/' . $bonus->image) }}" class="w-12 h-12 object-cover rounded bg-gray-100">
                                    </td>
                                    <td class="px-6 py-4 font-bold text-gray-900">
                                        {{ $bonus->name }}
                                    </td>
                                    <td class="px-6 py-4">
                                        {{ $bonus->description }}
                                    </td>
                                    <td class="px-6 py-4 flex space-x-3">
                                        <a href="{{ route('bonuses.edit', $bonus) }}" class="text-blue-600 hover:text-blue-900 font-bold">Edit</a>
                                        
                                        <form action="{{ route('bonuses.destroy', $bonus) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus fasilitas ini?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-red-600 hover:text-red-900 font-bold">Hapus</button>
                                        </form>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    </div>
            </div>
        </div>
    </div>
@endsection