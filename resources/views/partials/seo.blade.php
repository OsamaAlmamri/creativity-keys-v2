@php
    $siteName = $site->name();
    $siteTagline = $settings['site_tagline'] ?? 'قص وبرمجة المفاتيح الذكية';
    $cityName = $site->city();
    $defaultDesc = $settings['meta_description'] ?? ("أفضل خدمات قص وبرمجة مفاتيح وبصمات السيارات وفتح الأقفال المغلقة للطوارئ بدون كسر على مدار 24 ساعة في {$cityName}.");

    // @section('x', $value) already HTML-escapes $value; decode once so {{ }} below escapes exactly once.
    $section = fn (string $name, ?string $default = null) => View::hasSection($name)
        ? html_entity_decode((string) View::getSection($name), ENT_QUOTES | ENT_HTML5, 'UTF-8')
        : $default;

    $title = $section('title', "{$siteName} | {$siteTagline} في {$cityName}");
    // Pages append the site name, and some saved meta titles already end with it: keep each part once.
    $title = implode(' | ', array_values(array_unique(array_filter(array_map('trim', explode('|', $title))))));
    $description = $section('meta_description', $defaultDesc);
    $ogType = $section('og_type', 'website');

    // Canonical: the page URL without tracking/filter parameters, but keep pagination.
    $page = (int) request()->query('page', 1);
    $canonicalUrl = $section('canonical', url()->current().($page > 1 ? '?page='.$page : ''));

    // OG image (absolute URL); the local branded image unless one is configured.
    $defaultOgImage = ! empty($settings['og_image']) ? $settings['og_image'] : asset('images/og-image.jpg');
    $ogImage = $section('og_image', $defaultOgImage);
    $ogImageUrl = Str::startsWith($ogImage, ['http://', 'https://']) ? $ogImage : url($ogImage);

    // Keywords
    $defaultKeywords = ! empty($settings['meta_keywords'])
        ? $settings['meta_keywords']
        : "قص مفاتيح {$cityName}, برمجة مفاتيح سيارات {$cityName}, فتح ابواب منازل طوارئ, فتح سيارات مقفلة, صب مفاتيح, اقفال ذكية {$cityName}, مفاتيح سيارات مشفرة, ريموت بصمة, نجار فتح اقفال 24 ساعة";
    $keywords = $section('keywords', $defaultKeywords);

    // Robots Directive
    $configuredRobots = $section('robots', $settings['seo_robots'] ?? 'index, follow');
    $robotsDirective = $configuredRobots;
    if (str_starts_with(trim($configuredRobots), 'index') && ! str_contains($configuredRobots, 'max-image-preview')) {
        $robotsDirective .= ', max-image-preview:large, max-snippet:-1, max-video-preview:-1';
    }

    $address = trim((string) ($settings['address'] ?? ''));
    $lat = $settings['map_latitude'] ?? '21.543333';
    $lng = $settings['map_longitude'] ?? '39.172778';
    // ISO 3166-2 region for the configured city (omitted when unknown rather than guessed).
    $geoRegion = match (true) {
        in_array($cityName, ['الرياض', 'الخرج'], true) => 'SA-01',
        in_array($cityName, ['جدة', 'مكة', 'مكة المكرمة', 'الطائف', 'رابغ'], true) => 'SA-02',
        in_array($cityName, ['المدينة', 'المدينة المنورة', 'ينبع'], true) => 'SA-03',
        in_array($cityName, ['الدمام', 'الخبر', 'الظهران', 'الأحساء', 'الجبيل', 'القطيف'], true) => 'SA-04',
        default => null,
    };

    // Favicon & Logo & Alternate name
    $faviconUrl = ! empty($settings['site_favicon']) ? $settings['site_favicon'] : null;
    $siteLogo = ! empty($settings['site_logo']) ? url($settings['site_logo']) : null;
    $alternateName = ! empty($settings['seo_alternate_name']) ? $settings['seo_alternate_name'] : "محل {$siteName} لقص وبرمجة المفاتيح وفتح الأقفال";

    // Social accounts for schema sameAs
    $socials = array_values(array_filter([
        $settings['social_twitter'] ?? null,
        $settings['social_instagram'] ?? null,
        $settings['social_tiktok'] ?? null,
        $settings['social_telegram'] ?? null,
        $settings['social_snapchat'] ?? null,
        $settings['social_facebook'] ?? null,
        $settings['social_youtube'] ?? null,
        $settings['social_linkedin'] ?? null,
    ]));

    $localBusiness = array_filter([
        '@context' => 'https://schema.org',
        '@type' => 'Locksmith',
        '@id' => route('home').'#localbusiness',
        'name' => $siteName,
        'alternateName' => $alternateName,
        'description' => $defaultDesc,
        'url' => route('home'),
        'telephone' => $site->phoneE164(),
        'priceRange' => '$$',
        'image' => $ogImageUrl,
        'logo' => $siteLogo,
        'sameAs' => $socials ?: null,
        'address' => array_filter([
            '@type' => 'PostalAddress',
            'streetAddress' => $address !== '' ? $address : null,
            'addressLocality' => $cityName,
            'addressCountry' => 'SA',
        ]),
        'geo' => ['@type' => 'GeoCoordinates', 'latitude' => (float) $lat, 'longitude' => (float) $lng],
        'openingHoursSpecification' => [[
            '@type' => 'OpeningHoursSpecification',
            'dayOfWeek' => ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'],
            'opens' => '00:00',
            'closes' => '23:59',
        ]],
        'areaServed' => ['@type' => 'City', 'name' => $cityName],
        'currenciesAccepted' => 'SAR',
        'paymentAccepted' => 'Cash, Credit Card, Mada, Apple Pay',
        // Only real, approved reviews (see the composer in AppServiceProvider).
        'aggregateRating' => ($reviewCount ?? 0) > 0 ? [
            '@type' => 'AggregateRating',
            'ratingValue' => number_format((float) $averageRating, 1),
            'reviewCount' => (string) $reviewCount,
            'bestRating' => '5',
            'worstRating' => '1',
        ] : null,
    ], fn ($value) => $value !== null);
