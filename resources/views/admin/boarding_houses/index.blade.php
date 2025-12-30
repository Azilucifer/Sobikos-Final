@extends('layouts.admin')

@section('header')
    Manage Boarding Houses
@endsection

@section('content')
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        
        <div class="mb-6 flex justify-between items-center">
            <a href="{{ route('boarding-houses.create') }}" class="px-6 py-3 bg-blue-600 hover:bg-blue-700 text-white font-bold rounded-xl shadow-lg transition transform hover:-translate-y-1">
                + Add New Kos
            </a>
            
            @if(session('success'))
                <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 rounded shadow-sm">
                    <p class="font-bold">Success</p>
                    <p>{{ session('success') }}</p>
                </div>
            @endif
        </div>

        <div class="bg-white overflow-hidden shadow-sm sm:rounded-2xl border border-gray-100">
            <div class="p-6 text-gray-900">
                
                <div class="relative overflow-x-auto">
                    <table class="w-full text-sm text-left text-gray-500">
                        <thead class="text-xs text-gray-700 uppercase bg-blue-50">
                            <tr>
                                <th scope="col" class="px-6 py-4 rounded-tl-xl">Thumbnail</th>
                                <th scope="col" class="px-6 py-4">Name</th>
                                <th scope="col" class="px-6 py-4">City</th>
                                <th scope="col" class="px-6 py-4">Category</th>
                                <th scope="col" class="px-6 py-4 rounded-tr-xl text-center">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($boardingHouses as $kos)
                            <tr class="bg-white border-b hover:bg-gray-50 transition">
                                <td class="px-6 py-4 font-medium text-gray-900 whitespace-nowrap">
                                    <img src="{{ Storage::url($kos->thumbnail) }}" class="w-20 h-14 object-cover rounded-lg shadow-sm border border-gray-200">
                                </td>
                                <td class="px-6 py-4">
                                    <div class="font-bold text-gray-900 text-base">{{ $kos->name }}</div>
                                    <div class="text-xs text-gray-400 mt-1">{{ Str::limit($kos->address, 30) }}</div>
                                </td>
                                <td class="px-6 py-4">
                                    {{ $kos->city->name }}
                                </td>
                                <td class="px-6 py-4">
                                    <span class="bg-blue-100 text-blue-800 text-xs font-bold px-2.5 py-0.5 rounded">
                                        {{ $kos->category->name }}
                                    </span>
                                </td>
                                {{-- DATA PRICE SUDAH DIHAPUS --}}
                                <td class="px-6 py-4 text-center">
                                    <div class="flex justify-center items-center gap-2">
                                        <a href="{{ route('boarding-houses.edit', $kos) }}" class="text-blue-600 hover:text-blue-900 font-bold transition">
                                            Edit
                                        </a>
                                        <form action="{{ route('boarding-houses.destroy', $kos) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus kos ini? Semua kamar di dalamnya juga akan terhapus!');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-red-600 hover:text-red-900 font-bold transition ml-2">
                                                Delete
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                {{-- Colspan jadi 5 karena kolom price hilang --}}
                                <td colspan="5" class="px-6 py-8 text-center text-gray-500 italic bg-gray-50 rounded-b-xl">
                                    Belum ada data kos. Silakan tambah baru!
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                {{-- Pagination jika diperlukan --}}
                @if(method_exists($boardingHouses, 'links'))
                    <div class="mt-4">
                        {{ $boardingHouses->links() }}
                    </div>
                @endif

            </div>
        </div>
    </div>
</div>
@endsection