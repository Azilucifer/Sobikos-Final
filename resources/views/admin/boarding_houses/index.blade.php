@extends('layouts.admin')

@section('header', 'Properti kos')

@section('content')
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h2 class="text-base font-semibold text-foreground">Daftar properti kos</h2>
            <p class="text-sm text-muted-foreground">Kelola informasi gedung kos, lokasi kota, dan kategori hunian Anda.</p>
        </div>
        <x-ui.button href="{{ route('boarding-houses.create') }}">
            Tambah kos
        </x-ui.button>
    </div>

    @if($boardingHouses->count() > 0)
        <x-ui.table>
            <thead class="bg-muted/60 border-b border-border text-xs text-muted-foreground">
                <tr>
                    <th scope="col" class="px-6 py-3.5 font-medium">Properti</th>
                    <th scope="col" class="px-6 py-3.5 font-medium">Kota</th>
                    <th scope="col" class="px-6 py-3.5 font-medium">Kategori</th>
                    <th scope="col" class="px-6 py-3.5 font-medium">Jumlah kamar</th>
                    <th scope="col" class="px-6 py-3.5 font-medium text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-border">
                @foreach($boardingHouses as $kos)
                    <tr class="hover:bg-secondary/40 transition-colors">
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-3.5">
                                <img src="{{ Storage::url($kos->thumbnail) }}" alt="{{ $kos->name }}" class="w-16 h-12 rounded-lg object-cover border border-border shrink-0 bg-muted">
                                <div class="min-w-0">
                                    <p class="font-medium text-foreground truncate">{{ $kos->name }}</p>
                                    <p class="text-xs text-muted-foreground truncate max-w-xs mt-0.5">{{ $kos->address }}</p>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4 text-muted-foreground whitespace-nowrap">
                            {{ $kos->city->name }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <x-ui.badge variant="secondary">{{ $kos->category->name }}</x-ui.badge>
                        </td>
                        <td class="px-6 py-4 text-muted-foreground tabular-nums whitespace-nowrap">
                            {{ $kos->rooms_count ?? $kos->rooms()->count() }} pintu
                        </td>
                        <td class="px-6 py-4 text-right whitespace-nowrap">
                            <div class="inline-flex items-center gap-2">
                                <x-ui.button href="{{ route('boarding-houses.edit', $kos) }}" variant="outline" size="sm">
                                    Ubah
                                </x-ui.button>
                                <form action="{{ route('boarding-houses.destroy', $kos) }}" method="POST" data-confirm="Hapus properti kos ini beserta seluruh kamarnya?" data-confirm-title="Hapus properti kos" data-confirm-label="Ya, hapus" data-confirm-variant="destructive">
                                    @csrf
                                    @method('DELETE')
                                    <x-ui.button type="submit" variant="ghost" size="sm" class="text-destructive hover:text-destructive hover:bg-red-50">
                                        Hapus
                                    </x-ui.button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </x-ui.table>
    @else
        <x-ui.empty
            title="Belum ada properti kos"
            description="Tambahkan properti kos pertama Anda sebelum mendaftarkan unit kamar."
        >
            <x-ui.button href="{{ route('boarding-houses.create') }}">
                Tambah kos pertama
            </x-ui.button>
        </x-ui.empty>
    @endif
@endsection
