@props([
    'name' => null,
    'label' => null,
    'for' => null,
    'hint' => null,
])

@php
    $hasError = $name && $errors->has($name);
    $forAttr = $for ?? $name;
@endphp

<div {{ $attributes->merge(['class' => 'flex flex-col gap-1.5']) }} @if($hasError) data-invalid="true" @endif>
    @if($label)
        <label @if($forAttr) for="{{ $forAttr }}" @endif class="text-sm font-medium {{ $hasError ? 'text-destructive' : 'text-foreground' }}">
            {{ $label }}
        </label>
    @endif

    {{ $slot }}

    @if($hint && !$hasError)
        <p class="text-xs text-muted-foreground">{{ $hint }}</p>
    @endif

    @if($name)
        @error($name)
            <p class="text-xs font-medium text-destructive">{{ $message }}</p>
        @enderror
    @endif
</div>
