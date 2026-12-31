@props([
    'name' => 'sparkles',
])

@php
    $icon = strtolower((string) ($name ?: 'sparkles'));
@endphp

<svg {{ $attributes->merge(['class' => 'size-5 shrink-0']) }} fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
    @switch($icon)
        @case('wifi')
            <path stroke-linecap="round" stroke-linejoin="round" d="M8.288 15.038a5.25 5.25 0 0 1 7.424 0M5.106 11.856c3.807-3.808 9.98-3.808 13.788 0M1.924 8.674c5.565-5.565 14.587-5.565 20.152 0M12.53 18.22l-.53.53-.53-.53a.75.75 0 0 1 1.06 0Z" />
            @break

        @case('ac')
            <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5a1.5 1.5 0 0 1 1.5 1.5v4.5a1.5 1.5 0 0 1-1.5 1.5H3.75a1.5 1.5 0 0 1-1.5-1.5v-4.5a1.5 1.5 0 0 1 1.5-1.5ZM6 11.25h12M7.5 17.25c0 1.243-.84 2.25-1.875 2.25M12 17.25v3M16.5 17.25c0 1.243.84 2.25 1.875 2.25" />
            @break

        @case('fan')
            <circle cx="12" cy="12" r="2.25" stroke-linecap="round" stroke-linejoin="round" />
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 9.75C12 6.5 14.5 4 16.5 5.5c1.5 1.125.75 4.25-2.25 4.25M14.25 12c3.25 0 5.75 2.5 4.25 4.5-1.125 1.5-4.25.75-4.25-2.25M12 14.25c0 3.25-2.5 5.75-4.5 4.25-1.5-1.125-.75-4.25 2.25-4.25M9.75 12C6.5 12 4 9.5 5.5 7.5c1.125-1.5 4.25-.75 4.25 2.25" />
            @break

        @case('bath')
            <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 13.5h16.5v1.875a4.125 4.125 0 0 1-4.125 4.125h-8.25a4.125 4.125 0 0 1-4.125-4.125V13.5Zm2.25 0V6.375A2.625 2.625 0 0 1 8.625 3.75h.75A2.625 2.625 0 0 1 12 6.375v.375M7.5 19.5l-.75 1.5m9.75-1.5.75 1.5" />
            @break

        @case('water_heater')
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 3.75v2.25m0 0a5.25 5.25 0 0 1 5.25 5.25H6.75A5.25 5.25 0 0 1 12 6Zm-3 8.25v2.25m3-2.25v3m3-3v2.25M7.5 20.25c.75-.75 1.5-.75 2.25 0s1.5.75 2.25 0 1.5-.75 2.25 0 1.5.75 2.25 0" />
            @break

        @case('bed')
            <path stroke-linecap="round" stroke-linejoin="round" d="M3 18.75V8.25a1.5 1.5 0 0 1 1.5-1.5h15A1.5 1.5 0 0 1 21 8.25v10.5M3 15h18M6.75 11.25h3.75a.75.75 0 0 1 .75.75v3H6v-3a.75.75 0 0 1 .75-.75Zm6.75 0h3.75a.75.75 0 0 1 .75.75v3h-5.25v-3a.75.75 0 0 1 .75-.75Z" />
            @break

        @case('wardrobe')
            <path stroke-linecap="round" stroke-linejoin="round" d="M5.25 3.75h13.5a1.5 1.5 0 0 1 1.5 1.5v13.5a1.5 1.5 0 0 1-1.5 1.5H5.25a1.5 1.5 0 0 1-1.5-1.5V5.25a1.5 1.5 0 0 1 1.5-1.5ZM12 3.75v16.5M9.75 10.5v2.25m4.5-2.25v2.25" />
            @break

        @case('desk')
            <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 9.75h16.5M5.25 9.75v9m13.5-9v9M8.25 13.5h7.5M9 5.25h6l.75 4.5h-7.5L9 5.25Z" />
            @break

        @case('sofa')
            <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 11.25V8.25A2.25 2.25 0 0 1 6.75 6h10.5a2.25 2.25 0 0 1 2.25 2.25v3M3 13.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 13.5v3.75H3V13.5ZM5.25 17.25v1.5m13.5-1.5v1.5" />
            @break

        @case('tv')
            <rect x="3" y="5.25" width="18" height="11.25" rx="1.5" stroke-linecap="round" stroke-linejoin="round" />
            <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 19.5h7.5M12 16.5v3" />
            @break

        @case('fridge')
            <rect x="6" y="3" width="12" height="18" rx="1.5" stroke-linecap="round" stroke-linejoin="round" />
            <path stroke-linecap="round" stroke-linejoin="round" d="M6 10.5h12M9 6.75v1.5M9 13.5v3" />
            @break

        @case('kitchen')
            <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12h15v6.75a1.5 1.5 0 0 1-1.5 1.5H6a1.5 1.5 0 0 1-1.5-1.5V12ZM7.5 12V8.25a1.5 1.5 0 0 1 1.5-1.5h6a1.5 1.5 0 0 1 1.5 1.5V12M9 4.5v.75m3-.75v.75m3-.75v.75M8.25 15.75h.008M12 15.75h.008M15.75 15.75h.008" />
            @break

        @case('dispenser')
            <rect x="6.75" y="9" width="10.5" height="11.25" rx="1.5" stroke-linecap="round" stroke-linejoin="round" />
            <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 9V5.25A1.5 1.5 0 0 1 9.75 3.75h4.5a1.5 1.5 0 0 1 1.5 1.5V9M9.75 13.5h4.5M10.5 16.5h3" />
            @break

        @case('laundry')
            <rect x="4.5" y="3.75" width="15" height="16.5" rx="2" stroke-linecap="round" stroke-linejoin="round" />
            <circle cx="12" cy="13.5" r="3.75" stroke-linecap="round" stroke-linejoin="round" />
            <path stroke-linecap="round" stroke-linejoin="round" d="M7.5 6.75h1.5m3 0h.008" />
            @break

        @case('drying_area')
            <path stroke-linecap="round" stroke-linejoin="round" d="M3 6.75h18M12 6.75V4.5a1.5 1.5 0 0 1 1.5-1.5h.75M7.5 6.75 5.25 11.25l2.25 1.5V19.5h9v-6.75l2.25-1.5L16.5 6.75" />
            @break

        @case('parking')
            <rect x="3.75" y="3.75" width="16.5" height="16.5" rx="3" stroke-linecap="round" stroke-linejoin="round" />
            <path stroke-linecap="round" stroke-linejoin="round" d="M9.75 16.5V7.5h3.375a2.625 2.625 0 1 1 0 5.25H9.75" />
            @break

        @case('car_parking')
            <path stroke-linecap="round" stroke-linejoin="round" d="M5.25 12 7.05 7.5A1.5 1.5 0 0 1 8.44 6.5h7.12a1.5 1.5 0 0 1 1.39 1l1.8 4.5M3.75 12h16.5a1.5 1.5 0 0 1 1.5 1.5v3.75h-19.5V13.5a1.5 1.5 0 0 1 1.5-1.5ZM6.75 17.25v1.5m10.5-1.5v1.5M7.5 14.625h.008m9 0h.008" />
            @break

        @case('security')
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 3.75 5.25 6.75v5.25c0 4.5 2.88 7.69 6.75 8.75 3.87-1.06 6.75-4.25 6.75-8.75V6.75L12 3.75Zm-2.25 8.25 1.5 1.5 3-3" />
            @break

        @case('key_access')
            <circle cx="8.25" cy="12" r="3.75" stroke-linecap="round" stroke-linejoin="round" />
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 12h8.25M17.25 12v3m3-3v2.25" />
            @break

        @case('balcony')
            <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 13.5h16.5M4.5 13.5v6.75m3.75-6.75v6.75M12 13.5v6.75m3.75-6.75v6.75m3.75-6.75v6.75M3 20.25h18M6.75 13.5V5.25A1.5 1.5 0 0 1 8.25 3.75h7.5a1.5 1.5 0 0 1 1.5 1.5v8.25" />
            @break

        @case('window')
            <rect x="4.5" y="4.5" width="15" height="15" rx="1.5" stroke-linecap="round" stroke-linejoin="round" />
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15M4.5 12h15" />
            @break

        @case('water')
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 3.75c-3.75 4.875-6 7.875-6 10.875a6 6 0 1 0 12 0c0-3-2.25-6-6-10.875Z" />
            @break

        @case('electricity')
            <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 3 6.75 13.5h5.25L10.5 21l6.75-10.5H12L13.5 3Z" />
            @break

        @case('mushola')
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 3.75c-2.5 2-4.5 4-4.5 6.75h9c0-2.75-2-4.75-4.5-6.75ZM5.25 10.5h13.5v9.75H5.25V10.5ZM10.5 20.25v-4.5a1.5 1.5 0 0 1 3 0v4.5" />
            @break

        @default
            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
    @endswitch
</svg>
