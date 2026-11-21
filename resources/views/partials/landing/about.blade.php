<section id="about" class="py-24 bg-surface border-t border-line relative overflow-hidden">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">

            <!-- About Media (Left in RTL): Architectural Arched Frame -->
            <div class="lg:col-span-5 order-2 lg:order-1">
                <div class="relative mx-auto max-w-md lg:max-w-none">
                    <div
                        class="relative rounded-card overflow-hidden border-2 border-line bg-surface-raised shadow-2xl group">
                        <x-store-image src="/images/store/800_6abfe0ca2391c.jpg" width="800" height="600"
                            sizes="(min-width: 1024px) 40vw, 100vw" class="w-full h-[450px] object-cover group-hover:scale-105 transition-transform duration-700"
                            alt="معرض ريموتات ومفاتيح السيارات الحديثة داخل محل مفتاح الإبداع في {{ $cityName }}" />
                        <div class="absolute inset-0 bg-gradient-to-t from-surface-raised via-slate-950/20 to-transparent">
                        </div>

                        <div
                            class="absolute bottom-6 inset-x-6 p-4 rounded-2xl bg-surface/95 backdrop-blur-md border border-line shadow-xl">
                            <div class="flex items-center gap-3">
                                <div
                                    class="w-11 h-11 rounded-xl bg-amber-500 text-on-brand flex items-center justify-center font-extrabold shrink-0">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                                    </svg>
                                </div>
                                <div>
                                    <p class="text-ink font-bold text-sm">معدات تشخيص وبرمجة معتمدة</p>
                                    <p class="text-xs text-ink-muted">أجهزة قص ليزر إيطالية وألمانية دقيقة بنسبة 100%
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- About Story (Right in RTL) -->
            <div class="lg:col-span-7 space-y-6 order-1 lg:order-2">
                <x-section-header kicker="من نحن" icon="info" title="فريق خبير يضمن لك راحة البال." />

                <p class="text-ink/85 text-base sm:text-lg leading-relaxed">
                    محل <strong>{{ $settings['site_name'] ?? 'مفتاح الإبداع' }}</strong> هو وجهتك الموثوقة الأولى في
                    {{ $cityName }}. إذا كنت تحتاج إلى اقرب محل مفاتيح لخدمتك بشكل طارئ، فإن فريقنا المتنقل يغطي كافة
                    الأحياء لتقديم خدمات نسخ المفاتيح، إصلاح وبرمجة مفاتيح السيارات، وتركيب الأقفال بأحدث الأجهزة
                    المتطورة وبدون أي كسر.
                </p>

                <!-- Numbered Quiet Details Cards (01, 02) -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-3">
                    <div class="p-5 rounded-2xl bg-surface-raised border border-line space-y-2">
                        <span class="text-2xl font-extrabold text-accent tabular-nums block">01</span>
                        <h3 class="text-sm font-bold text-ink">دقة واحترافية متناهية</h3>
                        <p class="text-xs text-ink-muted leading-relaxed">
                            استخدام أحدث أجهزة الليزر الرقمية الإيطالية لقص المفاتيح وبرمجة كمبيوتر السيارات بدقة 100%.
                        </p>
                    </div>

                    <div class="p-5 rounded-2xl bg-surface-raised border border-line space-y-2">
                        <span class="text-2xl font-extrabold text-accent tabular-nums block">02</span>
                        <h3 class="text-sm font-bold text-ink">رضاك وثقتك غايتنا</h3>
                        <p class="text-xs text-ink-muted leading-relaxed">
                            رضاك هدفنا الأول وثقتك وسام نعتز به في كل خدمة نقدمها، مع ضمان شامل وأسعار واضحة ومنافسة.
                        </p>
                    </div>
                </div>

                <!-- Trust Points List -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 pt-2 text-xs font-semibold text-ink/85">
                    <div class="flex items-center gap-2.5">
                        <svg class="w-4 h-4 text-emerald-400 shrink-0" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                                d="M5 13l4 4L19 7" />
                        </svg>
                        <span>ورش متنقلة تصلك إلى أي حي خلال {{ $site->arrivalTime() }}</span>
                    </div>
                    <div class="flex items-center gap-2.5">
                        <svg class="w-4 h-4 text-emerald-400 shrink-0" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                                d="M5 13l4 4L19 7" />
                        </svg>
                        <span>فتح أقفال بدون أي تجريح أو كسر للكوالين والأبواب</span>
                    </div>
                </div>

            </div>

        </div>
    </div>
</section>