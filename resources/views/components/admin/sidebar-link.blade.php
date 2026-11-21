@props([
    'href' => '#',
    'active' => false,
    'icon' => 'info',
    'badge' => null,
    'title' => null,
])

<a href="{{ $href }}" title="{{ $title ?? trim(strip_tags($slot)) }}" @if($active) aria-current="page" @endif
    {{ $attributes->class([
        'group relative flex items-center gap-3 h-10 px-3 rounded-xl text-[13px] font-semibold transition-colors',
        'bg-amber-500/10 text-ink' => $active,
        'text-ink-muted hover:bg-surface-hover hover:text-ink' => ! $active,
    ]) }}>
    @if($active)
        <span class="absolute inset-y-2 -start-3 w-1 rounded-e-full bg-amber-500" aria-hidden="true"></span>
    @endif

    <x-admin.icon :name="$icon" @class([
        'w-[18px] h-[18px] shrink-0 transition-colors',
        'text-amber-500' => $active,
        'text-ink-subtle group-hover:text-ink-muted' => ! $active,
    ]) />

    <span class="sidebar-text truncate">{{ $slot }}</span>

    @if(! is_null($badge) && $badge > 0)
        <span class="sidebar-badge ms-auto min-w-5 h-5 px-1.5 rounded-full bg-red-500 text-white text-[11px] font-bold flex items-center justify-center"
            aria-label="{{ $badge }} جديدة">{{ $badge > 99 ? '99+' : $badge }}</span>
    @endif
</a>
