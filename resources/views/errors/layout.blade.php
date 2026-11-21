{{--
    Shared layout for error pages. Self-contained on purpose: it must still render when the
    database is unreachable (500/503), so every settings lookup is wrapped in rescue().
--}}
@php
    $themeStyles = rescue(fn () => view('partials.theme-styles')->render(), null, false);
    $siteName = rescue(fn () => $site->name(), 'مفتاح الإبداع', false);
    $telUrl = rescue(fn () => $site->telUrl(), 'tel:+'.\App\Support\SiteInfo::internationalDigits(\App\Support\SiteInfo::DEFAULT_PHONE), false);
    $whatsappUrl = rescue(fn () => $site->whatsappUrl('السلام عليكم، أحتاج مساعدة'), 'https://wa.me/'.\App\Support\SiteInfo::internationalDigits(\App\Support\SiteInfo::DEFAULT_PHONE), false);
@endphp
<!DOCTYPE html>
<html lang="ar" dir="rtl" class="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex">
    <title>@yield('title') | {{ $siteName }}</title>

    @if($themeStyles)
        {!! $themeStyles !!}
    @else
        <style>:root { --brand-500: #588157; --brand-400: #7a9a79; --brand-rgb: 88, 129, 87; --brand-on: #ffffff; }</style>
    @endif

    @vite(['resources/css/app.css'])
</head>
<body class="min-h-screen bg-surface-raised font-sans text-ink antialiased">
    <main class="relative isolate flex min-h-screen items-center justify-center overflow-hidden px-5 py-16">
        <div class="orb orb-sage" aria-hidden="true"></div>

        <div class="relative w-full max-w-xl text-center">
            <a href="{{ url('/') }}" class="text-lg font-extrabold text-ink hover:text-accent">{{ $siteName }}</a>

            <p class="mt-10 text-7xl font-extrabold text-accent sm:text-8xl tabular-nums" aria-hidden="true">@yield('code')</p>
            <h1 class="mt-4 text-2xl font-extrabold text-ink sm:text-3xl">@yield('heading')</h1>
            <p class="mx-auto mt-4 max-w-md text-base leading-relaxed text-ink-muted">@yield('message')</p>

            <div class="mt-8 flex flex-wrap items-center justify-center gap-3">
                @yield('actions')
            </div>

            <div class="mt-10 rounded-card border border-line bg-surface p-5">
                <p class="text-sm text-ink-muted">تحتاج فني الآن؟ نحن متاحون على مدار الساعة.</p>
                <div class="mt-4 flex flex-wrap items-center justify-center gap-3">
                    <a href="{{ $telUrl }}"
                        class="inline-flex min-h-11 items-center gap-2 rounded-full bg-brand px-6 text-sm font-bold text-on-brand">
                        <x-icon name="phone" class="w-4 h-4" />
                        <span>اتصل بنا</span>
                    </a>
                    <a href="{{ $whatsappUrl }}" target="_blank" rel="noopener noreferrer"
                        class="inline-flex min-h-11 items-center gap-2 rounded-full bg-[#25D366] px-6 text-sm font-bold text-slate-950">
                        <x-icon name="whatsapp" class="w-4 h-4" />
                        <span>واتساب</span>
                    </a>
                </div>
            </div>
        </div>
    </main>
</body>
</html>
