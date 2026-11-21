@props([
    'rating' => 5,
    'size' => 'w-4 h-4',
    'label' => null,
])

{{-- Five stars filled to the exact rating (4.6 fills four and a bit). The fill starts on the reading side in RTL. --}}
@php
    $value = max(0, min(5, (float) str_replace(',', '.', (string) $rating)));
    $display = rtrim(rtrim(number_format($value, 1, '.', ''), '0'), '.');
    $star = 'M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z';
@endphp

<span role="img" aria-label="{{ $label ?? "التقييم {$display} من 5" }}" {{ $attributes->merge(['class' => 'relative inline-flex']) }}>
    <span class="flex gap-0.5 text-slate-500/35" aria-hidden="true">
        @for($i = 0; $i < 5; $i++)
            <svg class="{{ $size }} shrink-0 fill-current" viewBox="0 0 20 20"><path d="{{ $star }}" /></svg>
        @endfor
    </span>
    <span class="absolute inset-y-0 start-0 flex gap-0.5 overflow-hidden text-amber-400" style="width: {{ $value * 20 }}%" aria-hidden="true">
        @for($i = 0; $i < 5; $i++)
            <svg class="{{ $size }} shrink-0 fill-current" viewBox="0 0 20 20"><path d="{{ $star }}" /></svg>
        @endfor
    </span>
</span>
