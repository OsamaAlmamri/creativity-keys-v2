<section id="hero"
    class="relative isolate min-h-[90vh] flex items-center justify-center overflow-hidden px-5 pb-20 pt-32 sm:px-8 lg:pt-36 bg-surface-raised">
    <!-- Ambient Orbs Matching Reference Design with Dynamic Theme Glow -->
    <div class="orb orb-sage"></div>
    <div class="orb orb-terracotta"></div>

    <div class="mx-auto grid max-w-7xl items-center gap-14 lg:grid-cols-[1.05fr_0.95fr] w-full relative z-10">

        <!-- Hero Content (Right in RTL) -->
        <div class="max-w-3xl text-center lg:text-start">
            <!-- Section Kicker with Accent Dash Line -->
            <p class="section-kicker">
                <span>{{ $settings['site_tagline'] ?? 'خدمات مفاتيح السيارات والأبواب' }}</span>
            </p>

            <!-- Main Headline -->
            <h1 class="mt-5 text-4xl sm:text-6xl lg:text-7xl font-semibold leading-tight text-ink">
                محل مفاتيح في {{ $cityName }} | <span class="text-brand-primary">{{ $site->name() }}</span>
            </h1>

            <!-- Subtitle Pitch -->
            <p class="mt-7 max-w-xl text-base sm:text-lg leading-8 text-ink/85 mx-auto lg:mx-0">
                إذا كنت تبحث عن اقرب محل مفاتيح من موقعك، نحن نوفر لك خدمات قص وتفصيل المفاتيح، برمجة مفاتيح السيارات،
                وفتح الأبواب المغلقة بدون كسر. نصلك أينما كنت في {{ $cityName }} وأبحر بسرعة واحترافية عالية على مدار 24
                ساعة.
            </p>

            <!-- Calls to action: reach us now, or browse the services -->
            <div class="mt-10 flex flex-wrap items-center justify-center gap-3 lg:justify-start">
                <x-cta-buttons class="justify-center lg:justify-start" call-label="اتصل الآن" whatsapp-label="واتساب"
                    whatsapp-text="السلام عليكم، أحتاج خدمة مفاتيح" />
                <a href="#services"
                    class="inline-flex min-h-12 items-center justify-center rounded-full border border-line bg-surface px-7 text-sm font-bold text-ink shadow-sm transition-all duration-300 hover:border-brand-primary hover:text-brand-primary sm:text-base">
                    اكتشف خدماتنا
                </a>
            </div>

            <!-- Trust row -->
            <ul class="mt-8 flex flex-wrap items-center justify-center gap-x-6 gap-y-3 text-sm text-ink-muted lg:justify-start">
                @if(filled($settings['google_review_rating'] ?? null))
                    <li class="flex items-center gap-2">
                        <x-star-rating :rating="$settings['google_review_rating']" size="w-4 h-4" />
                        <span><strong class="font-bold text-ink">{{ $settings['google_review_rating'] }}</strong> على Google</span>
                    </li>
                @endif
                <li class="flex items-center gap-2">
                    <x-icon name="truck" class="w-4 h-4 text-accent" />
                    <span>نصلك خلال {{ $site->arrivalTime() }}</span>
                </li>
                <li class="flex items-center gap-2">
                    <x-icon name="clock" class="w-4 h-4 text-accent" />
                    <span>طوارئ على مدار 24 ساعة</span>
                </li>
            </ul>
        </div>

        <!-- Hero Visual (Left in RTL): Classic Pure Roman Arch Window Frame -->
        <div
            class="relative mx-auto flex w-full max-w-[560px] justify-center justify-self-center lg:ms-0 lg:justify-self-end">
            <div class="arch-frame arch-frame-large w-full max-w-[560px]">
                <picture>
                    <source srcset="{{ asset('images/store/800_6abfe0cbeabef.webp') }}" type="image/webp">
                    <img src="{{ asset('images/store/800_6abfe0cbeabef.jpg') }}"
                        alt="واجهة محل {{ $settings['site_name'] ?? 'مفتاح الإبداع' }} لنسخ وبرمجة مفاتيح السيارات في {{ $cityName }}"
                        class="h-full w-full object-cover" width="698" height="523" fetchpriority="high">
                </picture>
            </div>
        </div>

    </div>
</section>