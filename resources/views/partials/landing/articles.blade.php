@if((\App\Models\Setting::get('show_home_articles', '1') == '1') && isset($latestArticles) && $latestArticles->isNotEmpty())
<section id="articles" class="py-24 bg-surface border-t border-line">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <x-section-header split class="mb-16" kicker="المدونة والتوعية الأمنية" icon="newspaper" title="نصائح وإرشادات الأقفال والمفاتيح"
            description="تعرف على أحدث طرق الحماية الأمنية، كيفية التصرف عند فقدان مفاتيح السيارات، ومقارنات الأقفال الذكية.">
            <x-slot:aside>
                <a href="{{ route('articles.index') }}" class="inline-flex items-center gap-2 px-6 py-3.5 rounded-2xl bg-surface-hover hover:bg-surface-hover text-ink font-bold text-xs transition-colors border border-line-strong shrink-0">
                    <span>عرض كافة المقالات</span>
                    <x-icon name="chevron-left" class="w-4 h-4" />
                </a>
            </x-slot:aside>
        </x-section-header>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            @foreach($latestArticles as $art)
                <x-article-card :article="$art" />
            @endforeach
        </div>
    </div>
</section>
@endif
