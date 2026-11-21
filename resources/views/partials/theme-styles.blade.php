@php
    $themeMode = \App\Models\Setting::get('theme_mode', 'dark');
    $themeFont = \App\Models\Setting::get('theme_font', 'Cairo');
    $themeRadius = \App\Models\Setting::get('theme_radius', 'medium');
    $visitorToggle = (bool) \App\Models\Setting::get('theme_visitor_toggle', '1');

    $activeColors = \App\Services\ThemeService::getActiveColors();

    $radiusMap = [
        'sharp' => '0.5rem',
        'medium' => '1rem',
        'pill' => '1.5rem',
    ];
    $radiusVal = $radiusMap[$themeRadius] ?? '1rem';
@endphp

<!-- Optimized Asynchronous Google Fonts (Only active font family loaded) -->
@php
    $fontFamilyParam = match($themeFont) {
        'Tajawal' => 'family=Tajawal:wght@400;600;700;800',
        'Alexandria' => 'family=Alexandria:wght@400;600;700;800',
        'Almarai' => 'family=Almarai:wght@400;700;800',
        default => 'family=Cairo:wght@400;600;700;800',
    };
    $fontUrl = 'https://fonts.googleapis.com/css2?' . $fontFamilyParam . '&display=swap';
@endphp
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link rel="preload" as="style" href="{{ $fontUrl }}">
<link rel="stylesheet" href="{{ $fontUrl }}" media="print" onload="this.media='all'">
<noscript>
    <link rel="stylesheet" href="{{ $fontUrl }}">
</noscript>

<style>
    :root {
        --brand-font: '{{ $themeFont }}', system-ui, -apple-system, sans-serif;
        --brand-300: {{ $activeColors['300'] }};
        --brand-400: {{ $activeColors['400'] }};
        --brand-500: {{ $activeColors['500'] }};
        --brand-600: {{ $activeColors['600'] }};
        --brand-700: {{ $activeColors['700'] }};
        --brand-rgb: {{ $activeColors['rgb'] }};
        /* Text colour that stays readable on --brand-500 (white or near-black). */
        --brand-on: {{ $activeColors['on'] }};
        --brand-radius: {{ $radiusVal }};
        /* Tailwind's amber/yellow utilities resolve to these through @theme in resources/css/app.css. */
    }

    html, body {
        font-family: var(--brand-font) !important;
    }

    ::selection {
        background-color: var(--brand-500);
        color: var(--brand-on);
    }

    /* Dynamic Brand Utilities */
    .bg-brand-primary {
        background-color: var(--brand-500) !important;
    }
    .text-brand-primary {
        color: var(--brand-700) !important;
    }
    .dark .text-brand-primary,
    html.dark .text-brand-primary,
    body:not(.theme-light) .text-brand-primary {
        color: var(--brand-300) !important;
    }
    html.theme-light .text-brand-primary {
        color: var(--brand-700) !important;
    }
    .border-brand-primary {
        border-color: var(--brand-500) !important;
    }
    .shadow-brand {
        box-shadow: 0 10px 25px -5px rgba(var(--brand-rgb), 0.3) !important;
    }

    /* Smooth Interactive Card Hover */
    .hover-brand-card {
        transition: transform 0.3s cubic-bezier(0.4, 0, 0.2, 1), border-color 0.3s ease, box-shadow 0.3s ease;
    }
    .hover-brand-card:hover {
        transform: translateY(-4px);
        border-color: var(--brand-400) !important;
        box-shadow: 0 20px 25px -5px rgba(var(--brand-rgb), 0.16), 0 8px 10px -6px rgba(var(--brand-rgb), 0.1) !important;
    }

    /* Focus states */
    input:focus, textarea:focus, select:focus {
        border-color: var(--brand-400) !important;
        --tw-ring-color: rgba(var(--brand-rgb), 0.2) !important;
    }

    /* Radius Modifiers */
    @if($themeRadius === 'sharp')
        .rounded-2xl { border-radius: 0.5rem !important; }
        .rounded-3xl { border-radius: 0.75rem !important; }
    @elseif($themeRadius === 'pill')
        .rounded-2xl { border-radius: 1.5rem !important; }
        .rounded-3xl { border-radius: 2rem !important; }
    @endif

    /* Pure CSS Theme Icons (Zero Forced Reflow, Zero DOM Mutation) */
    .theme-icon-sun {
        display: inline-block;
    }
    .theme-icon-moon {
        display: none;
    }
    html.theme-light .theme-icon-sun,
    html:not(.dark) .theme-icon-sun {
        display: none !important;
    }
    html.theme-light .theme-icon-moon,
    html:not(.dark) .theme-icon-moon {
        display: inline-block !important;
    }
</style>

<!-- Immediate Theme Mode Initialization (Zero Flicker) -->
<script>
    // Storage can throw (blocked cookies, some private modes); the theme must still apply and toggle.
    window.siteThemeStorage = {
        get: function (key) { try { return window.localStorage.getItem(key); } catch (e) { return null; } },
        set: function (key, value) { try { window.localStorage.setItem(key, value); } catch (e) {} }
    };

    (function () {
        // Visitors' saved choice only counts while the visitor toggle is enabled; admins always keep theirs.
        var stored = @json($visitorToggle || request()->is('admin', 'admin/*')) ? window.siteThemeStorage.get('keyshop_theme_mode') : null;
        var defaultMode = '{{ $themeMode }}';
        var mode = stored || defaultMode;

        if (mode === 'system') {
            mode = window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light';
        }

        if (mode === 'light') {
            document.documentElement.classList.add('theme-light');
            document.documentElement.classList.remove('dark');
        } else {
            document.documentElement.classList.add('dark');
            document.documentElement.classList.remove('theme-light');
        }
    })();

    window.toggleSiteTheme = function () {
        var isLight = document.documentElement.classList.contains('theme-light');
        if (isLight) {
            document.documentElement.classList.remove('theme-light');
            document.documentElement.classList.add('dark');
            window.siteThemeStorage.set('keyshop_theme_mode', 'dark');
        } else {
            document.documentElement.classList.add('theme-light');
            document.documentElement.classList.remove('dark');
            window.siteThemeStorage.set('keyshop_theme_mode', 'light');
        }
    };
</script>
