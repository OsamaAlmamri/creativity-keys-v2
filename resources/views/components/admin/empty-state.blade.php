@props([
    'icon' => 'inbox',
    'title',
    'description' => null,
])

<div {{ $attributes->merge(['class' => 'py-14 px-6 text-center flex flex-col items-center gap-3']) }}>
    <div class="w-14 h-14 rounded-2xl bg-surface-hover border border-line text-ink-muted flex items-center justify-center">
        <x-admin.icon :name="$icon" class="w-7 h-7" />
    </div>
    <div class="space-y-1">
        <p class="text-sm font-bold text-ink">{{ $title }}</p>
        @if($description)
            <p class="text-xs text-ink-muted max-w-sm mx-auto leading-relaxed">{{ $description }}</p>
        @endif
    </div>
    @if(! $slot->isEmpty())
        <div class="pt-2">{{ $slot }}</div>
    @endif
</div>
