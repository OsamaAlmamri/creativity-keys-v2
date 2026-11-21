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
        $adminRoleLabel = $adminUser->role === 'admin' ? 'مدير النظام (Admin)' : 'مشرف (Manager)';
        $unreadMessagesCount = \App\Models\ContactMessage::unreadCount();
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
    class="admin-shell bg-slate-950 text-slate-100 font-sans antialiased min-h-screen flex selection:bg-amber-500 selection:text-white"
    x-data :class="{ 'overflow-hidden lg:overflow-auto': $store.sidebar.mobileOpen }">

    <a href="#admin-main"
        class="sr-only focus:not-sr-only focus:fixed focus:top-3 focus:start-3 focus:z-[70] focus:px-4 focus:py-2 focus:rounded-xl focus:bg-amber-500 focus:text-white focus:text-xs focus:font-bold">
        تخطي إلى المحتوى
    </a>

    <!-- ======================================================== -->
    <!-- 1. MOBILE SIDEBAR DRAWER (OVERLAY & OFF-CANVAS)           -->
    <!-- ======================================================== -->
    <div class="fixed inset-0 bg-slate-950/80 backdrop-blur-xs z-50 lg:hidden transition-opacity duration-300"
        :class="$store.sidebar.mobileOpen ? 'opacity-100' : 'opacity-0 pointer-events-none'"
        x-on:click="$store.sidebar.closeMobile()" aria-hidden="true">
    </div>

    <aside id="mobile-sidebar"
        class="fixed top-0 bottom-0 start-0 w-72 max-w-[85vw] bg-slate-900 border-e border-slate-800 z-50 flex flex-col duration-300 ease-in-out lg:hidden shadow-2xl"
        :class="$store.sidebar.mobileOpen ? 'translate-x-0 transition-transform' : 'translate-x-full invisible transition-[transform,visibility]'"
        x-trap.inert="$store.sidebar.mobileOpen"
        x-on:keydown.escape.window="$store.sidebar.closeMobile()"
        role="dialog" aria-modal="true" aria-label="القائمة الرئيسية">

        <!-- Mobile Drawer Header -->
        <div class="h-16 px-5 border-b border-slate-800 flex items-center justify-between shrink-0">
            <div class="flex items-center gap-3">
                @if(!empty($adminLogo))
                    <div
                        class="w-9 h-9 rounded-xl bg-slate-950 p-1 border border-slate-800 flex items-center justify-center shrink-0 shadow-md">
                        <img src="{{ $adminLogo }}" alt="{{ $adminSiteName }}" class="max-h-full max-w-full object-contain">
                    </div>
                @else
                    <div
                        class="w-9 h-9 rounded-xl bg-gradient-to-tr from-amber-500 to-yellow-300 text-white flex items-center justify-center font-black shadow-md shadow-amber-500/20 shrink-0">
                        <x-admin.icon name="key" class="w-5 h-5" />
                    </div>
                @endif
                <div>
                    <span class="text-sm font-black text-white block">لوحة الإدارة</span>
                    <span class="text-xs text-amber-400 font-bold block">{{ $adminSiteName }}</span>
                </div>
            </div>
            <x-admin.icon-button icon="close" label="إغلاق القائمة" class="p-2 rounded-xl"
                x-on:click="$store.sidebar.closeMobile()" />
        </div>

        <!-- Mobile Navigation Links -->
        <nav class="flex-1 p-3.5 space-y-4 overflow-y-auto admin-scrollbar" aria-label="روابط لوحة التحكم">
            @include('admin.partials.sidebar-nav')
        </nav>

        <!-- Mobile Drawer Bottom Profile -->
        <div class="p-4 border-t border-slate-800 bg-slate-950/60">
            <div class="flex items-center gap-3 mb-3">
                <div
                    class="relative w-10 h-10 rounded-xl bg-gradient-to-tr from-amber-500 to-yellow-400 text-white font-black flex items-center justify-center shadow-md">
                    {{ mb_substr($adminUser->name, 0, 1) }}
                    <span
                        class="absolute -bottom-0.5 -end-0.5 w-3 h-3 bg-emerald-500 border-2 border-slate-900 rounded-full"></span>
                </div>
                <div class="overflow-hidden flex-1">
                    <a href="{{ route('admin.profile.edit') }}" class="block text-xs font-bold text-white truncate hover:text-amber-400" title="حسابي وكلمة المرور">{{ $adminUser->name }}</a>
                    <div class="text-xs text-amber-400 font-bold">{{ $adminRoleLabel }}</div>
                </div>
            </div>
            <div class="flex items-center gap-2">
                <a href="{{ route('home') }}" target="_blank" rel="noopener"
                    class="flex-1 text-center py-2 px-3 rounded-lg bg-slate-800 hover:bg-slate-700 text-xs font-bold text-slate-200 transition-colors">
                    معاينة الموقع
                </a>
                <form action="{{ route('admin.logout') }}" method="POST" class="inline">
                    @csrf
                    <x-admin.icon-button type="submit" icon="logout" label="تسجيل الخروج" variant="danger" />
                </form>
            </div>
        </div>
    </aside>

    <!-- ======================================================== -->
    <!-- 2. DESKTOP STICKY SIDEBAR (COLLAPSIBLE)                   -->
    <!-- ======================================================== -->
    <aside id="admin-sidebar"
        class="hidden lg:flex flex-col sticky top-0 h-screen bg-slate-900 border-e border-slate-800 transition-all duration-300 ease-in-out z-40 shrink-0 w-64 shadow-xl">

        <!-- Brand Header -->
        <div class="h-16 px-4 border-b border-slate-800 flex items-center shrink-0 sidebar-header-box overflow-hidden">
            <a href="{{ route('admin.dashboard') }}"
                class="flex items-center gap-3 overflow-hidden sidebar-logo-link w-full"
                title="لوحة الإدارة - {{ $adminSiteName }}">
                @if(!empty($adminLogo))
                    <div
                        class="w-10 h-10 rounded-2xl bg-slate-950 p-1 border border-slate-800 flex items-center justify-center shrink-0 shadow-lg mx-auto lg:mx-0">
                        <img src="{{ $adminLogo }}" alt="{{ $adminSiteName }}" class="max-h-full max-w-full object-contain">
                    </div>
                @else
                    <div
                        class="w-10 h-10 rounded-2xl bg-gradient-to-tr from-amber-500 to-yellow-300 text-white flex items-center justify-center font-black shadow-lg shadow-amber-500/20 shrink-0 mx-auto lg:mx-0">
                        <x-admin.icon name="key" class="w-5 h-5" />
                    </div>
                @endif
                <div class="sidebar-text truncate">
                    <span class="text-sm font-black text-white block tracking-tight">لوحة الإدارة</span>
                    <span class="text-xs text-amber-400 font-bold flex items-center gap-1">
                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500" aria-hidden="true"></span>
                        {{ $adminSiteName }}
                    </span>
                </div>
            </a>
        </div>

        <!-- Scrollable Navigation Groups -->
        <nav class="flex-1 p-3 space-y-4 overflow-y-auto admin-scrollbar" aria-label="روابط لوحة التحكم">
            @include('admin.partials.sidebar-nav')
        </nav>

        <!-- Bottom User Profile Card -->
        <div class="p-3 border-t border-slate-800 bg-slate-950/60 shrink-0">
            <div
                class="flex items-center gap-3 p-1.5 rounded-xl bg-slate-900/80 border border-slate-800/80 mb-2 sidebar-user-card">
                <div class="relative w-9 h-9 rounded-xl bg-gradient-to-tr from-amber-500 to-yellow-400 text-white font-black flex items-center justify-center shadow-md shrink-0 mx-auto"
                    title="{{ $adminUser->name }}">
                    {{ mb_substr($adminUser->name, 0, 1) }}
                    <span
                        class="absolute -bottom-0.5 -end-0.5 w-2.5 h-2.5 bg-emerald-500 border-2 border-slate-900 rounded-full"
                        aria-hidden="true"></span>
                </div>
                <div class="sidebar-text overflow-hidden flex-1">
                    <a href="{{ route('admin.profile.edit') }}" class="block text-xs font-bold text-white truncate hover:text-amber-400" title="حسابي وكلمة المرور">{{ $adminUser->name }}</a>
                    <div class="text-xs text-amber-400 font-bold">{{ $adminRoleLabel }}</div>
                </div>
            </div>

            <div class="flex items-center gap-2">
                <a href="{{ route('home') }}" target="_blank" rel="noopener"
                    class="sidebar-text flex-1 text-center py-1.5 px-2 rounded-lg bg-slate-800 hover:bg-slate-750 text-xs font-bold text-slate-300 hover:text-white transition-colors truncate">
                    معاينة الموقع
                </a>
                <form action="{{ route('admin.logout') }}" method="POST" class="w-full lg:w-auto">
                    @csrf
                    <x-admin.icon-button type="submit" icon="logout" label="تسجيل الخروج" variant="danger" class="w-full" />
                </form>
            </div>
        </div>
    </aside>

    <!-- ======================================================== -->
    <!-- 3. MAIN CONTENT WRAPPER & APP BAR                         -->
    <!-- ======================================================== -->
    <div class="flex-1 flex flex-col min-w-0">

        <header
            class="admin-header h-16 bg-slate-900/80 backdrop-blur-md border-b border-slate-800/80 px-4 sm:px-8 flex items-center justify-between sticky top-0 z-30">

            <!-- Sidebar toggle & breadcrumbs -->
            <div class="flex items-center gap-3 sm:gap-4 min-w-0">
                <button type="button" x-on:click="$store.sidebar.toggle()"
                    class="p-2 sm:p-2.5 rounded-xl bg-slate-800/80 hover:bg-slate-700 text-slate-300 hover:text-amber-400 transition-all border border-slate-700/60 cursor-pointer flex items-center justify-center shrink-0"
                    title="طي / توسيع القائمة الجانبية (Ctrl+B)" aria-label="تبديل القائمة الجانبية"
                    aria-controls="mobile-sidebar admin-sidebar"
                    :aria-expanded="(window.innerWidth < 1024 ? $store.sidebar.mobileOpen : ! $store.sidebar.collapsed).toString()">
                    <x-admin.icon name="panel" class="w-5 h-5" />
                </button>

                <div class="h-5 w-px bg-slate-800 hidden sm:block" aria-hidden="true"></div>

                <div class="flex items-center gap-2 text-xs font-bold min-w-0">
                    <nav class="admin-breadcrumb flex items-center gap-2 shrink-0" aria-label="مسار التصفح">
                        <a href="{{ route('admin.dashboard') }}"
                            class="text-slate-400 hover:text-amber-500 transition-colors hidden sm:inline-flex items-center gap-1.5">
                            <x-admin.icon name="home" class="w-4 h-4 text-amber-500 shrink-0" />
                            <span>لوحة الإدارة</span>
                        </a>
                        <span class="text-slate-600 hidden sm:inline" aria-hidden="true">/</span>
                        @yield('breadcrumbs')
                    </nav>
                    <h1 class="text-xs sm:text-sm font-black text-white truncate">
                        @yield('page_title', 'لوحة التحكم')
                    </h1>
                </div>
            </div>

            <!-- Actions -->
            <div class="flex items-center gap-2 sm:gap-3 shrink-0">
                <a href="{{ route('admin.messages.index') }}"
                    class="relative p-2 rounded-xl bg-slate-800 hover:bg-slate-750 text-slate-300 hover:text-white transition-colors border border-slate-700/60"
                    aria-label="الرسائل وطلبات العملاء{{ $unreadMessagesCount > 0 ? ' ('.$unreadMessagesCount.' غير مقروءة)' : '' }}"
                    title="الرسائل وطلبات العملاء">
                    <x-admin.icon name="bell" />
                    @if($unreadMessagesCount > 0)
                        <span aria-hidden="true"
                            class="absolute -top-1 -end-1 min-w-4 h-4 px-1 bg-red-500 text-white rounded-full text-[10px] font-black flex items-center justify-center">
                            {{ $unreadMessagesCount > 99 ? '99+' : $unreadMessagesCount }}
                        </span>
                    @endif
                </a>

                <button type="button" x-on:click="window.toggleSiteTheme()"
                    class="p-2 rounded-xl bg-slate-800 hover:bg-slate-750 text-slate-300 hover:text-white transition-colors cursor-pointer border border-slate-700/60"
                    title="تبديل المظهر النهاري / الليلي" aria-label="تبديل المظهر النهاري / الليلي">
                    <x-admin.icon name="sun" class="w-4 h-4 theme-icon-sun text-amber-400" />
                    <x-admin.icon name="moon" class="w-4 h-4 theme-icon-moon text-blue-400" style="display: none;" />
                </button>

                <a href="{{ route('home') }}" target="_blank" rel="noopener"
                    class="inline-flex items-center gap-1.5 text-xs font-bold px-3 py-1.5 rounded-xl bg-amber-500/10 hover:bg-amber-500 text-amber-400 hover:text-white border border-amber-500/30 transition-all"
                    aria-label="معاينة الموقع في نافذة جديدة">
                    <x-admin.icon name="external" class="w-3.5 h-3.5" />
                    <span class="hidden sm:inline">معاينة الموقع</span>
                </a>
            </div>
        </header>

        {{-- Validation summary (field errors are also shown next to each field). Flash messages appear as toasts. --}}
        @if($errors->any())
            <div class="px-4 sm:px-8 pt-6">
                <x-admin.alert variant="danger">
                    <strong class="font-bold block mb-1">يرجى مراجعة الأخطاء التالية وتصحيحها:</strong>
                    <ul class="list-disc list-inside space-y-0.5 text-xs">
                        @foreach($errors->all() as $err)
                            <li>{{ $err }}</li>
                        @endforeach
                    </ul>
                </x-admin.alert>
            </div>
        @endif

        <main id="admin-main" tabindex="-1" class="flex-1 p-4 sm:p-8 focus:outline-none">
            @yield('content')
        </main>
    </div>

    <x-admin.toast-stack />

    @include('admin.partials.delete-modal')

    @stack('scripts')
</body>

</html>
