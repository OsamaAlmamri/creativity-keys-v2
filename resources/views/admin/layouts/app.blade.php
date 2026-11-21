<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>لوحة التحكم | @yield('page_title', $title ?? 'مفتاح الإبداع')</title>

    @php
        $siteFavicon = \App\Models\Setting::get('site_favicon');
        $adminLogo = \App\Models\Setting::get('site_logo');
        $adminSiteName = \App\Models\Setting::get('site_name', 'مفتاح الإبداع');
        $adminUser = auth()->user();
        $adminRoleLabel = $adminUser->role === 'admin' ? 'مدير النظام' : 'مشرف فرع';
        $unreadMessagesCount = \App\Models\ContactMessage::unreadCount();
        $latestUnread = $unreadMessagesCount > 0
            ? \App\Models\ContactMessage::where('is_read', false)->latest()->take(5)->get(['id', 'name', 'service_needed', 'is_emergency', 'created_at'])
            : collect();
    @endphp

    @if(!empty($siteFavicon))
        <link rel="icon" href="{{ $siteFavicon }}">
        <link rel="apple-touch-icon" href="{{ $siteFavicon }}">
    @else
        <link rel="icon" type="image/svg+xml"
            href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='%23f59e0b'><path d='M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z'/></svg>">
    @endif

    @include('partials.theme-styles')

    {{-- Apply the collapsed desktop sidebar before first paint to avoid a layout shift. --}}
    <script>
        try {
            if (localStorage.getItem('admin_sidebar_collapsed') === 'true' && window.innerWidth >= 1024) {
                document.documentElement.classList.add('sidebar-is-collapsed');
            }
        } catch (e) { }
    </script>

    @vite(['resources/css/app.css', 'resources/css/admin.css', 'resources/js/admin.js'])
</head>

