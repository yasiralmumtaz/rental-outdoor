@props([
    'name' => 'menu',
    'size' => 'sm',
    'class' => '',
])

@php
    $sizes = [
        'xs' => 'h-3.5 w-3.5',
        'sm' => 'h-4 w-4',
        'md' => 'h-5 w-5',
        'lg' => 'h-6 w-6',
    ];
    $sizeClass = $sizes[$size] ?? $sizes['sm'];

    $paths = [
        'menu' => 'M3 6h18M3 12h18M3 18h18',
        'close' => 'M6 6l12 12M18 6L6 18',
        'search' => 'M11 19a8 8 0 1 0 0-16 8 8 0 0 0 0 16Zm10 2-4.35-4.35',
        'cart' => 'M3 4h2l2.6 12.2a1 1 0 0 0 1 .8h9.9a1 1 0 0 0 1-.76L21 8H6M10 21a1 1 0 1 0 0-2 1 1 0 0 0 0 2Zm8 0a1 1 0 1 0 0-2 1 1 0 0 0 0 2Z',
        'user' => 'M12 12a4 4 0 1 0 0-8 4 4 0 0 0 0 8Zm-8 8a8 8 0 0 1 16 0',
        'chevron-down' => 'M6 9l6 6 6-6',
        'chevron-right' => 'M9 6l6 6-6 6',
        'chevron-left' => 'M15 6l-6 6 6 6',
        'arrow-right' => 'M5 12h14M13 6l6 6-6 6',
        'arrow-left' => 'M19 12H5M11 18l-6-6 6-6',
        'check' => 'M5 13l4 4L19 7',
        'calendar' => 'M7 3v3M17 3v3M4 9h16M5 5h14a1 1 0 0 1 1 1v14a1 1 0 0 1-1 1H5a1 1 0 0 1-1-1V6a1 1 0 0 1 1-1Z',
        'clock' => 'M12 21a9 9 0 1 0 0-18 9 9 0 0 0 0 18Zm0-14v5l3 3',
        'plus' => 'M12 5v14M5 12h14',
        'minus' => 'M5 12h14',
        'trash' => 'M4 7h16M9 7V5a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v2m3 0v12a1 1 0 0 1-1 1H8a1 1 0 0 1-1-1V7m3 4v6m4-6v6',
        'upload' => 'M12 16V4m0 0L7 9m5-5 5 5M4 20h16',
        'copy' => 'M9 9h10v10H9V9Zm-4 6V5a1 1 0 0 1 1-1h10',
        'shield' => 'M12 3 5 6v5c0 4.5 3 8.5 7 10 4-1.5 7-5.5 7-10V6l-7-3Z',
        'tent' => 'M12 4 3 20h18L12 4Zm0 0v16',
        'compass' => 'M12 21a9 9 0 1 0 0-18 9 9 0 0 0 0 18Zm3-12-2 5-5 2 2-5 5-2Z',
        'package' => 'M12 3 4 7v10l8 4 8-4V7l-8-4Zm0 0v8m8-4-8 4m-8-4 8 4',
        'wallet' => 'M3 7a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2v10a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V7Zm14 5h-4',
        'refresh' => 'M20 11a8 8 0 1 0-2.3 6.3M20 5v6h-6',
        'filter' => 'M4 5h16l-6 7v6l-4 2v-8L4 5Z',
        'external' => 'M14 5h5v5M19 5l-8 8M18 14v5a1 1 0 0 1-1 1H6a1 1 0 0 1-1-1V8a1 1 0 0 1 1-1h5',
        'info' => 'M12 21a9 9 0 1 0 0-18 9 9 0 0 0 0 18Zm0-14v1m0 4v1',
        'alert' => 'M12 9v4m0 4h.01M10.3 4.3 2.6 18a1 1 0 0 0 .9 1.5h17a1 1 0 0 0 .9-1.5L13.7 4.3a1 1 0 0 0-1.8 0Z',
        'lock' => 'M7 11V8a5 5 0 0 1 10 0v3M6 11h12a1 1 0 0 1 1 1v8a1 1 0 0 1-1 1H6a1 1 0 0 1-1-1v-8a1 1 0 0 1 1-1Z',
        'mail' => 'M4 6h16a1 1 0 0 1 1 1v10a1 1 0 0 1-1 1H4a1 1 0 0 1-1-1V7a1 1 0 0 1 1-1Zm0 0 8 6 8-6',
        'phone' => 'M5 4h4l2 5-2.5 1.5a12 12 0 0 0 5 5L15 13l5 2v4a1 1 0 0 1-1 1A16 16 0 0 1 4 5a1 1 0 0 1 1-1Z',
        'pin' => 'M12 21s7-5.5 7-11a7 7 0 1 0-14 0c0 5.5 7 11 7 11Zm0-8.5a2.5 2.5 0 1 0 0-5 2.5 2.5 0 0 0 0 5Z',
        'star' => 'M12 3.5l2.6 5.4 5.9.8-4.3 4.1 1 5.9L12 16.9 6.8 19.7l1-5.9L3.5 9.7l5.9-.8L12 3.5Z',
        'grid' => 'M4 4h7v7H4V4Zm9 0h7v7h-7V4ZM4 13h7v7H4v-7Zm9 0h7v7h-7v-7Z',
        'list' => 'M8 6h13M8 12h13M8 18h13M3.5 6h.01M3.5 12h.01M3.5 18h.01',
        'logout' => 'M9 5H6a1 1 0 0 0-1 1v12a1 1 0 0 0 1 1h3M14 12H3m0 0 4-4m-4 4 4 4',
        'history' => 'M12 21a9 9 0 1 0-9-9m9 9a9 9 0 0 0 9-9m-9 9V9m0 0 4 4m-4-4-4 4',
        'chart' => 'M4 20V10m6 10V4m6 16v-7m4 7H2',
        'settings' => 'M12 15.5a3.5 3.5 0 1 0 0-7 3.5 3.5 0 0 0 0 7Zm8-3.5-.2 1.8 1.6 1.3-1.5 2.6-2-.6-1.4 1-.4 2h-3l-.4-2-1.4-1-2 .6-1.5-2.6L6.2 13.8 6 12l.2-1.8L4.6 8.9l1.5-2.6 2 .6 1.4-1 .4-2h3l.4 2 1.4 1 2-.6 1.5 2.6-1.6 1.3.2 1.8Z',
    ];

    $path = $paths[$name] ?? $paths['info'];
@endphp

<svg
    {{ $attributes->merge(['class' => "$sizeClass $class"]) }}
    viewBox="0 0 24 24"
    fill="none"
    stroke="currentColor"
    stroke-width="1.75"
    stroke-linecap="round"
    stroke-linejoin="round"
    aria-hidden="true"
>
    <path d="{{ $path }}"/>
</svg>
