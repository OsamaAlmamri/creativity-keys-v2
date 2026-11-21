@props(['label' => 'اسحب لإعادة الترتيب'])

<button type="button" x-sort:handle aria-label="{{ $label }}" title="{{ $label }}"
    {{ $attributes->class('inline-flex items-center justify-center p-1.5 rounded-lg text-slate-400 hover:text-white hover:bg-slate-800 cursor-grab active:cursor-grabbing') }}>
    <x-admin.icon name="grip" />
</button>
