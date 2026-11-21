@props([
    'href' => '#',
    // The link is the current page (aria-current="page").
    'active' => false,
    // Home page section id the scrollspy highlights while it's on screen (resources/js/public/scrollspy.js).
    'section' => null,
    'variant' => 'desktop', // desktop, mobile, footer
])

@php
    $classes = match($variant) {
        'mobile' => 'block rounded-xl px-3.5 py-3 text-sm font-bold text-ink/85 transition-colors hover:bg-surface-hover hover:text-ink data-active:bg-amber-500/10 data-active:text-accent aria-[current=page]:bg-amber-500/10 aria-[current=page]:text-accent',
        'footer' => 'text-sm text-ink-muted transition-colors hover:text-accent aria-[current=page]:text-accent',
        default => 'relative py-2 text-sm font-semibold text-ink/85 transition-colors hover:text-accent data-active:text-accent aria-[current=page]:text-accent',
    };
@endphp

<a href="{{ $href }}"
    @if($active) aria-current="page" @endif
    @if($section) data-section-link="{{ $section }}" @endif
    {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>
