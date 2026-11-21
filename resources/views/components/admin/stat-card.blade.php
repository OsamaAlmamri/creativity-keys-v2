@props([
    'label',
    'value',
    'icon',
    'href' => null,
    'note' => null,
    'trend' => null,        // integer % change vs previous period, or null
    'trendLabel' => 'عن الفترة السابقة',
    'tone' => 'amber',      // amber | emerald | blue | rose
])

@php
    $chip = match($tone) {
        'emerald' => 'bg-emerald-500/10 text-emerald-500',
        'blue' => 'bg-blue-500/10 text-blue-500',
        'rose' => 'bg-rose-500/10 text-rose-500',
        default => 'bg-amber-500/10 text-amber-500',
    };
    $tag = $href ? 'a' : 'div';
@endphp

<{{ $tag }} @if($href) href="{{ $href }}" @endif
    {{ $attributes->merge(['class' => 'admin-surface group rounded-2xl p-5 flex flex-col gap-4 transition-colors'.($href ? ' hover:border-line-strong' : '')]) }}>
    <div class="flex items-center justify-between gap-3">
        <span class="text-xs font-bold text-ink-muted">{{ $label }}</span>
        <span class="w-9 h-9 rounded-xl flex items-center justify-center {{ $chip }}">
            <x-admin.icon :name="$icon" class="w-[18px] h-[18px]" />
        </span>
    </div>

    <div class="text-3xl font-black text-ink font-mono tracking-tight">{{ $value }}</div>

    <div class="flex flex-wrap items-center gap-x-2 gap-y-1 text-xs">
        @if(! is_null($trend))
            <span @class([
                'inline-flex items-center gap-1 font-bold',
                'text-emerald-500' => $trend > 0,
                'text-rose-500' => $trend < 0,
                'text-ink-muted' => $trend === 0,
            ])>
                <span aria-hidden="true">{{ $trend > 0 ? '▲' : ($trend < 0 ? '▼' : '•') }}</span>
                <span>{{ $trend > 0 ? 'زيادة' : ($trend < 0 ? 'انخفاض' : 'ثبات') }} {{ abs($trend) }}%</span>
            </span>
            <span class="text-ink-subtle">{{ $trendLabel }}</span>
        @elseif($note)
            <span class="text-ink-muted">{{ $note }}</span>
        @endif
    </div>
</{{ $tag }}>
