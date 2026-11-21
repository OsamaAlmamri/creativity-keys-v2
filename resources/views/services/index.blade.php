@extends('layouts.app')

@section('title', ($activeCategory ? $activeCategory->name.' | خدماتنا' : 'خدماتنا').' | '.$site->name())
@section('meta_description', 'جميع خدمات '.$site->name().' في '.$site->city().': برمجة وقص مفاتيح السيارات، فتح السيارات والمنازل المغلقة بدون كسر، الأقفال الذكية والخزائن، مع خدمة طوارئ متنقلة على مدار 24 ساعة.')
@section('canonical', $activeCategory ? route('services.index', ['category' => $activeCategory->slug]) : route('services.index'))

@section('content')
    <section class="relative overflow-hidden border-b border-line bg-surface-raised pt-16 pb-14">
        <div class="orb orb-sage" aria-hidden="true"></div>
        <div class="relative mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <x-breadcrumbs :items="[
                ['label' => 'الرئيسية', 'url' => route('home')],
                ['label' => 'خدماتنا'],
            ]" />

            <div class="max-w-3xl space-y-4">
                <p class="section-badge">
                    <x-icon name="key" class="w-4 h-4" />
                    <span>خدماتنا المتميزة</span>
                </p>
                <h1 class="text-3xl font-extrabold leading-tight text-ink sm:text-5xl">
                    كل خدمات المفاتيح والأقفال في {{ $site->city() }}
                </h1>
                <p class="text-base leading-relaxed text-ink/85 sm:text-lg">
                    من برمجة بصمات السيارات وقص المفاتيح بالليزر إلى فتح الأبواب المغلقة بدون كسر — اختر الخدمة لمعرفة
                    التفاصيل والأسعار التقديرية، أو تواصل معنا مباشرة لنصلك خلال {{ $site->arrivalTime() }}.
                </p>
            </div>

            @if($categories->count() > 1)
                <nav aria-label="تصنيفات الخدمات" class="mt-8 flex flex-wrap gap-2">
                    <a href="{{ route('services.index') }}" @if(! $activeCategory) aria-current="page" @endif
                        class="rounded-full border border-line bg-surface px-4 py-2 text-sm font-semibold text-ink/85 transition-colors hover:bg-surface-hover aria-[current=page]:border-transparent aria-[current=page]:bg-brand aria-[current=page]:font-bold aria-[current=page]:text-on-brand">
                        الكل
                    </a>
                    @foreach($categories as $category)
                        <a href="{{ route('services.index', ['category' => $category->slug]) }}"
                            @if($activeCategory?->is($category)) aria-current="page" @endif
                            class="rounded-full border border-line bg-surface px-4 py-2 text-sm font-semibold text-ink/85 transition-colors hover:bg-surface-hover aria-[current=page]:border-transparent aria-[current=page]:bg-brand aria-[current=page]:font-bold aria-[current=page]:text-on-brand">
                            {{ $category->name }}
                        </a>
                    @endforeach
                </nav>
            @endif
        </div>
    </section>

    <section class="bg-surface py-16" aria-labelledby="services-list-title">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <h2 id="services-list-title" class="sr-only">
                {{ $activeCategory ? 'خدمات '.$activeCategory->name : 'قائمة الخدمات' }}
            </h2>

            @if($services->isNotEmpty())
                <p class="mb-6 text-sm text-ink-muted">{{ $services->count() }} {{ $services->count() === 1 ? 'خدمة' : 'خدمات' }}</p>
                <div class="grid grid-cols-1 gap-6 md:grid-cols-2 lg:grid-cols-3 lg:gap-8">
                    @foreach($services as $service)
                        <x-service-card :service="$service" />
                    @endforeach
                </div>
            @else
                <div class="mx-auto max-w-xl rounded-card border border-line bg-surface-raised p-10 text-center">
                    <x-icon name="key" class="mx-auto mb-4 w-10 h-10 text-accent" />
                    <p class="text-lg font-bold text-ink">لا توجد خدمات معروضة في هذا التصنيف حالياً</p>
                    <p class="mt-2 text-sm text-ink-muted">أخبرنا بما تحتاجه وسنساعدك مباشرة.</p>
                    <x-cta-buttons class="mt-6 justify-center" whatsapp-text="السلام عليكم، أحتاج خدمة مفاتيح" />
                </div>
            @endif

            <!-- Closing call to action -->
            <div class="mt-16 flex flex-col items-center justify-between gap-6 rounded-card border border-line bg-surface-raised p-8 text-center md:flex-row md:text-start">
                <div>
                    <p class="text-xl font-extrabold text-ink">لم تجد ما تبحث عنه؟</p>
                    <p class="mt-1 text-sm text-ink-muted">اتصل بنا أو راسلنا على واتساب، وسيرد عليك فني متخصص فوراً.</p>
                </div>
                <x-cta-buttons class="justify-center" whatsapp-text="السلام عليكم، لدي استفسار عن خدماتكم" />
            </div>
        </div>
    </section>
@endsection
