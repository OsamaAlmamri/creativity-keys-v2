@props([
    'src',
    'alt' => '',
    'size' => 44,
])

{{-- The configured logo. A local PNG/JPG with a same-named .webp beside it is served as WebP where supported. --}}
@php
    $webp = null;

    if (is_string($src) && str_starts_with($src, '/') && preg_match('/\.(png|jpe?g)$/i', $src)) {
        $candidate = preg_replace('/\.(png|jpe?g)$/i', '.webp', $src);
        $webp = is_file(public_path(ltrim($candidate, '/'))) ? $candidate : null;
    }
@endphp

@if($webp)
    <picture>
        <source srcset="{{ $webp }}" type="image/webp">
        <img src="{{ $src }}" alt="{{ $alt }}" width="{{ $size }}" height="{{ $size }}" {{ $attributes }}>
    </picture>
@else
    <img src="{{ $src }}" alt="{{ $alt }}" width="{{ $size }}" height="{{ $size }}" {{ $attributes }}>
@endif
