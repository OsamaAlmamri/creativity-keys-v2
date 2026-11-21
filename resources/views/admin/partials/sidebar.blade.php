{{-- Sidebar body shared by the desktop rail and the mobile drawer. $mobile toggles the close button. --}}
<div class="h-16 px-4 border-b border-line flex items-center justify-between gap-3 shrink-0 sidebar-header-box">
    <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 min-w-0" title="لوحة الإدارة - {{ $adminSiteName }}">
        @if(!empty($adminLogo))
            <span class="w-9 h-9 rounded-xl bg-surface-raised p-1 border border-line flex items-center justify-center shrink-0">
                <img src="{{ $adminLogo }}" alt="{{ $adminSiteName }}" class="max-h-full max-w-full object-contain">
            </span>
        @else
            <span class="w-9 h-9 rounded-xl bg-amber-500 text-white flex items-center justify-center shrink-0 shadow-sm shadow-amber-500/30">
                <x-admin.icon name="key" class="w-5 h-5" />
            </span>
        @endif
        <span class="sidebar-text min-w-0">
            <span class="block text-sm font-black text-ink truncate">{{ $adminSiteName }}</span>
            <span class="block text-[11px] font-semibold text-ink-subtle">لوحة الإدارة</span>
        </span>
    </a>
    @if($mobile ?? false)
        <x-admin.icon-button icon="close" label="إغلاق القائمة" x-on:click="$store.sidebar.closeMobile()" />
    @endif
</div>

<nav class="flex-1 px-3 py-4 space-y-6 overflow-y-auto admin-scrollbar" aria-label="روابط لوحة التحكم">
    @include('admin.partials.sidebar-nav')
</nav>

<div class="p-3 border-t border-line shrink-0">
    <a href="{{ route('home') }}" target="_blank" rel="noopener"
        class="group flex items-center gap-3 h-10 px-3 rounded-xl text-[13px] font-semibold text-ink-muted hover:bg-surface-hover hover:text-ink transition-colors"
        title="معاينة الموقع في نافذة جديدة">
        <x-admin.icon name="external" class="w-[18px] h-[18px] shrink-0 text-ink-subtle group-hover:text-ink-muted" />
        <span class="sidebar-text">معاينة الموقع</span>
    </a>
</div>
