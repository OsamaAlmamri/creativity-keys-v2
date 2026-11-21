@props([
    'name',             // setting key posted as URL (e.g. site_logo)
    'fileName',         // file input name (e.g. site_logo_file)
    'removeName',       // hidden remove flag (e.g. remove_site_logo)
    'label',
    'hint' => null,
    'current' => null,
    'fallback' => '',   // image shown after removing (e.g. default share image)
    'accept' => 'image/png,image/jpeg,image/webp',
    'previewClass' => 'max-h-full max-w-full object-contain',
    'boxClass' => 'w-24 h-16',
    'removeLabel' => 'إزالة الصورة',
])

@php
    $fileError = $errors->first($fileName);
    $urlError = $errors->first($name);
    $fileId = 'field-'.str_replace('_', '-', $fileName);
    $urlId = 'field-'.str_replace('_', '-', $name);
@endphp

{{-- Image setting: upload a file or paste a URL, with live preview and a remove flag. --}}
<div x-data="imageSetting({{ \Illuminate\Support\Js::from((string) $current) }}, {{ \Illuminate\Support\Js::from($fallback) }})"
    {{ $attributes->merge(['class' => 'p-5 rounded-2xl bg-slate-950 border border-slate-800 space-y-4']) }}>
    <input type="hidden" name="{{ $removeName }}" :value="removed ? 1 : 0">

    <div class="flex items-center gap-4 p-4 rounded-xl bg-slate-900 border border-slate-800/80">
        <div class="{{ $boxClass }} rounded-xl bg-slate-950/80 border border-slate-800 flex items-center justify-center p-2 overflow-hidden shrink-0">
            <img x-show="preview" :src="preview" alt="معاينة {{ $label }}" class="{{ $previewClass }}">
            <x-admin.icon name="image" class="w-6 h-6 text-slate-500" x-show="!preview" />
        </div>
        <div class="flex-1 min-w-0 space-y-1">
            <div class="text-xs font-bold text-white">{{ $label }}</div>
            @if($hint)
                <p class="text-xs text-slate-400">{{ $hint }}</p>
            @endif
            <button type="button" x-show="hasImage" x-on:click="clear()"
                class="inline-flex items-center gap-1 text-xs text-red-400 hover:text-red-300 font-bold transition-colors">
                <x-admin.icon name="trash" class="w-3.5 h-3.5" />
                {{ $removeLabel }}
            </button>
        </div>
    </div>

    <div class="space-y-1.5">
        <label for="{{ $fileId }}" class="block text-xs font-bold text-slate-300">رفع ملف من جهازك</label>
        <input type="file" id="{{ $fileId }}" name="{{ $fileName }}" accept="{{ $accept }}" x-ref="file" x-on:change="pickFile($event)"
            @if($fileError) aria-invalid="true" aria-describedby="{{ $fileId }}-error" @endif
            class="w-full text-xs text-slate-400 file:me-3 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-amber-500/20 file:text-amber-400 hover:file:bg-amber-500/30 cursor-pointer bg-slate-900 border border-slate-800 rounded-xl p-1.5">
        @if($fileError)
            <p id="{{ $fileId }}-error" class="text-xs font-bold text-red-400">{{ $fileError }}</p>
        @endif
    </div>

    <div class="space-y-1.5">
        <label for="{{ $urlId }}" class="block text-xs font-bold text-slate-400">أو رابط مباشر (URL)</label>
        <input type="text" inputmode="url" id="{{ $urlId }}" name="{{ $name }}" dir="ltr" x-model="url" x-on:input.debounce.400ms="useUrl()"
            placeholder="https://example.com/image.png"
            @if($urlError) aria-invalid="true" aria-describedby="{{ $urlId }}-error" @endif
            class="w-full bg-slate-900 border border-slate-800 rounded-xl px-4 py-2.5 text-white text-xs font-mono focus:border-amber-400 focus:ring-1 focus:ring-amber-400 focus:outline-none">
        @if($urlError)
            <p id="{{ $urlId }}-error" class="text-xs font-bold text-red-400">{{ $urlError }}</p>
        @endif
    </div>
</div>
