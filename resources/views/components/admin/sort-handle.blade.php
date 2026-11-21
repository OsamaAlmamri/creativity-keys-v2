@props(['label' => 'اسحب لإعادة الترتيب'])

<button type="button" x-sort:handle aria-label="{{ $label }}" title="{{ $label }}"
    {{ $attributes->class('inline-flex items-center justify-center p-1.5 rounded-lg text-ink-subtle hover:text-ink hover:bg-surface-hover cursor-grab active:cursor-grabbing') }}>
    <x-admin.icon name="grip" />
</button>
