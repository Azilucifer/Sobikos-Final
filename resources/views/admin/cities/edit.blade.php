@extends('layouts.admin')

@section('header', 'Ubah kota')

@section('content')
    <div class="max-w-xl">
        <x-ui.card class="p-6 sm:p-8">
            <div class="mb-6 pb-4 border-b border-border flex items-center justify-between gap-4">
                <div>
                    <h2 class="text-base font-semibold text-foreground">Perbarui nama kota</h2>
                    <p class="text-xs text-muted-foreground mt-0.5">{{ $city->name }}</p>
                </div>
                <x-ui.button href="{{ route('cities.index') }}" variant="outline" size="sm">
                    Kembali
                </x-ui.button>
            </div>

            <form method="POST" action="{{ route('cities.update', $city) }}" class="flex flex-col gap-5">
                @csrf
                @method('PUT')

                <x-ui.field name="name" label="Nama kota" for="name">
                    <x-ui.input id="name" name="name" :value="old('name', $city->name)" required />
                </x-ui.field>

                <div class="flex items-center gap-3 pt-2">
                    <x-ui.button type="submit">
                        Simpan perubahan
                    </x-ui.button>
                    <x-ui.button href="{{ route('cities.index') }}" variant="ghost">
                        Batal
                    </x-ui.button>
                </div>
            </form>
        </x-ui.card>
    </div>
@endsection
