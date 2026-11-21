@props([
    'days',              // list of ['date' => Y-m-d, 'label' => string, 'count' => int], oldest first
    'unit' => 'رسالة',
    'title',
])

@php
    $days = collect($days)->values();
    $count = max($days->count(), 1);
    $width = 600;
    $height = 120;
    $top = 8;
    $slot = $width / $count;
    $gap = 2;
    $barWidth = max($slot - $gap, 1);
    $max = max((int) $days->max('count'), 1);
    $total = (int) $days->sum('count');

    // RTL: time flows right-to-left, so the oldest day sits at the right edge.
    $bars = $days->map(function (array $day, int $index) use ($width, $height, $top, $slot, $gap, $barWidth, $max) {
        $x = $width - ($index + 1) * $slot + $gap / 2;
        $barHeight = $day['count'] > 0 ? max(($day['count'] / $max) * ($height - $top), 2) : 0;
        $y = $height - $barHeight;
        $r = min(4, $barWidth / 2, $barHeight);

        // Rounded data-end on top, square on the baseline.
        $path = $barHeight > 0
            ? sprintf('M%1$.2f,%3$.2f L%1$.2f,%4$.2f Q%1$.2f,%2$.2f %5$.2f,%2$.2f L%6$.2f,%2$.2f Q%7$.2f,%2$.2f %7$.2f,%4$.2f L%7$.2f,%3$.2f Z',
                $x, $y, $height, $y + $r, $x + $r, $x + $barWidth - $r, $x + $barWidth)
            : null;

        return $day + [
            'path' => $path,
            'hitX' => $width - ($index + 1) * $slot,
            'center' => 100 * ($width - ($index + 0.5) * $slot) / $width,
        ];
    });
@endphp

<figure {{ $attributes->merge(['class' => 'space-y-3']) }} x-data="{ active: null }">
    <figcaption class="flex flex-wrap items-baseline justify-between gap-2">
        <span class="text-sm font-bold text-white">{{ $title }}</span>
        <span class="text-xs text-slate-400">الإجمالي: <strong class="text-white font-mono">{{ $total }}</strong> {{ $unit }}</span>
    </figcaption>

    <div class="relative" x-on:mouseleave="active = null">
        <span class="absolute top-0 end-0 text-xs text-slate-400 font-mono" aria-hidden="true">{{ $max }}</span>

        <svg viewBox="0 0 {{ $width }} {{ $height }}" preserveAspectRatio="none" class="w-full h-32 overflow-visible" aria-hidden="true" focusable="false">
            <line x1="0" y1="{{ $top }}" x2="{{ $width }}" y2="{{ $top }}" class="stroke-slate-800" stroke-width="1" stroke-dasharray="4 4" vector-effect="non-scaling-stroke" />
            @foreach($bars as $index => $bar)
                @if($bar['path'])
                    <path d="{{ $bar['path'] }}" class="fill-amber-500 transition-opacity"
                        :class="active !== null && active !== {{ $index }} ? 'opacity-40' : 'opacity-100'" />
                @endif
                <rect x="{{ $bar['hitX'] }}" y="0" width="{{ $slot }}" height="{{ $height }}" fill="transparent"
                    x-on:mouseenter="active = {{ $index }}" />
            @endforeach
            <line x1="0" y1="{{ $height }}" x2="{{ $width }}" y2="{{ $height }}" class="stroke-slate-700" stroke-width="1" vector-effect="non-scaling-stroke" />
        </svg>

        @foreach($bars as $index => $bar)
            <div x-show="active === {{ $index }}" x-cloak
                @class([
                    'pointer-events-none absolute -top-2 -translate-y-full z-10 whitespace-nowrap rounded-lg bg-slate-950 border border-slate-700 px-2.5 py-1.5 text-xs shadow-xl',
                    // Keep edge tooltips inside the chart instead of centring them on the bar.
                    'translate-x-0' => $bar['center'] < 12,
                    '-translate-x-full' => $bar['center'] > 88,
                    '-translate-x-1/2' => $bar['center'] >= 12 && $bar['center'] <= 88,
                ])
                style="left: {{ number_format($bar['center'], 3, '.', '') }}%">
                <span class="block text-slate-400">{{ $bar['label'] }}</span>
                <span class="block font-bold text-white"><span class="font-mono">{{ $bar['count'] }}</span> {{ $unit }}</span>
            </div>
        @endforeach
    </div>

    <div class="flex justify-between text-xs text-slate-400" aria-hidden="true">
        <span>{{ $days->first()['label'] ?? '' }}</span>
        <span>{{ $days->last()['label'] ?? '' }}</span>
    </div>

    <details class="text-xs text-slate-400">
        <summary class="cursor-pointer hover:text-white">عرض البيانات كجدول</summary>
        <table class="mt-2 w-full max-w-xs text-start">
            <thead><tr><th scope="col" class="py-1 text-start">اليوم</th><th scope="col" class="py-1 text-start">العدد</th></tr></thead>
            <tbody>
                @foreach($days->reverse() as $day)
                    <tr class="border-t border-slate-800"><td class="py-1">{{ $day['label'] }}</td><td class="py-1 font-mono text-white">{{ $day['count'] }}</td></tr>
                @endforeach
            </tbody>
        </table>
    </details>
</figure>
