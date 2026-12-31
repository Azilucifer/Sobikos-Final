@extends('layouts.admin')

@section('header', 'Tambah kategori kos')

@section('content')
    <div class="max-w-xl">
        <x-ui.card class="p-6 sm:p-8">
            <div class="mb-6 pb-4 border-b border-border flex items-center justify-between gap-4">
                <div>
                    <h2 class="text-base font-semibold text-foreground">Kategori baru</h2>
                    <p class="text-xs text-muted-foreground mt-0.5">Unggah gambar sampul kategori untuk ditampilkan pada beranda.</p>
                </div>
                <x-ui.button href="{{ route('categories.index') }}" variant="outline" size="sm">
                    Kembali
                </x-ui.button>
            </div>

            <form method="POST" action="{{ route('categories.store') }}" enctype="multipart/form-data" class="flex flex-col gap-5">
                @csrf

                <x-ui.field name="name" label="Nama kategori" for="name">
                    <x-ui.input id="name" name="name" :value="old('name')" placeholder="Contoh: Kos Putra" required autofocus />
                </x-ui.field>

                <x-ui.field name="image" label="Gambar kategori" for="image" hint="Format JPG, PNG, atau WebP, ukuran maksimal 10 MB.">
                    <input
                        id="image"
                        type="file"
                        name="image"
                        accept="image/*"
                        required
                        class="block w-full text-sm text-muted-foreground file:mr-3 file:py-2 file:px-3.5 file:rounded-md file:border-0 file:text-xs file:font-medium file:bg-secondary file:text-foreground hover:file:bg-stone-200 border border-input rounded-lg p-1.5 bg-card cursor-pointer"
                    >
                </x-ui.field>

                <div class="flex items-center gap-3 pt-2">
                    <x-ui.button type="submit">
                        Simpan kategori
                    </x-ui.button>
                    <x-ui.button href="{{ route('categories.index') }}" variant="ghost">
                        Batal
                    </x-ui.button>
                </div>
            </form>
        </x-ui.card>
    </div>
@endsection
