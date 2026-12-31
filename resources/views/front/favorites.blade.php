@extends('layouts.front')

@section('title', 'Kos Favorit Saya — SobiKos')

@section('content')
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
        <div class="mb-8 flex flex-col sm:flex-row sm:items-end justify-between gap-4">
            <div>
                <h1 class="text-2xl sm:text-3xl font-semibold tracking-tight text-foreground">Kos favorit saya</h1>
                <p class="mt-1 text-sm text-muted-foreground">Daftar properti kos yang kamu simpan untuk dibandingkan sebelum memesan.</p>
            </div>
            <x-ui.badge variant="secondary" class="self-start sm:self-auto tabular-nums">
                {{ $boardingHouses->total() }} kos tersimpan
            </x-ui.badge>
        </div>

        @if(session('success'))
            <x-ui.alert variant="success" title="Berhasil" class="mb-6">
                {{ session('success') }}
            </x-ui.alert>
        @endif

        @if($boardingHouses->count() > 0)
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($boardingHouses as $kos)
                    <x-kos-card :kos="$kos" />
                @endforeach
            </div>

            @if($boardingHouses->hasPages())
                <div class="mt-8">
                    {{ $boardingHouses->links() }}
                </div>
            @endif
        @else
            <x-ui.empty
                title="Belum ada kos favorit"
                description="Klik tombol Simpan pada halaman detail kos untuk menandai properti yang ingin kamu bandingkan."
            >
                <x-ui.button href="{{ route('front.index') }}">
                    Jelajahi katalog kos
                </x-ui.button>
            </x-ui.empty>
        @endif
    </div>
@endsection