<body
    class="admin-shell text-ink font-sans antialiased min-h-screen flex selection:bg-amber-500 selection:text-white"
    x-data :class="{ 'overflow-hidden lg:overflow-auto': $store.sidebar.mobileOpen }">

    <a href="#admin-main"
        class="sr-only focus:not-sr-only focus:fixed focus:top-3 focus:start-3 focus:z-[70] focus:px-4 focus:py-2 focus:rounded-xl focus:bg-amber-500 focus:text-white focus:text-xs focus:font-bold">
        تخطي إلى المحتوى
    </a>

    <!-- ======================== MOBILE DRAWER ======================== -->
    <div class="fixed inset-0 bg-slate-950/70 backdrop-blur-xs z-50 lg:hidden transition-opacity duration-300"
        :class="$store.sidebar.mobileOpen ? 'opacity-100' : 'opacity-0 pointer-events-none'"
        x-on:click="$store.sidebar.closeMobile()" aria-hidden="true">
    </div>

    <aside id="mobile-sidebar"
        class="admin-aside fixed top-0 bottom-0 start-0 w-72 max-w-[85vw] bg-surface border-e border-line z-50 flex flex-col duration-300 ease-in-out lg:hidden shadow-(--admin-shadow-pop)"
        :class="$store.sidebar.mobileOpen ? 'translate-x-0 transition-transform' : 'translate-x-full invisible transition-[transform,visibility]'"
        x-trap.inert="$store.sidebar.mobileOpen"
        x-on:keydown.escape.window="$store.sidebar.closeMobile()"
        role="dialog" aria-modal="true" aria-label="القائمة الرئيسية">
        @include('admin.partials.sidebar', ['mobile' => true])
    </aside>

    <!-- ======================== DESKTOP SIDEBAR ======================== -->
    <aside id="admin-sidebar"
        class="admin-aside hidden lg:flex flex-col sticky top-0 h-screen bg-surface border-e border-line transition-[width] duration-300 ease-in-out z-40 shrink-0 w-64">
        @include('admin.partials.sidebar', ['mobile' => false])
    </aside>

    <!-- ======================== MAIN ======================== -->
    <div class="flex-1 flex flex-col min-w-0">

        <header class="admin-header h-16 bg-surface/80 backdrop-blur-md border-b border-line px-4 sm:px-6 flex items-center justify-between gap-3 sticky top-0 z-30">

            <!-- Toggle + breadcrumbs -->
            <div class="flex items-center gap-3 min-w-0">
                <button type="button" x-on:click="$store.sidebar.toggle()"
                    class="inline-flex items-center justify-center h-9 w-9 rounded-xl border border-line bg-surface text-ink-muted hover:text-ink hover:bg-surface-hover transition-colors shrink-0"
                    title="طي / توسيع القائمة الجانبية (Ctrl+B)" aria-label="تبديل القائمة الجانبية"
                    aria-controls="mobile-sidebar admin-sidebar"
                    :aria-expanded="(window.innerWidth < 1024 ? $store.sidebar.mobileOpen : ! $store.sidebar.collapsed).toString()">
                    <x-admin.icon name="panel" class="w-[18px] h-[18px]" />
                </button>

                <div class="flex items-center gap-2 text-xs font-bold min-w-0">
                    <nav class="admin-breadcrumb flex items-center gap-2 shrink-0" aria-label="مسار التصفح">
                        <a href="{{ route('admin.dashboard') }}" class="text-ink-muted hover:text-amber-500 transition-colors hidden sm:inline-flex items-center gap-1.5">
                            <x-admin.icon name="home" class="w-4 h-4" />
                            <span>الرئيسية</span>
                        </a>
                        <span class="text-ink-subtle hidden sm:inline" aria-hidden="true">/</span>
                        @yield('breadcrumbs')
                    </nav>
                    <h1 class="text-sm font-black text-ink truncate">@yield('page_title', 'لوحة التحكم')</h1>
                </div>
            </div>

            <!-- Actions -->
            <div class="flex items-center gap-2 shrink-0">
                <!-- Search (Ctrl+K) -->
                <button type="button" x-on:click="$dispatch('open-palette')"
                    class="inline-flex items-center gap-2 h-9 w-9 lg:w-64 justify-center lg:justify-start lg:px-3 rounded-xl border border-line bg-surface text-ink-subtle hover:text-ink-muted hover:bg-surface-hover transition-colors"
                    aria-label="بحث في لوحة التحكم (Ctrl+K)" title="بحث (Ctrl+K)">
                    <x-admin.icon name="search" class="w-[18px] h-[18px] shrink-0" />
                    <span class="hidden lg:inline text-xs flex-1 text-start">بحث في لوحة التحكم...</span>
                    <kbd class="hidden lg:inline text-[10px] font-mono border border-line rounded px-1.5 py-0.5">Ctrl K</kbd>
                </button>

                <!-- Quick add -->
                <x-admin.dropdown label="إضافة سريعة" width="w-56" class="hidden sm:inline-flex px-3 gap-1.5 !bg-amber-500 !text-white !border-amber-500 hover:!bg-amber-600">
                    <x-slot:trigger>
                        <x-admin.icon name="plus" />
                        <span class="text-xs font-bold">إضافة</span>
                    </x-slot:trigger>
                    <div class="p-1.5 text-sm">
                        @foreach([
                            ['admin.services.create', 'خدمة جديدة', 'key'],
                            ['admin.articles.create', 'مقال جديد', 'document'],
                            ['admin.gallery.index', 'صورة للمعرض', 'image'],
                            ['admin.reviews.index', 'تقييم عميل', 'star'],
                        ] as [$route, $label, $icon])
                            <a href="{{ route($route) }}" class="flex items-center gap-2.5 px-3 h-9 rounded-lg text-ink hover:bg-surface-hover">
                                <x-admin.icon :name="$icon" class="w-4 h-4 text-ink-subtle" /> {{ $label }}
                            </a>
                        @endforeach
                        @if($adminUser->isAdmin())
                            <a href="{{ route('admin.users.index') }}" class="flex items-center gap-2.5 px-3 h-9 rounded-lg text-ink hover:bg-surface-hover">
                                <x-admin.icon name="users" class="w-4 h-4 text-ink-subtle" /> مستخدم جديد
                            </a>
                        @endif
                    </div>
                </x-admin.dropdown>

                <!-- Notifications -->
                <x-admin.dropdown :label="'الطلبات غير المقروءة'.($unreadMessagesCount ? ' ('.$unreadMessagesCount.')' : '')" width="w-80">
                    <x-slot:trigger>
                        <x-admin.icon name="bell" class="w-[18px] h-[18px]" />
                        @if($unreadMessagesCount > 0)
                            <span class="absolute -top-1 -end-1 min-w-4 h-4 px-1 rounded-full bg-red-500 text-white text-[10px] font-black flex items-center justify-center" aria-hidden="true">
                                {{ $unreadMessagesCount > 99 ? '99+' : $unreadMessagesCount }}
                            </span>
                        @endif
                    </x-slot:trigger>
                    <div class="px-4 py-3 border-b border-line flex items-center justify-between">
                        <span class="text-sm font-bold text-ink">الطلبات الجديدة</span>
                        <span class="text-xs text-ink-muted">{{ $unreadMessagesCount }} غير مقروءة</span>
                    </div>
                    <div class="max-h-80 overflow-y-auto divide-y divide-line">
                        @forelse($latestUnread as $notice)
                            <a href="{{ route('admin.messages.show', $notice) }}" class="flex items-start gap-3 px-4 py-3 hover:bg-surface-hover">
                                <span class="mt-1 w-2 h-2 rounded-full shrink-0 {{ $notice->is_emergency ? 'bg-red-500' : 'bg-amber-500' }}" aria-hidden="true"></span>
                                <span class="min-w-0 flex-1">
                                    <span class="block text-sm font-bold text-ink truncate">
                                        {{ $notice->name }}
                                        @if($notice->is_emergency)<span class="text-xs text-red-500">• طوارئ</span>@endif
                                    </span>
                                    <span class="block text-xs text-ink-muted truncate">{{ $notice->service_needed ?: 'طلب عام' }}</span>
                                </span>
                                <time class="text-[11px] text-ink-subtle shrink-0" datetime="{{ $notice->created_at->toIso8601String() }}">{{ $notice->created_at->diffForHumans() }}</time>
                            </a>
                        @empty
                            <p class="px-4 py-8 text-center text-xs text-ink-muted">لا توجد طلبات جديدة. أحسنت! 🎉</p>
                        @endforelse
                    </div>
                    <a href="{{ route('admin.messages.index') }}" class="block px-4 py-2.5 border-t border-line text-center text-xs font-bold text-amber-500 hover:bg-surface-hover">عرض كل الطلبات</a>
                </x-admin.dropdown>

                <!-- Theme -->
                <button type="button" x-on:click="window.toggleSiteTheme()"
                    class="inline-flex items-center justify-center h-9 w-9 rounded-xl border border-line bg-surface text-ink-muted hover:text-ink hover:bg-surface-hover transition-colors"
                    title="تبديل المظهر النهاري / الليلي" aria-label="تبديل المظهر النهاري / الليلي">
                    <x-admin.icon name="sun" class="w-[18px] h-[18px] theme-icon-sun text-amber-500" />
                    <x-admin.icon name="moon" class="w-[18px] h-[18px] theme-icon-moon" style="display: none;" />
                </button>

                <!-- User menu -->
                <x-admin.dropdown label="قائمة الحساب" width="w-64" class="!h-9 !min-w-0 ps-1 pe-1 sm:pe-2.5 gap-2">
                    <x-slot:trigger>
                        <span class="w-7 h-7 rounded-lg bg-amber-500 text-white text-sm font-black flex items-center justify-center" aria-hidden="true">{{ mb_substr($adminUser->name, 0, 1) }}</span>
                        <span class="hidden sm:block text-xs font-bold text-ink max-w-28 truncate">{{ $adminUser->name }}</span>
                        <x-admin.icon name="chevron-down" class="hidden sm:block w-3.5 h-3.5" />
                    </x-slot:trigger>
                    <div class="px-4 py-3 border-b border-line">
                        <p class="text-sm font-bold text-ink truncate">{{ $adminUser->name }}</p>
                        <p class="text-xs text-ink-muted truncate" dir="ltr">{{ $adminUser->email }}</p>
                        <span class="inline-block mt-2 px-2 py-0.5 rounded-full text-[11px] font-bold bg-amber-500/10 text-amber-500">{{ $adminRoleLabel }}</span>
                    </div>
                    <div class="p-1.5 text-sm">
                        <a href="{{ route('admin.profile.edit') }}" class="flex items-center gap-2.5 px-3 h-9 rounded-lg text-ink hover:bg-surface-hover">
                            <x-admin.icon name="user" class="w-4 h-4 text-ink-subtle" /> حسابي وكلمة المرور
                        </a>
                        <a href="{{ route('home') }}" target="_blank" rel="noopener" class="flex items-center gap-2.5 px-3 h-9 rounded-lg text-ink hover:bg-surface-hover">
                            <x-admin.icon name="external" class="w-4 h-4 text-ink-subtle" /> معاينة الموقع
                        </a>
                    </div>
                    <form method="POST" action="{{ route('admin.logout') }}" class="p-1.5 border-t border-line">
                        @csrf
                        <button type="submit" class="w-full flex items-center gap-2.5 px-3 h-9 rounded-lg text-sm text-red-500 hover:bg-red-500/10">
                            <x-admin.icon name="logout" class="w-4 h-4" /> تسجيل الخروج
                        </button>
                    </form>
                </x-admin.dropdown>
            </div>
        </header>

        {{-- Validation summary (field errors are also shown next to each field). Flash messages appear as toasts. --}}
        @if($errors->any())
            <div class="px-4 sm:px-8 pt-6">
                <div class="mx-auto max-w-[1440px]">
                    <x-admin.alert variant="danger">
                        <strong class="font-bold block mb-1">يرجى مراجعة الأخطاء التالية وتصحيحها:</strong>
                        <ul class="list-disc list-inside space-y-0.5 text-xs">
                            @foreach($errors->all() as $err)
                                <li>{{ $err }}</li>
                            @endforeach
                        </ul>
                    </x-admin.alert>
                </div>
            </div>
        @endif

        <main id="admin-main" tabindex="-1" class="flex-1 px-4 sm:px-8 py-6 sm:py-8 focus:outline-none">
            <div class="mx-auto w-full max-w-[1440px]">
                @yield('content')
            </div>
        </main>
    </div>

    <x-admin.toast-stack />

    @include('admin.partials.command-palette')

    @include('admin.partials.delete-modal')

    @stack('scripts')
</body>

</html>
