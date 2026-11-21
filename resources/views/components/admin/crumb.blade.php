@props(['href'])

{{-- One intermediate breadcrumb level. Use inside @section('breadcrumbs'). --}}
<a href="{{ $href }}" class="text-slate-400 hover:text-amber-500 transition-colors hidden sm:inline">{{ $slot }}</a>
<span class="text-slate-600 hidden sm:inline" aria-hidden="true">/</span>
