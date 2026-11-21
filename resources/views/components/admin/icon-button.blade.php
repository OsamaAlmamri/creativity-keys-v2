@props([
    'icon',
    'label',                 // required: used for aria-label and tooltip
    'variant' => 'secondary', // secondary, danger, success, primary
    'href' => null,
    'type' => 'button',
])

@php
    $variantClasses = match($variant) {
        'danger' => 'bg-red-500/10 hover:bg-red-500 text-red-400 hover:text-white',
        'success' => 'bg-emerald-500/10 hover:bg-emerald-500 text-emerald-400 hover:text-white',
        'primary' => 'bg-amber-500/10 hover:bg-amber-500 text-amber-400 hover:text-white',
        default => 'bg-slate-800 hover:bg-slate-700 text-slate-300 hover:text-white',
    };

    $classes = "inline-flex items-center justify-center p-2 rounded-lg transition-colors {$variantClasses}";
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
