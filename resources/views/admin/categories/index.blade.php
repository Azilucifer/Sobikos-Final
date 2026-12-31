@extends('layouts.admin')

@section('header', 'Kategori kos')

@section('content')
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h2 class="text-base font-semibold text-foreground">Data master kategori hunian</h2>
            <p class="text-sm text-muted-foreground">Kelola klasifikasi properti seperti Kos Putra, Kos Putri, atau Kos Campur.</p>
        </div>
        <x-ui.button href="{{ route('categories.create') }}">
            Tambah kategori
        </x-ui.button>
    </div>

    @if($categories->count() > 0)
        <x-ui.table>
            <thead class="bg-muted/60 border-b border-border text-xs text-muted-foreground">
                <tr>
                    <th scope="col" class="px-6 py-3.5 font-medium w-20">Gambar</th>
                    <th scope="col" class="px-6 py-3.5 font-medium">Nama kategori</th>
                    <th scope="col" class="px-6 py-3.5 font-medium">Slug URL</th>
                    <th scope="col" class="px-6 py-3.5 font-medium">Properti terdaftar</th>
                    <th scope="col" class="px-6 py-3.5 font-medium text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-border">
                @foreach($categories as $category)
                    <tr class="hover:bg-secondary/40 transition-colors">
                        <td class="px-6 py-4 whitespace-nowrap">
                            <img src="{{ Storage::url($category->image) }}" alt="{{ $category->name }}" class="w-14 h-10 rounded-lg object-cover border border-border bg-muted">
                        </td>
                        <td class="px-6 py-4 font-medium text-foreground whitespace-nowrap">
                            {{ $category->name }}
                        </td>
                        <td class="px-6 py-4 font-mono text-xs text-muted-foreground whitespace-nowrap">
                            {{ $category->slug }}
                        </td>
                        <td class="px-6 py-4 text-muted-foreground tabular-nums whitespace-nowrap">
                            {{ $category->boarding_houses_count ?? 0 }} kos
                        </td>
                        <td class="px-6 py-4 text-right whitespace-nowrap">
                            <div class="inline-flex items-center gap-2">
                                <x-ui.button href="{{ route('categories.edit', $category) }}" variant="outline" size="sm">
                                    Ubah
                                </x-ui.button>
                                <form action="{{ route('categories.destroy', $category) }}" method="POST" data-confirm="Hapus kategori ini?" data-confirm-title="Hapus kategori" data-confirm-label="Ya, hapus" data-confirm-variant="destructive">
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
            title="Belum ada kategori kos"
            description="Tambahkan kategori hunian untuk mengelompokkan properti kos di katalog utama."
        >
            <x-ui.button href="{{ route('categories.create') }}">
                Tambah kategori pertama
            </x-ui.button>
        </x-ui.empty>
    @endif
@endsection
