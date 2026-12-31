@extends('layouts.front')

@section('title', $category->name . ' — SobiKos')

@section('content')
    <section class="border-b border-border bg-card">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
            <nav aria-label="Breadcrumb" class="mb-4 flex items-center gap-2 text-xs text-muted-foreground">
                <a href="{{ route('front.index') }}" class="hover:text-foreground transition-colors">Beranda</a>
                <span aria-hidden="true">/</span>
                <span class="text-foreground font-medium">{{ $category->name }}</span>
            </nav>

            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4">
                <div>
                    <h1 class="text-2xl sm:text-3xl font-semibold tracking-tight text-foreground">{{ $category->name }}</h1>
                    <p class="mt-1.5 text-sm text-muted-foreground max-w-xl">
                        Daftar kos kategori {{ strtolower($category->name) }} dengan informasi harga bulanan dan ketersediaan pintu kamar.
                    </p>
                </div>

                <x-ui.badge variant="secondary" class="self-start sm:self-auto tabular-nums px-3 py-1.5 text-xs">
                    {{ $boardingHouses->total() }} unit properti
                </x-ui.badge>
            </div>
        </div>
    </section>

    <section class="py-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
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
                    title="Belum ada properti pada kategori ini"
                    description="Saat ini belum terdapat properti kos yang terdaftar dalam kategori {{ strtolower($category->name) }}."
                >
                    <x-ui.button href="{{ route('front.index') }}" variant="outline">
                        Lihat kategori lainnya
                    </x-ui.button>
                </x-ui.empty>
            @endif
        </div>
    </section>
@endsection
