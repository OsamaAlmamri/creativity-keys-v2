@props([
    'icon',
    'label',                 // required: used for aria-label and tooltip
    'variant' => 'secondary', // secondary, danger, success, primary
    'href' => null,
    'type' => 'button',
])

@php
    $variantClasses = match($variant) {
        'danger' => 'text-red-500 hover:bg-red-500 hover:text-white',
        'success' => 'text-emerald-500 hover:bg-emerald-500 hover:text-white',
        'primary' => 'text-amber-500 hover:bg-amber-500 hover:text-white',
        default => 'text-ink-muted hover:bg-surface-hover hover:text-ink',
    };

    $classes = "inline-flex items-center justify-center w-8 h-8 rounded-lg border border-line transition-colors {$variantClasses}";
@endphp

@if($href)
    <a href="{{ $href }}" aria-label="{{ $label }}" title="{{ $label }}" {{ $attributes->merge(['class' => $classes]) }}>
        <x-admin.icon :name="$icon" />
    </a>
@else
    <button type="{{ $type }}" aria-label="{{ $label }}" title="{{ $label }}" {{ $attributes->merge(['class' => $classes]) }}>
        <x-admin.icon :name="$icon" />
    </button>
@endif
