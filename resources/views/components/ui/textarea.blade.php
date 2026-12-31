@props([
    'disabled' => false,
    'invalid' => null,
])

@php
    $name = $attributes->get('name');
    $errorKey = $name ? rtrim(str_replace(['[', ']'], ['.', ''], $name), '.') : null;
    $isInvalid = $invalid ?? ($errorKey && $errors->has($errorKey));

    $base = 'block w-full rounded-lg border bg-card px-3.5 py-2.5 text-sm text-foreground placeholder:text-stone-400 transition-colors duration-150 focus:outline-none focus:ring-2 disabled:cursor-not-allowed disabled:bg-muted disabled:opacity-60';
    $state = $isInvalid
        ? 'border-destructive focus:border-destructive focus:ring-destructive/20'
        : 'border-input focus:border-primary focus:ring-ring/20';
@endphp

<textarea
    @disabled($disabled)
    @if($isInvalid) aria-invalid="true" @endif
    {{ $attributes->merge(['rows' => 4, 'class' => $base . ' ' . $state]) }}
>{{ $slot }}</textarea>