@endphp

<!-- Basic Meta & Title -->
<title>{{ $title }}</title>
<meta name="description" content="{{ $description }}">
@if(!empty($keywords))
    <meta name="keywords" content="{{ $keywords }}">
@endif
<meta name="author" content="{{ $siteName }}">
<meta name="robots" content="{{ $robotsDirective }}">
<link rel="canonical" href="{{ $canonicalUrl }}">

@if(!empty($settings['google_site_verification']))
    <meta name="google-site-verification" content="{{ $settings['google_site_verification'] }}">
@endif

<!-- Favicon & Touch Icons -->
@if(!empty($faviconUrl))
    <link rel="icon" href="{{ $faviconUrl }}">
    <link rel="apple-touch-icon" href="{{ $faviconUrl }}">
@else
    <link rel="icon" href="{{ asset('favicon.ico') }}">
    <link rel="apple-touch-icon" href="{{ asset('apple-touch-icon.png') }}">
@endif
<link rel="icon" type="image/png" sizes="32x32" href="{{ asset('favicon-32x32.png') }}">
<link rel="icon" type="image/png" sizes="16x16" href="{{ asset('favicon-16x16.png') }}">

<!-- Local & Geo SEO for Saudi Arabia / City -->
@if($geoRegion)
    <meta name="geo.region" content="{{ $geoRegion }}">
@endif
<meta name="geo.placename" content="{{ $cityName }}، المملكة العربية السعودية">
<meta name="geo.position" content="{{ $lat }};{{ $lng }}">
<meta name="ICBM" content="{{ $lat }}, {{ $lng }}">

<!-- Open Graph / Facebook / WhatsApp / LinkedIn -->
<meta property="og:site_name" content="{{ $siteName }}">
<meta property="og:locale" content="ar_SA">
<meta property="og:type" content="{{ $ogType }}">
<meta property="og:url" content="{{ $canonicalUrl }}">
<meta property="og:title" content="{{ $title }}">
<meta property="og:description" content="{{ $description }}">
<meta property="og:image" content="{{ $ogImageUrl }}">
<meta property="og:image:width" content="1200">
<meta property="og:image:height" content="630">
<meta property="og:image:alt" content="{{ $title }}">

<!-- Twitter Cards -->
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="{{ $title }}">
<meta name="twitter:description" content="{{ $description }}">
<meta name="twitter:image" content="{{ $ogImageUrl }}">

<!-- Google Analytics (GA4) -->
@if(!empty($settings['google_analytics_id']))
    <script async src="https://www.googletagmanager.com/gtag/js?id={{ $settings['google_analytics_id'] }}"></script>
    <script>
        window.dataLayer = window.dataLayer || [];
        function gtag() { dataLayer.push(arguments); }
        gtag('js', new Date());
        gtag('config', '{{ $settings['google_analytics_id'] }}');
    </script>
@endif

<!-- Schema.org: LocalBusiness & Locksmith Rich Snippet (JSON-LD) -->
<script type="application/ld+json">{!! json_encode($localBusiness, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG) !!}</script>

@yield('schema')