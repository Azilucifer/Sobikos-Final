@props([
    'variant' => 'default',
    'title' => null,
])

@php
    $variants = [
        'default'     => 'bg-card border-border text-foreground',
        'success'     => 'bg-emerald-50/80 border-emerald-200 text-emerald-900',
        'warning'     => 'bg-amber-50/80 border-amber-200 text-amber-900',
        'destructive' => 'bg-red-50/80 border-red-200 text-red-900',
    ];
    $classes = 'relative w-full rounded-xl border p-4 text-sm flex items-start gap-3 ' . ($variants[$variant] ?? $variants['default']);
@endphp

<div role="alert" {{ $attributes->merge(['class' => $classes]) }}>
    <svg class="size-5 shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
        @if($variant === 'success')
            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
        @elseif($variant === 'destructive')
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9 3.75h.008v.008H12v-.008Z" />
        @else
            <path stroke-linecap="round" stroke-linejoin="round" d="m11.25 11.25.041-.02a.75.75 0 0 1 1.063.852l-.708 2.836a.75.75 0 0 0 1.063.853l.041-.021M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9-3.75h.008v.008H12V8.25Z" />
        @endif
    </svg>
    <div class="flex-1 min-w-0 flex flex-col gap-1">
        @if($title)
            <p class="font-medium leading-snug">{{ $title }}</p>
        @endif
        <div class="text-sm opacity-90 leading-relaxed">{{ $slot }}</div>
    </div>
</div>
