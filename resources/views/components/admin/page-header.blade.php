@props([
    'title',
    'subtitle' => null,
])

{{-- Page title row with optional actions slot (buttons, filters). --}}
<div {{ $attributes->merge(['class' => 'flex flex-col sm:flex-row sm:items-end justify-between gap-4']) }}>
    <div class="min-w-0">
        <h2 class="text-2xl font-black tracking-tight text-ink">{{ $title }}</h2>
        @if($subtitle)
            <p class="text-sm text-ink-muted mt-1.5 max-w-3xl leading-relaxed">{{ $subtitle }}</p>
        @endif
    </div>

    @isset($actions)
        <div class="flex flex-wrap items-center gap-2 shrink-0">
            {{ $actions }}
        </div>
    @endisset
</div>
