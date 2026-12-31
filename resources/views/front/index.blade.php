@extends('layouts.front')

@section('title', 'SobiKos — Sewa Kamar Kos Bulanan & Harian di Indonesia')

@section('content')
    {{-- HERO & PANEL PENCARIAN --}}
    <section class="border-b border-border bg-card">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 md:py-16">
            @if(session('success'))
                <x-ui.alert variant="success" title="Pemesanan tercatat" class="mb-8">
                    {{ session('success') }}
                </x-ui.alert>
            @endif

            <div class="max-w-3xl mb-8">
                <h1 class="text-3xl sm:text-4xl md:text-5xl font-medium tracking-[-0.025em] text-foreground leading-[1.1]">
                    Sewa kamar kos bulanan dan harian di Indonesia
                </h1>
                <p class="mt-3 text-base sm:text-lg text-muted-foreground max-w-2xl leading-relaxed">
                    Bandingkan {{ $totalProperties }} properti kos terdaftar di {{ $totalCities }} kota dengan rincian harga per bulan, fasilitas nyata, dan sisa pintu kamar yang diperbarui otomatis.
                </p>
            </div>

            <form method="GET" action="{{ route('front.index') }}" class="rounded-xl border border-border bg-background p-4">
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-3">
                    <div class="lg:col-span-4">
                        <label for="q" class="sr-only">Cari nama kos atau lokasi</label>
                        <div class="relative">
                            <svg class="size-4 text-muted-foreground absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
                            </svg>
                            <x-ui.input
                                id="q"
                                name="q"
                                :value="$search ?? ''"
                                placeholder="Cari nama kos, jalan, atau kota"
                                class="pl-10"
                            />
                        </div>
                    </div>

                    <div class="lg:col-span-3">
                        <label for="city" class="sr-only">Filter kota</label>
                        <x-ui.select id="city" name="city">
                            <option value="">Semua kota</option>
                            @foreach($cities as $city)
                                <option value="{{ $city->slug }}" {{ ($cityFilter ?? '') == $city->slug || ($cityFilter ?? '') == (string) $city->id ? 'selected' : '' }}>
                                    {{ $city->name }}
                                </option>
                            @endforeach
                        </x-ui.select>
                    </div>

                    <div class="lg:col-span-2">
                        <label for="category" class="sr-only">Filter kategori</label>
                        <x-ui.select id="category" name="category">
                            <option value="">Semua kategori</option>
                            @foreach($categories as $cat)
                                <option value="{{ $cat->slug }}" {{ ($categoryFilter ?? '') == $cat->slug || ($categoryFilter ?? '') == (string) $cat->id ? 'selected' : '' }}>
                                    {{ $cat->name }}
                                </option>
                            @endforeach
                        </x-ui.select>
                    </div>

                    <div class="lg:col-span-2">
                        <label for="sort" class="sr-only">Urutan daftar</label>
                        <x-ui.select id="sort" name="sort">
                            <option value="latest" {{ ($sort ?? 'latest') === 'latest' ? 'selected' : '' }}>Terbaru</option>
                            <option value="price_asc" {{ ($sort ?? '') === 'price_asc' ? 'selected' : '' }}>Harga terendah</option>
                            <option value="price_desc" {{ ($sort ?? '') === 'price_desc' ? 'selected' : '' }}>Harga tertinggi</option>
                            <option value="available" {{ ($sort ?? '') === 'available' ? 'selected' : '' }}>Kamar tersedia</option>
                        </x-ui.select>
                    </div>

                    <div class="sm:col-span-2 lg:col-span-1">
                        <x-ui.button type="submit" class="w-full">
                            Cari kos
                        </x-ui.button>
                    </div>
                </div>

                @if(!empty($search) || !empty($cityFilter) || !empty($categoryFilter) || ($sort ?? 'latest') !== 'latest')
                    <div class="mt-3 pt-3 border-t border-border flex flex-wrap items-center justify-between gap-2 text-xs text-muted-foreground">
                        <span class="tabular-nums">Menampilkan {{ $boardingHouses->total() }} properti sesuai kriteria pencarian</span>
                        <a href="{{ route('front.index') }}" class="font-medium text-primary hover:underline">Atur ulang pencarian</a>
                    </div>
                @endif
            </form>
        </div>
    </section>

    {{-- KATEGORI KOS --}}
    @if($categories->count() > 0)
        <section class="py-12 border-b border-border">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex items-baseline justify-between gap-4 mb-6">
                    <h2 class="text-xl font-semibold tracking-tight text-foreground">Kategori hunian</h2>
                    <span class="text-xs text-muted-foreground tabular-nums">{{ $categories->count() }} kategori</span>
                </div>

                <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                    @foreach($categories as $category)
                        <a href="{{ route('category.show', $category->slug) }}"
                           class="group rounded-xl border border-border bg-card overflow-hidden flex flex-col focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring">
                            <div class="aspect-[16/9] w-full overflow-hidden bg-muted">
                                <img
                                    src="{{ Storage::url($category->image) }}"
                                    alt="{{ $category->name }}"
                                    loading="lazy"
                                    class="size-full object-cover transition-transform duration-200 group-hover:scale-[1.02] motion-reduce:transition-none motion-reduce:transform-none"
                                >
                            </div>
                            <div class="px-4 py-3 flex items-center justify-between gap-2">
                                <span class="text-sm font-medium text-foreground truncate group-hover:text-primary transition-colors">{{ $category->name }}</span>
                                <svg class="size-4 text-muted-foreground shrink-0 group-hover:text-primary transition-colors" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" />
                                </svg>
                            </div>
                        </a>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- DAFTAR KOS --}}
    <section class="py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col sm:flex-row sm:items-baseline justify-between gap-2 mb-6">
                <div>
                    <h2 class="text-xl font-semibold tracking-tight text-foreground">Daftar properti kos</h2>
                    <p class="text-sm text-muted-foreground">Pilih properti untuk melihat tipe kamar, fasilitas, dan titik lokasi.</p>
                </div>
                <span class="text-xs text-muted-foreground tabular-nums">{{ $boardingHouses->total() }} unit properti</span>
            </div>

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
                    title="Tidak ada kos yang sesuai pencarian"
                    description="Ubah kata kunci pencarian atau pilih kota dan kategori lainnya untuk melihat kamar yang tersedia."
                >
                    <x-ui.button href="{{ route('front.index') }}" variant="outline">
                        Tampilkan semua kos
                    </x-ui.button>
                </x-ui.empty>
            @endif
        </div>
    </section>

    {{-- ULASAN PENGHUNI --}}
    @if($testimonials->count() > 0)
        <section class="py-12 border-t border-border bg-card">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="mb-6">
                    <h2 class="text-xl font-semibold tracking-tight text-foreground">Ulasan penghuni kos</h2>
                    <p class="text-sm text-muted-foreground">Pengalaman penyewa yang telah menyelesaikan masa sewa terverifikasi.</p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    @foreach($testimonials as $testi)
                        <x-ui.card class="p-5 flex items-start gap-4 bg-background">
                            <x-ui.avatar
                                :name="$testi->user->name ?? 'Penghuni'"
                                :src="$testi->user && $testi->user->avatar ? Storage::url($testi->user->avatar) : null"
                            />
                            <div class="flex-1 min-w-0 flex flex-col gap-1.5">
                                <div class="flex items-center justify-between gap-2">
                                    <p class="text-sm font-medium text-foreground truncate">{{ $testi->user->name ?? 'Penghuni' }}</p>
                                    <div class="inline-flex items-center gap-0.5 text-amber-500 shrink-0" aria-label="Rating {{ $testi->rating }} dari 5">
                                        @for($i = 1; $i <= 5; $i++)
                                            <svg class="size-3.5 {{ $i <= $testi->rating ? 'fill-current text-amber-500' : 'fill-current text-stone-200' }}" viewBox="0 0 20 20" aria-hidden="true">
                                                <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 0 0 .95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 0 0-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 0 0-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 0 0-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 0 0 .951-.69l1.07-3.292Z" />
                                            </svg>
                                        @endfor
                                    </div>
                                </div>
                                <p class="font-serif italic text-[15px] text-foreground/85 leading-relaxed">&ldquo;{{ $testi->content }}&rdquo;</p>
                                @if($testi->boardingHouse)
                                    <a href="{{ route('front.details', $testi->boardingHouse->slug) }}" class="text-xs font-medium text-primary hover:underline truncate">
                                        {{ $testi->boardingHouse->name }}
                                    </a>
                                @endif
                            </div>
                        </x-ui.card>
                    @endforeach
                </div>
            </div>
        </section>
    @endif
@endsection
