@props(['href'])

{{-- One intermediate breadcrumb level. Use inside @section('breadcrumbs'). --}}
<a href="{{ $href }}" class="text-ink-muted hover:text-amber-500 transition-colors hidden sm:inline">{{ $slot }}</a>
<span class="text-ink-subtle hidden sm:inline" aria-hidden="true">/</span>
