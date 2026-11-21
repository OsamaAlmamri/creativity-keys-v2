@props([
    'value' => null,   // row id; omit for the "select all" header checkbox
    'label' => 'تحديد',
])

@if(is_null($value))
    <input type="checkbox" aria-label="تحديد الكل" x-on:change="toggleAll()" :checked="allSelected" x-effect="$el.indeterminate = someSelected"
        {{ $attributes->class('w-4 h-4 rounded border-line-strong bg-surface-raised text-amber-500 focus:ring-amber-400 cursor-pointer') }}>
@else
    <input type="checkbox" value="{{ $value }}" x-model="selected" aria-label="{{ $label }}"
        {{ $attributes->class('w-4 h-4 rounded border-line-strong bg-surface-raised text-amber-500 focus:ring-amber-400 cursor-pointer') }}>
@endif
