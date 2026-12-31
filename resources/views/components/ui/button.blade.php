@props([
    'variant' => 'default',
    'size' => 'default',
    'href' => null,
    'type' => 'submit',
])

@php
    $base = 'inline-flex items-center justify-center gap-2 whitespace-nowrap rounded-lg text-sm font-medium transition-colors duration-150 cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 focus-visible:ring-offset-background disabled:pointer-events-none disabled:opacity-50 motion-reduce:transition-none';

    $variants = [
        'default'     => 'bg-primary text-primary-foreground hover:bg-blue-950',
        'secondary'   => 'bg-secondary text-secondary-foreground hover:bg-stone-200/80',
        'outline'     => 'border border-input bg-card text-foreground hover:bg-secondary',
        'ghost'       => 'text-muted-foreground hover:bg-secondary hover:text-foreground',
        'destructive' => 'bg-destructive text-destructive-foreground hover:bg-red-700',
    ];

    $sizes = [
        'default' => 'min-h-11 sm:min-h-10 px-4 py-2',
        'sm'      => 'min-h-10 sm:min-h-9 px-3 py-1.5 text-xs',
        'lg'      => 'min-h-11 px-6 py-2.5 text-sm',
        'icon'    => 'size-11 sm:size-10 shrink-0',
    ];

    $classes = $base . ' ' . ($variants[$variant] ?? $variants['default']) . ' ' . ($sizes[$size] ?? $sizes['default']);
@endphp

@if($href)
    <a href="{{ $href }}" {{ $attributes->merge(['class' => $classes]) }}>
        {{ $slot }}
    </a>
@else
    <button type="{{ $type }}" {{ $attributes->merge(['class' => $classes]) }}>
        {{ $slot }}
    </button>
@endif
