@props([
    'variant' => 'secondary',
])

@php
    $variants = [
        'default'     => 'bg-primary text-primary-foreground border-transparent',
        'secondary'   => 'bg-secondary text-secondary-foreground border-border',
        'outline'     => 'bg-card text-foreground border-border',
        'success'     => 'bg-emerald-50 text-emerald-800 border-emerald-200',
        'warning'     => 'bg-amber-50 text-amber-800 border-amber-200',
        'destructive' => 'bg-red-50 text-red-700 border-red-200',
    ];
    $classes = 'inline-flex items-center gap-1.5 rounded-md border px-2.5 py-0.5 text-xs font-medium whitespace-nowrap ' . ($variants[$variant] ?? $variants['secondary']);
@endphp

<span {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</span>
