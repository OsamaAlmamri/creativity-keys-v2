@props([
    'title' => null,
    'description' => null,
    'padding' => true,
])

{{-- Standard admin surface. Use :padding="false" for full-bleed tables. --}}
<section {{ $attributes->merge(['class' => 'bg-slate-900 border border-slate-800 rounded-3xl shadow-xl overflow-hidden']) }}>
    @if($title || isset($actions))
        <header class="flex flex-wrap items-center justify-between gap-3 {{ $padding ? 'px-6 sm:px-8 pt-6 sm:pt-8' : 'p-6 border-b border-slate-800' }}">
            <div class="min-w-0">
                @if($title)
                    <h3 class="text-base font-bold text-white">{{ $title }}</h3>
                @endif
                @if($description)
                    <p class="text-xs text-slate-400 mt-0.5">{{ $description }}</p>
                @endif
            </div>
            @isset($actions)
                <div class="flex flex-wrap items-center gap-2">{{ $actions }}</div>
            @endisset
        </header>
    @endif

    <div @class(['p-6 sm:p-8 space-y-6' => $padding, 'pt-4 sm:pt-5' => $padding && $title])>
        {{ $slot }}
    </div>
</section>
