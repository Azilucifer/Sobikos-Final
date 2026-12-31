@extends('layouts.admin')

@section('header', 'Fasilitas kamar')

@section('content')
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h2 class="text-base font-semibold text-foreground">Daftar fasilitas kamar</h2>
            <p class="text-sm text-muted-foreground">Kelola daftar fasilitas standar yang dapat dipasang ke setiap unit kamar.</p>
        </div>
        <x-ui.button href="{{ route('bonuses.create') }}">
            Tambah fasilitas
        </x-ui.button>
    </div>

    @if($bonuses->count() > 0)
        <x-ui.table>
            <thead class="bg-muted/60 border-b border-border text-xs text-muted-foreground">
                <tr>
                    <th scope="col" class="px-6 py-3.5 font-medium w-16">Ikon</th>
                    <th scope="col" class="px-6 py-3.5 font-medium">Nama fasilitas</th>
                    <th scope="col" class="px-6 py-3.5 font-medium">Keterangan</th>
                    <th scope="col" class="px-6 py-3.5 font-medium text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-border">
                @foreach($bonuses as $bonus)
                    <tr class="hover:bg-secondary/40 transition-colors">
                        <td class="px-6 py-4">
                            <div class="size-9 rounded-lg bg-secondary border border-border flex items-center justify-center text-primary">
                                @if($bonus->image && \Illuminate\Support\Facades\Storage::disk('public')->exists($bonus->image))
                                    <img src="{{ Storage::url($bonus->image) }}" alt="{{ $bonus->name }}" class="size-5 object-contain">
                                @else
                                    <x-facility-icon :name="$bonus->icon" class="size-4 text-primary" />
                                @endif
                            </div>
                        </td>
                        <td class="px-6 py-4 font-medium text-foreground whitespace-nowrap">
                            {{ $bonus->name }}
                        </td>
                        <td class="px-6 py-4 text-muted-foreground">
                            {{ $bonus->description }}
                        </td>
                        <td class="px-6 py-4 text-right whitespace-nowrap">
                            <div class="inline-flex items-center gap-2">
                                <x-ui.button href="{{ route('bonuses.edit', $bonus) }}" variant="outline" size="sm">
                                    Ubah
                                </x-ui.button>
                                <form action="{{ route('bonuses.destroy', $bonus) }}" method="POST" data-confirm="Hapus fasilitas ini?" data-confirm-title="Hapus fasilitas" data-confirm-label="Ya, hapus" data-confirm-variant="destructive">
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
            title="Belum ada fasilitas kamar"
            description="Tambahkan fasilitas seperti WiFi, AC, atau Kamar Mandi Dalam untuk melengkapi detail kamar."
        >
            <x-ui.button href="{{ route('bonuses.create') }}">
                Tambah fasilitas pertama
            </x-ui.button>
        </x-ui.empty>
    @endif
@endsection
