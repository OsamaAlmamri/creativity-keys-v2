@props([
    'name',
    'label' => null,
    'accept' => 'image/png,image/jpeg,image/webp',
    'current' => null,   // URL of the current image, shown as preview
    'id' => null,
    'hint' => null,
    'required' => false,
    'bag' => 'default', // error bag; forms using a non-default bag post a hidden _bag field
])

@php
    $key = trim(str_replace(['[]', '[', ']'], ['', '.', ''], $name), '.');
    $id ??= ($bag === 'default' ? '' : $bag.'-').'field-'.str_replace(['.', '_'], '-', $key);
    $error = $errors->getBag($bag)->first($key);
    $useOld = old('_bag', 'default') === $bag;
    $describedBy = $error ? "{$id}-error" : ($hint ? "{$id}-hint" : null);
@endphp

<x-admin.form.field :id="$id" :label="$label" :required="$required" :error="$error" :hint="$hint"
    x-data="imagePreview({{ \Illuminate\Support\Js::from($current ?? '') }})">
    <div class="flex items-center gap-4">
        <div class="w-20 h-20 rounded-2xl bg-surface-raised border border-line-strong overflow-hidden flex items-center justify-center shrink-0">
            <template x-if="preview">
                <img :src="preview" alt="معاينة الصورة" class="w-full h-full object-cover">
            </template>
            <template x-if="!preview">
                <x-admin.icon name="image" class="w-7 h-7 text-ink-subtle" />
            </template>
        </div>

        <div class="flex-1 min-w-0 space-y-1.5">
            <input type="file" id="{{ $id }}" name="{{ $name }}" accept="{{ $accept }}" x-ref="input" @change="pick($event)"
                @required($required)
                @if($error) aria-invalid="true" @endif
                @if($describedBy) aria-describedby="{{ $describedBy }}" @endif
                {{ $attributes->class([
                    'block w-full text-xs text-ink-muted file:me-3 file:py-2 file:px-4 file:rounded-xl file:border file:border-line-strong file:text-xs file:font-bold file:bg-surface file:text-ink hover:file:bg-surface-hover file:cursor-pointer cursor-pointer',
                ]) }}>
            <p x-show="fileName" x-cloak class="text-xs text-emerald-400 truncate" x-text="'تم اختيار: ' + fileName"></p>
        </div>
    </div>
</x-admin.form.field>
