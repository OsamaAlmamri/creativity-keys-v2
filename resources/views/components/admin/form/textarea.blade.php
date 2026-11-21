@props([
    'name',
    'label' => null,
    'value' => null,
    'id' => null,
    'hint' => null,
    'required' => false,
    'bag' => 'default', // error bag; forms using a non-default bag post a hidden _bag field
    'counter' => null,
    'rows' => 4,
])

@php
    $key = trim(str_replace(['[]', '[', ']'], ['', '.', ''], $name), '.');
    $id ??= ($bag === 'default' ? '' : $bag.'-').'field-'.str_replace(['.', '_'], '-', $key);
    $error = $errors->getBag($bag)->first($key);
    $useOld = old('_bag', 'default') === $bag;
    $describedBy = $error ? "{$id}-error" : ($hint ? "{$id}-hint" : null);
@endphp

<x-admin.form.field :id="$id" :label="$label" :required="$required" :error="$error" :hint="$hint" :counter="$counter">
    <textarea id="{{ $id }}" name="{{ $name }}" rows="{{ $rows }}"
        @required($required)
        @if($error) aria-invalid="true" @endif
        @if($describedBy) aria-describedby="{{ $describedBy }}" @endif
        {{ $attributes->class([
            'w-full bg-surface-raised border rounded-xl px-4 py-2.5 text-ink text-sm placeholder:text-ink-subtle leading-relaxed focus:outline-none focus:ring-2 transition-colors',
            'border-red-500/60 focus:border-red-500 focus:ring-red-500/25' => $error,
            'border-line-strong focus:border-amber-500 focus:ring-amber-500/25' => ! $error,
        ]) }}>{{ $useOld ? old($key, $value) : $value }}</textarea>
</x-admin.form.field>
