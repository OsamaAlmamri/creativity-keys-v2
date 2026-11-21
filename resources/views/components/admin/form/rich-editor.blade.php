@props([
    'name',
    'label',
    'value' => '',
    'required' => false,
    'hint' => null,
])

@php
    $error = $errors->first($name);
    $html = \App\Support\ArticleContent::forEditor(old($name, $value));
    $buttons = [
        ['heading(2)', 'active.h2', 'عنوان رئيسي', 'H2'],
        ['heading(3)', 'active.h3', 'عنوان فرعي', 'H3'],
        ["run('toggleBold')", 'active.bold', 'غامق', 'B'],
        ["run('toggleItalic')", 'active.italic', 'مائل', 'I'],
        ["run('toggleUnderline')", 'active.underline', 'تسطير', 'U'],
        ["run('toggleBulletList')", 'active.bulletList', 'قائمة نقطية', '•'],
        ["run('toggleOrderedList')", 'active.orderedList', 'قائمة مرقمة', '1.'],
        ["run('toggleBlockquote')", 'active.blockquote', 'اقتباس', '❝'],
        ['setLink()', 'active.link', 'رابط', '🔗'],
        ['addImage()', 'false', 'إدراج صورة من رابط', '🖼'],
        ["run('undo')", 'false', 'تراجع', '↶'],
        ["run('redo')", 'false', 'إعادة', '↷'],
    ];
@endphp

{{-- Rich text editor (Tiptap). The hidden textarea carries the HTML; without JS it stays a plain textarea. --}}
<div class="space-y-1.5" x-data="richEditor({{ \Illuminate\Support\Js::from($html) }})">
    <span id="field-{{ $name }}-label" x-ref="label" class="block text-xs font-bold text-slate-300">
        {{ $label }}
        @if($required)<span class="text-red-400" aria-hidden="true">*</span>@endif
    </span>

    <div x-show="ready" x-cloak class="rounded-xl border bg-slate-950 {{ $error ? 'border-red-500/60' : 'border-slate-800 focus-within:border-amber-400' }}">
        <div role="toolbar" aria-label="أدوات تنسيق النص" class="flex flex-wrap items-center gap-1 p-2 border-b border-slate-800">
            @foreach($buttons as [$action, $state, $title, $text])
                <button type="button" x-on:click="{{ $action }}" :aria-pressed="({{ $state }}).toString()" aria-label="{{ $title }}" title="{{ $title }}"
                    class="min-w-8 h-8 px-2 rounded-lg text-xs font-black transition-colors"
                    :class="{{ $state }} ? 'bg-amber-500 text-white' : 'text-slate-300 hover:bg-slate-800 hover:text-white'">{{ $text }}</button>
            @endforeach
        </div>
        <div x-ref="editor" class="text-slate-200 text-sm"></div>
    </div>

    <textarea name="{{ $name }}" id="field-{{ $name }}" x-ref="input" rows="12" x-show="! ready" aria-labelledby="field-{{ $name }}-label"
        @if($error) aria-invalid="true" aria-describedby="field-{{ $name }}-error" @endif
        class="w-full bg-slate-950 border border-slate-800 rounded-xl px-4 py-2.5 text-white text-sm leading-relaxed focus:outline-none focus:border-amber-400">{{ $html }}</textarea>

    <p x-show="failed" x-cloak class="text-xs text-amber-400">تعذر تحميل المحرر المتقدم، يمكنك الكتابة في الحقل النصي.</p>

    @if($error)
        <p id="field-{{ $name }}-error" class="text-xs font-bold text-red-400">{{ $error }}</p>
    @elseif($hint)
        <p class="text-xs text-slate-400">{{ $hint }}</p>
    @endif
</div>
