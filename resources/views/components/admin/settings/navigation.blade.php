@props([
    'activeTab' => 'branding',
])

@php
    $tabs = [
        'branding' => ['الهوية والشعار', 'key'],
        'seo' => ['محركات البحث (SEO)', 'search'],
        'social' => ['وسائل التواصل', 'chat'],
        'contact' => ['الاتصال والطوارئ', 'phone'],
        'coverage' => ['نطاق التغطية', 'folder'],
        'location' => ['العنوان والخرائط', 'home'],
        'stats' => ['إحصائيات الثقة', 'star'],
    ];
@endphp

{{-- Real links (work without JS, shareable URLs); Alpine switches tabs in place and updates the URL. --}}
<nav aria-label="أقسام الإعدادات" class="bg-surface/90 border border-line rounded-2xl p-1.5 shadow-xl backdrop-blur-md">
    <div class="flex items-center gap-1.5 overflow-x-auto no-scrollbar scroll-smooth">
        @foreach($tabs as $key => [$label, $icon])
            <a href="{{ route('admin.settings.index', ['tab' => $key]) }}" id="settings-tab-{{ $key }}"
                x-on:click.prevent="select(@js($key), $el)"
                :aria-current="tab === @js($key) ? 'page' : null"
                @if($activeTab === $key) aria-current="page" @endif
                class="shrink-0 flex items-center gap-2 px-4 py-2.5 rounded-xl text-xs font-bold transition-colors"
                :class="tab === @js($key) ? 'bg-amber-500 text-white shadow-md shadow-amber-500/20' : 'text-ink-muted hover:text-white hover:bg-surface-hover'">
                <x-admin.icon :name="$icon" />
                <span>{{ $label }}</span>
            </a>
        @endforeach
    </div>
</nav>
