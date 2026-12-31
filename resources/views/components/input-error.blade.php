@props(['messages'])

@if ($messages)
    <ul {{ $attributes->merge(['class' => 'flex flex-col gap-1 text-xs font-medium text-destructive']) }}>
        @foreach ((array) $messages as $message)
            <li>{{ $message }}</li>
        @endforeach
    </ul>
@endif
