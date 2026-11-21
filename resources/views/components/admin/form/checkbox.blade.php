@props([
    'name',
    'label',
    'checked' => false,
    'value' => '1',
    'id' => null,
    'bag' => 'default',
])

@php
    $id ??= ($bag === 'default' ? '' : $bag.'-').'field-'.str_replace(['.', '_', '[', ']'], '-', $name);
    $isChecked = old('_bag', 'default') === $bag && old('_token') !== null ? (bool) old($name) : (bool) $checked;
@endphp

{{-- Simple labelled checkbox (works with x-model / :checked for modal forms). --}}
<label for="{{ $id }}" class="inline-flex items-center gap-2.5 cursor-pointer select-none">
    <input type="checkbox" id="{{ $id }}" name="{{ $name }}" value="{{ $value }}" @checked($isChecked)
        {{ $attributes->class('w-5 h-5 rounded border-line-strong bg-surface-raised text-emerald-500 focus:ring-emerald-400') }}>
    <span class="text-xs font-bold text-ink/85">{{ $label }}</span>
</label>
