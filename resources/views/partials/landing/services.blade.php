<section id="services" class="py-24 bg-surface-raised relative border-t border-line">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <x-section-header split class="mb-16" kicker="خدماتنا المتميزة" icon="key" title="حلول أمان متكاملة لاحتياجاتك."
            :description="'نقدم مجموعة واسعة من الخدمات لضمان حماية ممتلكاتك بأعلى مستويات الجودة والسرعة، على يد أمهر الفنيين في '.$cityName.' وبأحدث الأجهزة.'" />

        <!-- Services Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 lg:gap-8">
            @forelse($services as $service)
                <x-service-card :service="$service" />
            @empty
                <div class="col-span-3 text-center py-12 text-ink-subtle">
                    جاري تحديث قائمة الخدمات...
                </div>
            @endforelse
        </div>

    </div>
</section>
