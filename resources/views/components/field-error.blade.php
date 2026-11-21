@props(['name'])

{{-- Inline validation message for a form field; pair the input with aria-describedby="{name}-error". --}}
@error($name)
    <p id="{{ $name }}-error" {{ $attributes->merge(['class' => 'mt-1.5 flex items-center gap-1 text-xs font-semibold text-red-600 dark:text-red-400']) }}>
        <x-icon name="alert" class="w-3.5 h-3.5 shrink-0" />
        <span>{{ $message }}</span>
    </p>
@enderror
