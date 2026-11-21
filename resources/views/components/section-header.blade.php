@props([
    'kicker' => null,
    'icon' => null,
    'title',
    'description' => null,
    // Put the description (or the "aside" slot) beside the title on wide screens.
    'split' => false,
    'centered' => false,
])

{{-- One heading style for every public section: badge kicker, heading, optional description. --}}
<div {{ $attributes->class([
    'flex flex-col gap-6 md:flex-row md:items-end md:justify-between' => $split,
    'text-center mx-auto max-w-3xl' => $centered,
]) }}>
    <div @class(['space-y-4', 'max-w-3xl' => ! $centered])>
        @if($kicker)
            <p class="section-badge">
                @if($icon)
                    <x-icon :name="$icon" class="w-4 h-4" />
                @endif
                <span>{{ $kicker }}</span>
            </p>
        @endif

        <h2 class="text-3xl sm:text-5xl font-extrabold leading-tight text-slate-900 dark:text-white">
            {{ $title }}
        </h2>

        @if($description && (! $split || isset($aside)))
            <p @class(['text-base sm:text-lg leading-relaxed text-slate-600 dark:text-slate-400', 'mx-auto max-w-2xl' => $centered])>
                {{ $description }}
            </p>
        @endif
    </div>

    @if($split)
        @isset($aside)
            {{ $aside }}
        @elseif($description)
            <p class="max-w-md text-base leading-relaxed text-slate-600 dark:text-slate-400">
                {{ $description }}
            </p>
        @endisset
    @endif
</div>
