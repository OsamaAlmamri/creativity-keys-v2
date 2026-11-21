<section id="services" class="py-24 bg-surface-raised relative border-t border-line">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <x-section-header split class="mb-16" kicker="خدماتنا المتميزة" icon="key" title="حلول أمان متكاملة لاحتياجاتك."
            :description="'نقدم مجموعة واسعة من الخدمات لضمان حماية ممتلكاتك بأعلى مستويات الجودة والسرعة، على يد أمهر الفنيين في '.$cityName.' وبأحدث الأجهزة.'" />

        <!-- Services Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 lg:gap-8">
            @forelse($services as $service)
                <x-service-card :service="$service" />
            @empty
                <div class="col-span-full rounded-card border border-line bg-surface p-10 text-center">
                    <p class="font-bold text-ink">تواصل معنا لمعرفة الخدمات المتاحة</p>
                    <x-cta-buttons class="mt-5 justify-center" whatsapp-text="السلام عليكم، أحتاج خدمة مفاتيح" />
                </div>
            @endforelse
        </div>

        <div class="mt-12 text-center">
            <a href="{{ route('services.index') }}"
                class="inline-flex min-h-12 items-center gap-2 rounded-full border border-line bg-surface px-7 text-sm font-bold text-ink transition-colors hover:border-brand hover:text-accent">
                <span>عرض كل الخدمات</span>
                <x-icon name="chevron-left" class="w-4 h-4" />
            </a>
        </div>

    </div>
</section>
