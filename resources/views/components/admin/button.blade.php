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
        'secondary' => 'bg-slate-800 hover:bg-slate-700 text-white border border-slate-700',
        'danger' => 'bg-red-500/10 hover:bg-red-500 text-red-400 hover:text-white border border-red-500/30',
        'success' => 'bg-emerald-600 hover:bg-emerald-500 text-white',
        'ghost' => 'text-slate-300 hover:text-white hover:bg-slate-800',
        default => 'bg-amber-500 hover:bg-amber-400 text-white shadow-md shadow-amber-500/20',
    };

    $sizeClasses = match($size) {
        'sm' => 'px-3 py-1.5 text-xs rounded-lg',
        default => 'px-4 py-2.5 text-xs sm:text-sm rounded-xl',
    };

    $classes = "inline-flex items-center justify-center gap-2 font-bold transition-colors disabled:opacity-60 disabled:cursor-not-allowed {$sizeClasses} {$variantClasses}";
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
