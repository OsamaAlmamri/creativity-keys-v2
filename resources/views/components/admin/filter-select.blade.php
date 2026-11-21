@props([
    'name',
    'label',
    'options' => [],   // [value => label]
    'placeholder' => 'الكل',
])

@php($id = 'filter-'.str_replace('_', '-', $name))

<div class="flex items-center gap-2">
    <label for="{{ $id }}" class="text-xs font-bold text-slate-400 whitespace-nowrap">{{ $label }}</label>
    <select id="{{ $id }}" name="{{ $name }}" x-data x-on:change="$el.form.requestSubmit()"
        class="bg-slate-900 border border-slate-800 rounded-xl px-3 py-2 text-white text-xs focus:border-amber-400 focus:outline-none">
        <option value="">{{ $placeholder }}</option>
        @foreach($options as $value => $optionLabel)
            <option value="{{ $value }}" @selected((string) request($name) === (string) $value)>{{ $optionLabel }}</option>
        @endforeach
    </select>
</div>
