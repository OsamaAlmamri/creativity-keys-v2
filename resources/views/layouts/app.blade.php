<!DOCTYPE html>
<html lang="ar" dir="rtl" class="scroll-smooth">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    @include('partials.seo')

    @include('partials.theme-styles')

    @if(request()->routeIs('home'))
        {{-- Same candidates and sizes as the hero <x-store-image>, so the preload is the file the hero uses. --}}
        <link rel="preload" as="image" type="image/webp" fetchpriority="high"
            imagesrcset="{{ asset('images/store/400_6abfe0cbeabef.webp') }} 400w, {{ asset('images/store/800_6abfe0cbeabef.webp') }} 800w"
            imagesizes="(min-width: 640px) 560px, 100vw">
    @endif

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

@php
    $showFloating = \App\Models\Setting::get('show_floating_buttons', '1') == '1';
@endphp
<body @class([
    'bg-surface-raised text-ink font-sans antialiased',
    // Room for the phone contact bar so it never covers the footer.
    'pb-[calc(4.5rem+env(safe-area-inset-bottom))] md:pb-0' => $showFloating,
])>
    <a href="#main"
        class="sr-only focus:not-sr-only focus:fixed focus:top-3 focus:start-3 focus:z-[100] focus:rounded-full focus:bg-brand focus:px-5 focus:py-2.5 focus:text-sm focus:font-bold focus:text-on-brand focus:shadow-lg">
        تخطَّ إلى المحتوى
    </a>

    @if(\App\Models\Setting::get('show_emergency_ticker', '1') == '1')
        <!-- Top Emergency Notification Bar -->
        <div
            class="relative bg-gradient-to-r from-amber-500 via-yellow-400 to-amber-500 text-on-brand py-1.5 px-4 text-xs font-bold shadow-xs border-b border-amber-600/20 z-50">
            <div class="max-w-7xl mx-auto flex items-center justify-between gap-4">
                <div class="flex items-center gap-2 truncate">
                    <span class="inline-flex relative flex h-2 w-2 shrink-0">
                        <span
                            class="animate-ping absolute inline-flex h-full w-full rounded-full bg-red-600 opacity-75"></span>
                        <span class="relative inline-flex rounded-full h-2 w-2 bg-red-600"></span>
                    </span>
                    <span class="font-extrabold text-red-950 shrink-0">طوارئ 24/7:</span>
                    <span
                        class="truncate">{{ $settings['coverage_note'] ?? ('ورش متنقلة وفنيون مرخصون لجميع أحياء ومناطق ' . $site->city()) }}</span>
                </div>
                <div class="flex items-center gap-3 shrink-0 text-[11px] sm:text-xs">
                    <span class="hidden md:inline-flex items-center gap-1 opacity-90 font-medium">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <span>متوسط سرعة الوصول: {{ $site->arrivalTime() }}</span>
                    </span>
                    <span class="hidden md:inline opacity-40">•</span>
                    <a href="{{ $site->telUrl() }}"
                        class="emergency-ticker-btn inline-flex items-center gap-1.5 bg-surface-raised text-ink px-3 py-0.5 rounded-full font-extrabold text-xs hover:bg-surface transition-colors shadow-xs">
                        <svg class="w-3 h-3 text-accent shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                                d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                        </svg>
                        <span>اتصال فوري:</span>
                        <span dir="ltr">{{ $site->phone() }}</span>
                    </a>
                </div>
            </div>
        </div>
    @endif

    @php
        // One menu for the header (desktop + mobile) and the footer. Sections are on the home page.
        $navItems = [
            ['label' => 'الرئيسية', 'href' => route('home').'#hero', 'section' => 'hero', 'desktop' => false],
            ['label' => 'من نحن', 'href' => route('home').'#about', 'section' => 'about'],
            ['label' => 'خدماتنا', 'href' => route('home').'#services', 'section' => 'services'],
            ['label' => 'معرض الصور', 'href' => route('home').'#gallery', 'section' => 'gallery'],
            ['label' => 'التقييمات', 'href' => route('home').'#reviews', 'section' => 'reviews'],
            ['label' => 'المقالات', 'href' => route('articles.index'), 'active' => request()->routeIs('articles.*')],
            ['label' => 'موقعنا', 'href' => route('home').'#location', 'section' => 'location'],
            ['label' => 'تواصل معنا', 'href' => route('home').'#contact', 'section' => 'contact'],
        ];
    @endphp

    @include('partials.site.header')

    @include('partials.site.toast')

    <main id="main" tabindex="-1" class="focus:outline-none">
        @yield('content')
    </main>

    @include('partials.site.footer')

    @include('partials.site.contact-bar')

</body>

</html>
