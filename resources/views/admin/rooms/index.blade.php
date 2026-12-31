@extends('layouts.admin')

@section('header', 'Unit kamar')

@section('content')
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h2 class="text-base font-semibold text-foreground">Daftar unit kamar</h2>
            <p class="text-sm text-muted-foreground">Atur tarif bulanan, kapasitas penghuni, fasilitas, dan status pintu kamar.</p>
        </div>
        <x-ui.button href="{{ route('rooms.create') }}">
            Tambah kamar
        </x-ui.button>
    </div>

    @if($rooms->count() > 0)
        <x-ui.table>
            <thead class="bg-muted/60 border-b border-border text-xs text-muted-foreground">
                <tr>
                    <th scope="col" class="px-6 py-3.5 font-medium">Nama kamar</th>
                    <th scope="col" class="px-6 py-3.5 font-medium">Properti kos</th>
                    <th scope="col" class="px-6 py-3.5 font-medium">Tipe & ukuran</th>
                    <th scope="col" class="px-6 py-3.5 font-medium">Harga per bulan</th>
                    <th scope="col" class="px-6 py-3.5 font-medium">Status</th>
                    <th scope="col" class="px-6 py-3.5 font-medium text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-border">
                @foreach($rooms as $room)
                    <tr class="hover:bg-secondary/40 transition-colors">
                        <td class="px-6 py-4 font-medium text-foreground whitespace-nowrap">
                            {{ $room->name }}
                        </td>
                        <td class="px-6 py-4 text-muted-foreground">
                            {{ $room->boardingHouse->name ?? '-' }}
                        </td>
                        <td class="px-6 py-4 text-muted-foreground tabular-nums whitespace-nowrap">
                            {{ $room->room_type }} &bull; {{ $room->square_feet }} m&sup2; &bull; {{ $room->capacity }} org
                        </td>
                        <td class="px-6 py-4 font-medium text-foreground tabular-nums whitespace-nowrap">
                            Rp {{ number_format($room->price_per_month, 0, ',', '.') }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            @if($room->is_available)
                                <x-ui.badge variant="success">Tersedia</x-ui.badge>
                            @else
                                <x-ui.badge variant="secondary">Terisi</x-ui.badge>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-right whitespace-nowrap">
                            <div class="inline-flex items-center gap-2">
                                <x-ui.button href="{{ route('rooms.edit', $room) }}" variant="outline" size="sm">
                                    Ubah
                                </x-ui.button>
                                <form action="{{ route('rooms.destroy', $room) }}" method="POST" data-confirm="Hapus unit kamar ini?" data-confirm-title="Hapus unit kamar" data-confirm-label="Ya, hapus" data-confirm-variant="destructive">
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
            title="Belum ada unit kamar"
            description="Tambahkan unit kamar pada properti kos Anda agar dapat dipesan oleh calon penyewa."
        >
            <x-ui.button href="{{ route('rooms.create') }}">
                Tambah kamar pertama
            </x-ui.button>
        </x-ui.empty>
    @endif
@endsection
