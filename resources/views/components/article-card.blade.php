@props([
    'article',
    'showDate' => true,
    'showExcerpt' => true,
    'showViews' => true,
])

<article {{ $attributes->merge(['class' => 'bg-surface border border-line rounded-3xl overflow-hidden shadow-xl hover:border-amber-500/40 hover:shadow-2xl transition-all duration-300 flex flex-col justify-between group hover-brand-card']) }}>
    <div>
        <!-- Cover Image & Badge -->
        <div class="relative h-48 sm:h-52 overflow-hidden bg-surface">
            <img src="{{ $article->image_url }}" alt="{{ $article->title }}" loading="lazy" decoding="async" width="800" height="450" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700">
            <div class="absolute inset-0 bg-gradient-to-t from-slate-950/80 via-transparent to-transparent"></div>
            @if(!empty($article->category))
                <span class="absolute top-4 start-4 px-3 py-1 rounded-full bg-surface/90 backdrop-blur-md text-accent border border-line-strong text-xs font-bold">
                    {{ $article->category }}
                </span>
            @endif
        </div>

        <!-- Content -->
        <div class="p-6 space-y-2.5">
            <div class="flex items-center gap-3 text-xs text-ink-muted tabular-nums">
                @if($showDate)
                    <span>{{ $article->published_at ? $article->published_at->format('Y-m-d') : $article->created_at->format('Y-m-d') }}</span>
                    <span>•</span>
                @endif
                <span>{{ $article->read_time }}</span>
            </div>

            <h3 class="text-base sm:text-lg font-bold text-ink group-hover:text-accent transition-colors line-clamp-2 leading-snug">
                <a href="{{ route('articles.show', $article->slug) }}">
                    {{ $article->title }}
                </a>
            </h3>

            @if($showExcerpt && !empty($article->excerpt))
                <p class="text-xs text-ink-muted leading-relaxed line-clamp-2">
                    {{ $article->excerpt }}
                </p>
            @endif
        </div>
    </div>

    <!-- Read More Footer -->
    <div class="px-6 pb-6 pt-4 border-t border-line flex items-center justify-between">
        <a href="{{ route('articles.show', $article->slug) }}" class="inline-flex items-center gap-1.5 text-xs font-bold text-accent group-hover:text-amber-300 transition-colors">
            <span>قراءة المقال</span>
            <x-icon name="chevron-left" class="w-3.5 h-3.5 group-hover:-translate-x-0.5 transition-transform" />
        </a>
        @if($showViews)
            <span class="text-[11px] text-ink-subtle tabular-nums">{{ $article->views_count }} مشاهدة</span>
        @endif
    </div>
</article>
