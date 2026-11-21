@props([
    'action',
    'placeholder' => 'بحث...',
    'keep' => [], // query keys from other controls (e.g. filter pills) to preserve
])

@php
    $active = collect(request()->query())->except('page')->filter(fn ($value) => filled($value))->isNotEmpty();
@endphp

{{-- GET search/filter form. Selects inside the slot submit on change (x-admin.filter-select). --}}
<form method="GET" action="{{ $action }}" role="search" data-no-loading
    {{ $attributes->merge(['class' => 'flex flex-wrap items-center gap-2']) }}>
    @foreach($keep as $key)
        @if(filled(request($key)))
            <input type="hidden" name="{{ $key }}" value="{{ request($key) }}">
        @endif
    @endforeach

    <div class="relative flex-1 min-w-48 sm:max-w-xs">
        <label for="filter-search" class="sr-only">{{ $placeholder }}</label>
        <x-admin.icon name="search" class="w-4 h-4 absolute top-1/2 -translate-y-1/2 start-3 text-slate-400 pointer-events-none" />
        <input type="search" id="filter-search" name="q" value="{{ request('q') }}" placeholder="{{ $placeholder }}"
            class="w-full bg-slate-900 border border-slate-800 rounded-xl ps-9 pe-3 py-2 text-white text-xs placeholder-slate-500 focus:border-amber-400 focus:ring-1 focus:ring-amber-400 focus:outline-none">
    </div>

    {{ $slot }}

    <x-admin.button size="sm" variant="secondary" icon="search">بحث</x-admin.button>

    @if($active)
        <a href="{{ $action }}" class="text-xs font-bold text-slate-400 hover:text-white underline-offset-4 hover:underline">مسح التصفية</a>
    @endif
</form>
