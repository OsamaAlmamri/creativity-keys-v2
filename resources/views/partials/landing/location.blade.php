<section id="location" class="py-24 bg-surface px-5 sm:px-8 border-t border-line relative">
    <div class="mx-auto max-w-7xl">

        <x-section-header split kicker="موقعنا على الخريطة" icon="pin" title="موقع المحل وساعات العمل — تفضل بزيارتنا، أو خذنا إليك."
            :description="'تفضل بزيارة اقرب محل مفاتيح من موقعك، أو اطلب خدمتنا المتنقلة لتصلك في كافة أحياء '.$cityName.' على مدار الأسبوع.'" />

        <!-- Split Grid: Map on Right, Info Cards on Left (in RTL) -->
        <div class="mt-12 grid gap-6 lg:grid-cols-12 items-stretch">

            <!-- Map (Right in RTL, 8 of 12 cols). Google Maps loads only when asked (resources/js/public/map-facade.js). -->
            <div class="lg:col-span-8 glass-panel overflow-hidden rounded-card p-2 min-h-[420px] lg:min-h-[520px]">
                <div data-map-facade data-src="{{ $mapEmbedUrl }}" data-title="موقع محل {{ $site->name() }} على خرائط جوجل"
                    class="relative flex h-[420px] w-full flex-col items-center justify-center gap-4 overflow-hidden rounded-tile bg-surface-raised p-6 text-center lg:h-full lg:min-h-[500px]">
                    <div class="absolute inset-0 opacity-40 [background-image:radial-gradient(circle_at_1px_1px,var(--ui-line-strong)_1px,transparent_0)] [background-size:22px_22px]" aria-hidden="true"></div>
                    <span class="relative flex h-16 w-16 items-center justify-center rounded-full bg-brand text-on-brand shadow-brand">
                        <x-icon name="pin" class="w-8 h-8" />
                    </span>
                    <p class="relative max-w-sm text-base font-bold text-ink">
                        {{ filled($settings['address'] ?? null) ? $settings['address'] : $site->name().' — '.$cityName }}
                    </p>
                    <div class="relative flex flex-wrap items-center justify-center gap-3">
                        <button type="button" data-map-load
                            class="inline-flex min-h-11 items-center gap-2 rounded-full border border-line bg-surface px-6 text-sm font-bold text-ink transition-colors hover:border-brand">
                            <x-icon name="map" class="w-4 h-4" />
                            <span>اعرض الخريطة هنا</span>
                        </button>
                        <a href="{{ $directionsUrl }}" target="_blank" rel="noopener noreferrer"
                            class="inline-flex min-h-11 items-center gap-2 rounded-full bg-brand px-6 text-sm font-bold text-on-brand shadow-brand">
                            <x-icon name="external" class="w-4 h-4" />
                            <span>افتح في خرائط جوجل</span>
                        </a>
                    </div>
                    <p class="relative text-xs text-ink-subtle">تُحمَّل الخريطة من Google عند الضغط فقط.</p>
                </div>
            </div>

            <!-- 3 Stacked Info Cards (Left in RTL, 4 of 12 cols) -->
            <div class="lg:col-span-4 grid content-start gap-4">

                <!-- Directions Card -->
                <div class="glass-panel flex flex-col rounded-card p-6 justify-between">
                    <div>
                        <span
                            class="flex h-12 w-12 items-center justify-center rounded-full bg-amber-500/10 text-accent border border-amber-500/20">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                        </span>
                        <h3 class="mt-4 text-lg font-semibold text-ink">الاتجاهات</h3>
                        <p class="mt-2 text-sm leading-7 text-ink-muted">
                            افتح موقعنا على خرائط جوجل واحصل على الاتجاهات مباشرة من هاتفك في خطوة واحدة.
                        </p>
                    </div>
                    <a href="{{ $directionsUrl }}" target="_blank" rel="noopener noreferrer"
                        class="mt-5 inline-flex min-h-11 items-center justify-center gap-2 rounded-full bg-brand-primary hover:brightness-105 px-5 py-3 text-sm font-bold text-on-brand shadow-brand transition-all duration-300">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                        <span>افتح في خرائط جوجل</span>
                    </a>
                </div>

                <!-- Working Hours Card -->
                <div class="glass-panel flex items-start gap-4 rounded-card p-6">
                    <span
                        class="flex h-11 w-11 shrink-0 items-center justify-center rounded-full bg-amber-500/10 text-accent border border-amber-500/20">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </span>
                    <span class="min-w-0">
                        <span
                            class="block text-xs font-bold text-ink">ساعات
                            العمل</span>
                        <span
                            class="mt-1 block text-sm leading-6 text-ink-muted">{{ $site->workingHours() }}</span>
                    </span>
                </div>

                <!-- 24/7 Mobile Service Card -->
                <div class="glass-panel flex items-start gap-4 rounded-card p-6">
                    <span
                        class="flex h-11 w-11 shrink-0 items-center justify-center rounded-full bg-amber-500/10 text-accent border border-amber-500/20">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M13 16V6a1 1 0 00-1-1H4a1 1 0 00-1 1v10a1 1 0 001 1h1m8-1a1 1 0 01-1 1H9m4-1V8a1 1 0 011-1h2.586a1 1 0 01.707.293l3.414 3.414a1 1 0 01.293.707V16a1 1 0 01-1 1h-1m-6-1a1 1 0 001 1h1M5 17a2 2 0 104 0m-4 0a2 2 0 114 0m6 0a2 2 0 104 0m-4 0a2 2 0 114 0" />
                        </svg>
                    </span>
                    <span class="min-w-0">
                        <span
                            class="block text-xs font-bold text-ink">خدمة
                            متنقلة 24/7</span>
                        <span class="mt-1 block text-sm leading-6 text-ink-muted">نصل إليك في حالات
                            الطوارئ على مدار الساعة بكافة أحياء {{ $cityName }}</span>
                    </span>
                </div>

            </div>

        </div>

    </div>
</section>