@props(['variant' => 'default'])

@php
    [$src, $width, $height] = match ($variant) {
        'white' => ['assets/logo-white-text.png', 560, 62],
        default => ['assets/logo-simbol-stroke.png', 686, 687],
    };
@endphp

<img src="{{ asset($src) }}" alt="{{ __('site.company_name') }} logo" width="{{ $width }}" height="{{ $height }}" decoding="async" {{ $attributes->merge(['class' => '']) }}>
