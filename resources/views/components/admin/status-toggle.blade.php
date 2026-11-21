@props([
    'action',
    'active' => false,
    'on',            // label when active (e.g. "منشور")
    'off',           // label when inactive (e.g. "مسودة")
    'onHint' => null,  // screen-reader hint, e.g. "اضغط لإخفاء المقال"
    'offHint' => null,
])

{{-- Inline status toggle: saves without reloading the page (fetch), plain form POST without JS. --}}
<form method="POST" action="{{ $action }}" x-data="inlineToggle(@js((bool) $active))" x-on:submit.prevent="toggle($el)" data-no-loading>
    @csrf
    @method('PATCH')
    <button type="submit" :disabled="busy" :aria-pressed="active.toString()" aria-pressed="{{ $active ? 'true' : 'false' }}"
        :aria-label="active ? @js($on.($onHint ? '، '.$onHint : '')) : @js($off.($offHint ? '، '.$offHint : ''))"
        class="px-2.5 py-1 rounded-full text-xs font-bold transition-colors border disabled:opacity-60"
        :class="active ? 'bg-emerald-500/10 text-emerald-400 border-emerald-500/20 hover:bg-emerald-500/20' : 'bg-slate-800 text-slate-400 border-transparent hover:bg-slate-700'">
        <span x-text="active ? @js($on) : @js($off)">{{ $active ? $on : $off }}</span>
    </button>
</form>
