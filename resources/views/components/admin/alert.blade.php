@props([
    'variant' => 'info', // info, success, warning, danger
])

@php
    [$classes, $icon] = match($variant) {
        'success' => ['bg-emerald-500/10 border-emerald-500/30 text-emerald-300', 'check-circle'],
        'warning' => ['bg-amber-500/10 border-amber-500/30 text-amber-300', 'alert'],
        'danger' => ['bg-red-500/10 border-red-500/30 text-red-300', 'alert'],
        default => ['bg-blue-500/10 border-blue-500/30 text-blue-300', 'info'],
    };
@endphp

<div role="{{ $variant === 'danger' ? 'alert' : 'status' }}" {{ $attributes->merge(['class' => "p-4 rounded-2xl border text-xs sm:text-sm flex items-start gap-3 {$classes}"]) }}>
    <x-admin.icon :name="$icon" class="w-5 h-5 shrink-0 mt-0.5" />
    <div class="flex-1 min-w-0 leading-relaxed">{{ $slot }}</div>
</div>
