@props([
    'label',              // accessible name of the trigger
    'width' => 'w-72',
    'align' => 'end',     // end | start
])

{{-- Small popover menu: trigger slot + panel. Closes on outside click, ESC and Tab-away. --}}
<div class="relative" x-data="{ open: false }" x-on:keydown.escape.window="if (open) { open = false; $refs.trigger.focus() }"
    x-on:click.outside="open = false" x-on:focusout="if (! $el.contains($event.relatedTarget)) open = false">
    <button type="button" x-ref="trigger" x-on:click="open = ! open" :aria-expanded="open.toString()" aria-haspopup="true"
        aria-label="{{ $label }}" title="{{ $label }}"
        {{ $attributes->merge(['class' => 'relative inline-flex items-center justify-center h-9 min-w-9 rounded-xl border border-line bg-surface text-ink-muted hover:text-ink hover:bg-surface-hover transition-colors']) }}>
        {{ $trigger }}
    </button>

    <div x-show="open" x-cloak
        x-transition:enter="transition ease-out duration-150" x-transition:enter-start="opacity-0 -translate-y-1" x-transition:enter-end="opacity-100 translate-y-0"
        x-transition:leave="transition ease-in duration-100" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
        class="absolute top-full mt-2 {{ $align === 'start' ? 'start-0' : 'end-0' }} {{ $width }} z-50 rounded-2xl bg-surface border border-line shadow-(--admin-shadow-pop) overflow-hidden">
        {{ $slot }}
    </div>
</div>
