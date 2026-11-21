@props([
    'title',
    'subtitle' => null,
])

{{-- Page title row with optional actions slot (buttons, filters). --}}
<div {{ $attributes->merge(['class' => 'flex flex-col sm:flex-row sm:items-center justify-between gap-4']) }}>
    <div class="min-w-0">
        <h2 class="text-xl font-black text-white">{{ $title }}</h2>
        @if($subtitle)
            <p class="text-xs text-slate-400 mt-1">{{ $subtitle }}</p>
        @endif
    </div>

    @isset($actions)
        <div class="flex flex-wrap items-center gap-2 shrink-0">
            {{ $actions }}
        </div>
    @endisset
</div>
