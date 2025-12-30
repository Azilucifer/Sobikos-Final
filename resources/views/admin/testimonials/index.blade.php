@extends('layouts.admin')

@section('header')
    Moderasi Testimoni Penyewa
@endsection

@section('content')
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    
                    <div class="mb-6">
                        <h3 class="text-lg font-bold">Ulasan Masuk</h3>
                        <p class="text-sm text-gray-500">Hapus ulasan yang mengandung kata kasar atau spam.</p>
                    </div>

                    <div class="relative overflow-x-auto">
                        <table class="w-full text-sm text-left text-gray-500">
                            <thead class="text-xs text-gray-700 uppercase bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3">FOTO</th>
                                    <th class="px-6 py-3">NAMA PENYEWA</th>
                                    <th class="px-6 py-3">KOS</th>
                                    <th class="px-6 py-3">RATING</th>
                                    <th class="px-6 py-3">ISI REVIEW</th>
                                    <th class="px-6 py-3">AKSI</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($testimonials as $item)
                                <tr class="bg-white border-b hover:bg-gray-50">
                                    {{-- KOLOM 1: FOTO (LOGIKA BARU - AMBIL DARI USER) --}}
                                    <td class="px-6 py-4">
                                        @if($item->user && $item->user->avatar)
                                            <img src="{{ Storage::url($item->user->avatar) }}" class="w-10 h-10 rounded-full object-cover border border-gray-200">
                                        @else
                                            <div class="w-10 h-10 rounded-full bg-gray-200 flex items-center justify-center text-gray-500 font-bold border border-gray-200">
                                                {{ substr($item->user->name ?? 'U', 0, 1) }}
                                            </div>
                                        @endif
                                    </td>

                                    {{-- KOLOM 2: NAMA (AMBIL DARI USER) --}}
                                    <td class="px-6 py-4 font-bold text-gray-900">
                                        {{ $item->user->name ?? 'User Terhapus' }}
                                    </td>

                                    {{-- KOLOM 3: NAMA KOS --}}
                                    <td class="px-6 py-4">
                                        {{ $item->boardingHouse->name }}
                                    </td>

                                    {{-- KOLOM 4: RATING --}}
                                    <td class="px-6 py-4 text-yellow-500 font-bold text-xs">
                                        @for($i=0; $i<$item->rating; $i++) ⭐ @endfor
                                    </td>

                                    {{-- KOLOM 5: ISI --}}
                                    <td class="px-6 py-4 italic text-gray-600">
                                        "{{ Str::limit($item->content, 50) }}"
                                    </td>

                                    {{-- KOLOM 6: AKSI --}}
                                    <td class="px-6 py-4">
                                        <form action="{{ route('testimonials.destroy', $item) }}" method="POST" onsubmit="return confirm('Hapus review ini?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-red-600 hover:text-red-900 font-bold hover:underline">
                                                Hapus
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="6" class="px-6 py-8 text-center text-gray-400">
                                        Belum ada ulasan yang masuk.
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                </div>
            </div>
        </div>
    </div>
@endsection