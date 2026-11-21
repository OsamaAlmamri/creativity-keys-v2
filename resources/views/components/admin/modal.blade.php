@props([
    'name',
    'title' => '',
    'description' => null,
    'maxWidth' => 'lg', // md, lg, xl, 2xl
    'openOnLoad' => false,
    'payload' => [],
])

{{--
    Accessible modal dialog.
    Open:  $dispatch('open-modal', { name: 'my-modal', payload: {...} })
    Close: $dispatch('close-modal', 'my-modal') or ESC / outside click.
    Inside the slot, `payload` holds the data passed when opening (e.g. the item being edited).
--}}
@php
    $width = match($maxWidth) {
        'md' => 'max-w-md',
        'xl' => 'max-w-xl',
        '2xl' => 'max-w-2xl',
        default => 'max-w-lg',
    };
    $titleId = 'modal-'.$name.'-title';
@endphp

<div x-data="modal({ name: @js($name), openOnLoad: @js((bool) $openOnLoad), payload: @js($payload ?: new \stdClass) })"
    x-on:open-modal.window="handleOpen($event.detail)"
    x-on:close-modal.window="handleClose($event.detail)"
    x-on:keydown.escape.window="open && hide()"
    x-show="open" x-cloak
    class="fixed inset-0 z-50"
    role="dialog" aria-modal="true" aria-labelledby="{{ $titleId }}">

    <div class="absolute inset-0 bg-surface-raised/80 backdrop-blur-sm pointer-events-none" aria-hidden="true"
        x-show="open" x-transition.opacity></div>

    <div class="relative h-full w-full overflow-y-auto flex items-center justify-center p-4" x-on:click.self="hide()">
        <div x-show="open" x-trap.noscroll.inert="open"
            x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100"
            x-transition:leave="transition ease-in duration-150" x-transition:leave-start="opacity-100 scale-100" x-transition:leave-end="opacity-0 scale-95"
            {{ $attributes->merge(['class' => "relative w-full {$width} bg-surface border border-line rounded-3xl p-6 sm:p-8 shadow-(--admin-shadow-pop) space-y-6"]) }}>

            <div class="flex items-start justify-between gap-4">
                <div class="min-w-0">
                    <h3 id="{{ $titleId }}" class="text-lg font-black text-ink">
                        @isset($heading){{ $heading }}@else{{ $title }}@endisset
                    </h3>
                    @if($description)
                        <p class="text-xs text-ink-muted mt-1">{{ $description }}</p>
                    @endif
                </div>
                <x-admin.icon-button icon="close" label="إغلاق النافذة" x-on:click="hide()" />
            </div>

            {{ $slot }}
        </div>
    </div>
</div>
