@props([
    'availableIcons' => [],
    'selected' => 'sparkles',
    'name' => 'icon',
])

<div
    x-data="{
        query: '',
        selected: @js($selected ?: 'sparkles'),
        matches(label, key) {
            const q = this.query.trim().toLowerCase();
            if (!q) return true;
            return label.toLowerCase().includes(q) || key.toLowerCase().includes(q);
        }
    }"
    class="flex flex-col gap-3"
>
    <input type="hidden" name="{{ $name }}" :value="selected">

    <div class="relative">
        <svg class="size-4 text-muted-foreground absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
        </svg>
        <input
            type="search"
            x-model="query"
            placeholder="Cari ikon fasilitas (misal: wifi, ac, kipas, kulkas, tv, parkir, cctv)..."
            class="w-full h-10 rounded-lg border border-input bg-card pl-10 pr-3 text-sm text-foreground placeholder:text-muted-foreground focus:outline-none focus:ring-2 focus:ring-ring"
        >
    </div>

    <div class="grid grid-cols-2 sm:grid-cols-3 gap-2 max-h-64 overflow-y-auto rounded-lg border border-border bg-secondary/30 p-2">
        @foreach($availableIcons as $key => $label)
            <button
                type="button"
                x-show="matches(@js($label), @js($key))"
                @click="selected = @js($key)"
                :class="selected === @js($key)
                    ? 'border-primary bg-accent text-primary ring-1 ring-primary'
                    : 'border-border bg-card text-foreground hover:bg-secondary'"
                class="flex items-center gap-2.5 rounded-lg border px-3 py-2.5 text-left transition-colors cursor-pointer"
            >
                <span class="size-8 rounded-md bg-secondary/80 border border-border/60 flex items-center justify-center shrink-0">
                    <x-facility-icon :name="$key" class="size-4" />
                </span>
                <span class="text-xs font-medium leading-snug line-clamp-2">{{ $label }}</span>
            </button>
        @endforeach
    </div>
</div>
