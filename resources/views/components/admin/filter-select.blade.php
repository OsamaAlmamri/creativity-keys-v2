@props([
    'name',
    'label',
    'options' => [],   // [value => label]
    'placeholder' => 'الكل',
])

@php($id = 'filter-'.str_replace('_', '-', $name))

<div class="flex items-center gap-2">
    <label for="{{ $id }}" class="text-xs font-bold text-ink-muted whitespace-nowrap">{{ $label }}</label>
    <select id="{{ $id }}" name="{{ $name }}" x-data x-on:change="$el.form.requestSubmit()"
        class="h-9 bg-surface border border-line-strong rounded-xl px-3 text-ink text-xs focus:border-amber-500 focus:ring-2 focus:ring-amber-500/25 focus:outline-none">
        <option value="">{{ $placeholder }}</option>
        @foreach($options as $value => $optionLabel)
            <option value="{{ $value }}" @selected((string) request($name) === (string) $value)>{{ $optionLabel }}</option>
        @endforeach
    </select>
</div>
