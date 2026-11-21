@props([
    'href',
    'active' => false,
    'variant' => 'amber', // amber, emerald, red
])

@php
    $activeClasses = match($variant) {
        'emerald' => 'bg-emerald-500 text-white',
        'red' => 'bg-red-500 text-white',
        default => 'bg-amber-500 text-white',
    };
@endphp

<a href="{{ $href }}" @if($active) aria-current="page" @endif
    {{ $attributes->class([
        'px-3.5 py-2 rounded-xl text-xs font-bold transition-colors whitespace-nowrap',
        $activeClasses => $active,
        'bg-surface text-ink-muted border border-line hover:bg-surface-hover hover:text-ink' => ! $active,
    ]) }}>
    {{ $slot }}
</a>
