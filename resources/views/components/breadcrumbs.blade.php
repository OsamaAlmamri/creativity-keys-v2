@props([
    // [['label' => 'الرئيسية', 'url' => route('home')], ..., ['label' => 'Current page']]
    'items' => [],
])

{{-- Breadcrumb trail plus its BreadcrumbList structured data. The last item is the current page. --}}
@php
    $schema = [
        '@context' => 'https://schema.org',
        '@type' => 'BreadcrumbList',
        'itemListElement' => collect($items)->values()->map(fn ($item, $i) => [
            '@type' => 'ListItem',
            'position' => $i + 1,
            'name' => $item['label'],
            'item' => $item['url'] ?? url()->current(),
        ])->all(),
    ];
@endphp

<nav aria-label="مسار التنقل" {{ $attributes->merge(['class' => 'mb-6']) }}>
    <ol class="flex flex-wrap items-center gap-x-2 gap-y-1 text-xs sm:text-sm font-medium text-ink-muted">
        @foreach($items as $item)
            <li class="flex min-w-0 items-center gap-2">
                @unless($loop->first)
                    <x-icon name="chevron-left" class="w-3.5 h-3.5 shrink-0 text-ink-subtle" />
                @endunless
                @if(! $loop->last && ! empty($item['url']))
                    <a href="{{ $item['url'] }}" class="hover:text-accent transition-colors">{{ $item['label'] }}</a>
                @else
                    <span aria-current="page" class="truncate max-w-[16rem] sm:max-w-md font-bold text-ink">{{ $item['label'] }}</span>
                @endif
            </li>
        @endforeach
    </ol>
</nav>

<script type="application/ld+json">{!! json_encode($schema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG) !!}</script>
