@props([
    'name',
    'label' => null,
    'type' => 'text',
    'value' => null,
    'id' => null,
    'hint' => null,
    'required' => false,
    'bag' => 'default', // error bag; forms using a non-default bag post a hidden _bag field
    'counter' => null,
])

@php
    $key = trim(str_replace(['[]', '[', ']'], ['', '.', ''], $name), '.');
    $id ??= ($bag === 'default' ? '' : $bag.'-').'field-'.str_replace(['.', '_'], '-', $key);
    $error = $errors->getBag($bag)->first($key);
    $useOld = old('_bag', 'default') === $bag;
    $current = $type === 'password' ? null : ($useOld ? old($key, $value) : $value);
    $describedBy = $error ? "{$id}-error" : ($hint ? "{$id}-hint" : null);
@endphp

<x-admin.form.field :id="$id" :label="$label" :required="$required" :error="$error" :hint="$hint" :counter="$counter">
    <input type="{{ $type }}" id="{{ $id }}" name="{{ $name }}"
        @if(! is_null($current)) value="{{ $current }}" @endif
        @required($required)
        @if($error) aria-invalid="true" @endif
        @if($describedBy) aria-describedby="{{ $describedBy }}" @endif
        {{ $attributes->class([
            'w-full bg-surface-raised border rounded-xl px-4 py-2.5 text-ink text-sm placeholder:text-ink-subtle focus:outline-none focus:ring-2 focus:ring-offset-0 transition-colors',
            'border-red-500/60 focus:border-red-500 focus:ring-red-500/25' => $error,
            'border-line-strong focus:border-amber-500 focus:ring-amber-500/25' => ! $error,
        ]) }}>
</x-admin.form.field>
