@props([
    'variant' => 'primary', // primary, secondary, danger, success, ghost
    'size' => 'md',         // sm, md
    'href' => null,
    'icon' => null,
    'type' => 'submit',
    'loadingText' => null,
])

@php
    $variantClasses = match($variant) {
        'secondary' => 'bg-surface text-ink border border-line-strong hover:bg-surface-hover shadow-sm',
        'danger' => 'bg-red-500/10 hover:bg-red-500 text-red-500 hover:text-white border border-red-500/30',
        'success' => 'bg-emerald-600 hover:bg-emerald-500 text-white shadow-sm',
        'ghost' => 'text-ink-muted hover:text-ink hover:bg-surface-hover',
        default => 'bg-amber-500 hover:bg-amber-600 text-white shadow-sm shadow-amber-500/25',
    };

    $sizeClasses = match($size) {
        'sm' => 'h-8 px-3 text-xs rounded-lg',
        default => 'h-10 px-4 text-sm rounded-xl',
    };

    $classes = "inline-flex items-center justify-center gap-2 font-bold whitespace-nowrap transition-colors disabled:opacity-60 disabled:cursor-not-allowed {$sizeClasses} {$variantClasses}";
@endphp

@if($href)
    <a href="{{ $href }}" {{ $attributes->merge(['class' => $classes]) }}>
        @if($icon)<x-admin.icon :name="$icon" />@endif
        {{ $slot }}
    </a>
@else
    <button type="{{ $type }}" @if($loadingText) data-loading-text="{{ $loadingText }}" @endif {{ $attributes->merge(['class' => $classes]) }}>
        @if($icon)<x-admin.icon :name="$icon" />@endif
        {{ $slot }}
    </button>
@endif
