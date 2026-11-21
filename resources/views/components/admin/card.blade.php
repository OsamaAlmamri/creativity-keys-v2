@props([
    'title' => null,
    'description' => null,
    'padding' => true,
])

{{-- Standard admin surface. Use :padding="false" for full-bleed tables. --}}
<section {{ $attributes->merge(['class' => 'admin-surface rounded-3xl overflow-hidden']) }}>
    @if($title || isset($actions))
        <header class="flex flex-wrap items-center justify-between gap-3 {{ $padding ? 'px-6 sm:px-7 pt-6' : 'px-6 py-5 border-b border-line' }}">
            <div class="min-w-0">
                @if($title)
                    <h3 class="text-[15px] font-bold text-ink">{{ $title }}</h3>
                @endif
                @if($description)
                    <p class="text-xs text-ink-muted mt-1">{{ $description }}</p>
                @endif
            </div>
            @isset($actions)
                <div class="flex flex-wrap items-center gap-2">{{ $actions }}</div>
            @endisset
        </header>
    @endif

    <div @class(['p-6 sm:p-7 space-y-6' => $padding, 'pt-4' => $padding && $title])>
        {{ $slot }}
    </div>
</section>
