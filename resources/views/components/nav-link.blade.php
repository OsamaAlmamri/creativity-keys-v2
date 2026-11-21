@props([
    'href' => '#',
    'active' => false,
    'variant' => 'desktop', // desktop, mobile, footer
    'highlight' => false,
])

@php
    $baseClasses = match($variant) {
        'mobile' => 'block px-3.5 py-2.5 rounded-xl text-sm font-bold transition-all ' . (
            $active
                ? 'bg-amber-500/15 text-accent border border-amber-500/30 font-black'
                : ($highlight ? 'text-accent hover:bg-surface-hover/80 hover:text-amber-300' : 'text-ink/85 hover:bg-surface-hover hover:text-ink')
        ),
        'footer' => 'text-sm text-ink-muted hover:text-accent transition-colors inline-block',
        default => 'text-sm font-semibold transition-colors duration-200 ' . (
            $active
                ? 'text-accent font-bold'
                : ($highlight ? 'text-accent font-bold' : 'text-ink hover:text-accent')
        ),
    };
@endphp

<a href="{{ $href }}" {{ $attributes->merge(['class' => $baseClasses]) }}>
    {{ $slot }}
</a>
