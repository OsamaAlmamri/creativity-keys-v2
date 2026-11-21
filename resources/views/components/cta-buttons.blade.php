@props([
    'whatsappText' => null,
    'callLabel' => 'اتصل الآن',
    'whatsappLabel' => 'واتساب',
    'showNumber' => false,
    'size' => 'md',
])

{{-- Call + WhatsApp pair. Both read the numbers from SiteInfo ($site). --}}
@php
    $sizing = $size === 'sm'
        ? 'min-h-10 px-5 py-2 text-xs sm:text-sm gap-2'
        : 'min-h-12 px-7 py-3 text-sm sm:text-base gap-2.5';
    $icon = $size === 'sm' ? 'w-4 h-4' : 'w-5 h-5';
@endphp

<div {{ $attributes->merge(['class' => 'flex flex-wrap items-center gap-3']) }}>
    <a href="{{ $site->telUrl() }}"
        class="inline-flex items-center justify-center {{ $sizing }} rounded-full bg-brand-primary hover:brightness-105 text-slate-950 font-bold shadow-brand transition-all duration-300">
        <x-icon name="phone" :class="$icon" />
        <span>{{ $callLabel }}</span>
        @if($showNumber)
            <span dir="ltr">{{ $site->phone() }}</span>
        @endif
    </a>

    <a href="{{ $site->whatsappUrl($whatsappText) }}" target="_blank" rel="noopener noreferrer"
        class="inline-flex items-center justify-center {{ $sizing }} rounded-full bg-[#25D366] hover:bg-[#1EBE5D] text-slate-950 font-bold shadow-sm transition-all duration-300">
        <x-icon name="whatsapp" :class="$icon" />
        <span>{{ $whatsappLabel }}</span>
    </a>
</div>
