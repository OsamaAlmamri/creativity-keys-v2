@props([
    'id',
    'label' => null,
    'required' => false,
    'error' => null,
    'hint' => null,
    'counter' => null, // recommended max length; shows a live counter
])

{{-- Shared wrapper for form controls: label, control slot, error/hint and optional counter. --}}
<div {{ $attributes->merge(['class' => 'space-y-1.5']) }} @if($counter) x-data="charCounter({{ (int) $counter }})" @endif>
    @if($label)
        <label for="{{ $id }}" class="block text-xs font-bold text-slate-300">
            {{ $label }}
            @if($required)
                <span class="text-red-400" aria-hidden="true">*</span>
            @endif
        </label>
    @endif

    {{ $slot }}

    @if($error || $hint || $counter)
        <div class="flex items-start justify-between gap-3">
            @if($error)
                <p id="{{ $id }}-error" class="text-xs font-bold text-red-400">{{ $error }}</p>
            @elseif($hint)
                <p id="{{ $id }}-hint" class="text-xs text-slate-400 leading-relaxed">{{ $hint }}</p>
            @else
                <span></span>
            @endif

            @if($counter)
                <span class="text-xs font-mono shrink-0" dir="ltr"
                    :class="{ 'text-slate-400': state === 'ok', 'text-amber-400': state === 'near', 'text-red-400 font-bold': state === 'over' }"
                    x-text="`${count} / ${max}`" aria-live="polite"></span>
            @endif
        </div>
    @endif
</div>
