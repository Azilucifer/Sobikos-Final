@props(['kos'])

@php
    $totalRooms = $kos->rooms_count ?? $kos->rooms->count();
    $availableRooms = $kos->available_rooms_count ?? $kos->rooms->where('is_available', true)->count();
    $minPrice = $kos->rooms_min_price_per_month ?? $kos->rooms->min('price_per_month') ?? 0;
@endphp

<x-ui.card class="group overflow-hidden flex flex-col h-full">
    <a href="{{ route('front.details', $kos->slug) }}" class="relative block aspect-[16/10] w-full overflow-hidden bg-muted focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring">
        <img
            src="{{ Storage::url($kos->thumbnail) }}"
            alt="{{ $kos->name }}"
            loading="lazy"
            class="size-full object-cover transition-transform duration-200 group-hover:scale-[1.02] motion-reduce:transition-none motion-reduce:transform-none"
        >
        <div class="absolute top-3 left-3">
            <x-ui.badge variant="outline" class="bg-card/95 backdrop-blur-sm">
                {{ $kos->category->name }}
            </x-ui.badge>
        </div>
    </a>

    <div class="p-5 flex-1 flex flex-col gap-3">
        <div class="flex items-center justify-between gap-2 text-xs text-muted-foreground">
            <span class="inline-flex items-center gap-1.5 min-w-0 truncate">
                <svg class="size-3.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                    <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1 1 15 0Z" />
                </svg>
                <span class="truncate">{{ $kos->city->name }}</span>
            </span>

            <span class="inline-flex items-center gap-1.5 shrink-0 tabular-nums">
                <span class="size-1.5 rounded-full {{ $availableRooms > 0 ? 'bg-emerald-600' : 'bg-stone-400' }}" aria-hidden="true"></span>
                <span>Tersedia {{ $availableRooms }}/{{ $totalRooms }} kamar</span>
            </span>
        </div>

        <div class="min-w-0">
            <h3 class="font-display text-lg font-medium tracking-[-0.015em] text-foreground leading-snug line-clamp-1">
                <a href="{{ route('front.details', $kos->slug) }}" class="hover:text-primary transition-colors">
                    {{ $kos->name }}
                </a>
            </h3>
            <p class="mt-1 text-xs text-muted-foreground line-clamp-1">{{ $kos->address }}</p>
        </div>

        <div class="mt-auto pt-3 border-t border-border flex items-center justify-between gap-3">
            <div class="min-w-0">
                <p class="text-xs text-muted-foreground">Mulai dari</p>
                <p class="text-base font-semibold text-foreground tabular-nums">
                    Rp {{ number_format($minPrice, 0, ',', '.') }}
                    <span class="text-xs font-normal text-muted-foreground">/ bulan</span>
                </p>
            </div>

            <x-ui.button href="{{ route('front.details', $kos->slug) }}" variant="secondary" size="sm">
                Lihat kamar
            </x-ui.button>
        </div>
    </div>
</x-ui.card>
