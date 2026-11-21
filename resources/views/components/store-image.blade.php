@props([
    'src',
    'alt' => '',
    // Rendered width hint for the browser's srcset choice.
    'sizes' => '100vw',
    'width' => null,
    'height' => null,
    'loading' => 'lazy',
    'priority' => false,
])

{{--
    Responsive photo for the /images/store/800_*.jpg set: serves the 400w/800w WebP (and JPG fallback)
    variants that exist next to it. Any other image renders as a plain <img>.
--}}
@php
    $variants = null;

    if (is_string($src) && preg_match('#^(/images/store/)800_(.+)\.(jpe?g|png)$#i', $src, $m)) {
        $file = fn (string $size, string $ext) => "{$m[1]}{$size}_{$m[2]}.{$ext}";
        $exists = fn (string $path) => is_file(public_path(ltrim($path, '/')));

        $webp = array_filter(['400w' => $file('400', 'webp'), '800w' => $file('800', 'webp')], $exists);
        $jpg = array_filter(['400w' => $file('400', $m[3]), '800w' => $src], $exists);

        $srcset = fn (array $set) => collect($set)->map(fn ($path, $w) => asset($path).' '.$w)->implode(', ');
        $variants = ['webp' => $webp ? $srcset($webp) : null, 'jpg' => count($jpg) > 1 ? $srcset($jpg) : null];
    }

    $imgAttributes = $attributes->merge(array_filter([
        'width' => $width,
        'height' => $height,
        'loading' => $priority ? null : $loading,
        'fetchpriority' => $priority ? 'high' : null,
        'decoding' => $priority ? null : 'async',
    ]));
@endphp

@if($variants && ($variants['webp'] || $variants['jpg']))
    <picture>
        @if($variants['webp'])
            <source type="image/webp" srcset="{{ $variants['webp'] }}" sizes="{{ $sizes }}">
        @endif
        <img src="{{ asset($src) }}" @if($variants['jpg']) srcset="{{ $variants['jpg'] }}" sizes="{{ $sizes }}" @endif alt="{{ $alt }}" {{ $imgAttributes }}>
    </picture>
@else
    <img src="{{ $src }}" alt="{{ $alt }}" {{ $imgAttributes }}>
@endif
