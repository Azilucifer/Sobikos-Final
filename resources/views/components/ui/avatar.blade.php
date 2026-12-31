@props([
    'src' => null,
    'name' => 'Pengguna',
    'size' => 'md',
])

@php
    $sizes = [
        'sm' => 'size-8 text-xs',
        'md' => 'size-10 text-sm',
        'lg' => 'size-20 text-xl',
    ];
    $sizeClass = $sizes[$size] ?? $sizes['md'];
    $initial = mb_strtoupper(mb_substr(trim((string) $name) ?: 'P', 0, 1));
@endphp

<div {{ $attributes->merge(['class' => 'relative inline-flex shrink-0 items-center justify-center overflow-hidden rounded-full border border-border bg-secondary font-medium text-foreground ' . $sizeClass]) }}>
    @if($src)
        <img src="{{ $src }}" alt="{{ $name }}" class="size-full object-cover">
    @else
        <span aria-hidden="true">{{ $initial }}</span>
    @endif
</div>
