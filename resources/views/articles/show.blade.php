@extends('layouts.app')

@section('title', ($article->meta_title ?: $article->title) . ' | ' . ($settings['site_name'] ?? 'مفتاح الإبداع'))
@if($isPreview ?? false)
    @section('robots', 'noindex, nofollow')
@endif
@section('meta_description', $article->meta_description ?: ($article->excerpt ?: \Illuminate\Support\Str::limit(strip_tags($article->content), 160)))
@section('og_type', 'article')
@section('og_image', $article->image_url)

@section('schema')
    @php
        $blogPosting = [
            '@context' => 'https://schema.org',
            '@type' => 'BlogPosting',
            'mainEntityOfPage' => ['@type' => 'WebPage', '@id' => route('articles.show', $article->slug)],
            'headline' => $article->title,
            'description' => $article->excerpt ?: \Illuminate\Support\Str::limit(strip_tags($article->content), 160),
            'image' => $article->image_url,
            'datePublished' => ($article->published_at ?? $article->created_at)->toIso8601String(),
            'dateModified' => $article->updated_at->toIso8601String(),
            'author' => ['@type' => 'Organization', 'name' => $site->name(), 'url' => route('home')],
            'publisher' => ['@type' => 'Organization', 'name' => $site->name(), 'url' => route('home')],
        ];

        if (filled($article->category)) {
            $blogPosting['articleSection'] = $article->category;
        }
    @endphp
    <script type="application/ld+json">{!! json_encode($blogPosting, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG) !!}</script>
@endsection

@section('content')

    <article class="py-12 bg-surface-raised">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">

            <x-breadcrumbs class="" :items="[
                ['label' => 'الرئيسية', 'url' => route('home')],
                ['label' => 'المقالات والنصائح', 'url' => route('articles.index')],
                ['label' => $article->title],
            ]" />

            <!-- Article Header -->
            <header class="space-y-4">
                <div class="flex flex-wrap items-center gap-3">
                    <span
                        class="px-3 py-1 rounded-full bg-amber-500/10 border border-amber-500/30 text-accent text-xs font-bold">
                        {{ $article->category }}
                    </span>
                    <span class="text-ink-subtle">•</span>
                    <span class="text-xs text-ink-muted tabular-nums">
                        نُشر في:
                        {{ $article->published_at ? $article->published_at->format('Y-m-d') : $article->created_at->format('Y-m-d') }}
                    </span>
                    <span class="text-ink-subtle">•</span>
                    <span class="text-xs text-ink-muted tabular-nums">{{ $article->read_time }}</span>
                    <span class="text-ink-subtle">•</span>
                    <span class="text-xs text-ink-muted tabular-nums">{{ $article->views_count }} مشاهدة</span>
                </div>

                <h1 class="text-2xl sm:text-4xl lg:text-5xl font-extrabold text-ink leading-tight">
                    {{ $article->title }}
                </h1>

                @if(filled($article->excerpt))
                    <!-- Excerpt Highlight Box -->
                    <p class="p-5 rounded-2xl bg-surface border-s-4 border-amber-400 text-ink/85 text-sm sm:text-base leading-relaxed">
                        {{ $article->excerpt }}
                    </p>
                @endif
            </header>

            <!-- Featured Cover Image -->
            <div class="rounded-3xl overflow-hidden border border-line shadow-2xl h-80 sm:h-96 w-full bg-surface">
                <img src="{{ $article->image_url }}" alt="{{ $article->title }}" fetchpriority="high"
                    class="w-full h-full object-cover">
            </div>

            @if($isPreview ?? false)
                <div role="status" class="p-4 rounded-2xl bg-amber-500/10 border border-amber-500/40 text-amber-300 text-sm font-bold">
                    معاينة خاصة: هذا المقال {{ $article->isScheduled() ? 'مجدول للنشر في '.$article->published_at->format('Y-m-d H:i') : 'غير منشور بعد' }} ولا يظهر للزوار.
                </div>
            @endif

            <!-- Article Body Content -->
            <div
                class="article-content max-w-none text-ink/85 text-base sm:text-lg leading-relaxed pt-4 font-normal">
                {{-- Sanitised (allow-listed tags only) by ArticleContent; legacy plain text becomes paragraphs. --}}
                {!! \App\Support\ArticleContent::render($article->content) !!}
            </div>

            <!-- Share & Tag Section -->
            <div class="pt-8 border-t border-line flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div class="flex items-center gap-2">
                    <span class="text-xs font-bold text-ink-muted">مشاركة المقال:</span>
                    <a href="https://wa.me/?text={{ urlencode($article->title . ' - ' . url()->current()) }}"
                        target="_blank"
                        class="p-2 rounded-xl bg-emerald-600/20 hover:bg-emerald-600 text-emerald-400 hover:text-white transition-colors"
                        title="مشاركة عبر واتساب">
                        <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24">
                            <path
                                d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981zm11.387-5.464c-.074-.124-.272-.198-.57-.347-.297-.149-1.758-.868-2.031-.967-.272-.099-.47-.149-.669.149-.198.297-.768.967-.941 1.165-.173.198-.347.223-.644.074-.297-.149-1.255-.462-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.297-.347.446-.521.151-.172.2-.296.3-.495.099-.198.05-.372-.025-.521-.075-.148-.669-1.611-.916-2.206-.242-.579-.487-.501-.669-.51l-.57-.01c-.198 0-.52.074-.792.372s-1.04 1.016-1.04 2.479 1.065 2.876 1.213 3.074c.149.198 2.095 3.2 5.076 4.487.709.306 1.263.489 1.694.626.712.226 1.36.194 1.872.118.571-.085 1.758-.719 2.006-1.413.248-.695.248-1.29.173-1.414z" />
                        </svg>
                    </a>
                    <a href="https://twitter.com/intent/tweet?text={{ urlencode($article->title) }}&url={{ urlencode(url()->current()) }}"
                        target="_blank" class="p-2 rounded-xl bg-surface-hover hover:bg-surface-hover text-ink transition-colors"
                        title="مشاركة عبر تويتر / X">
                        <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24">
                            <path
                                d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z" />
                        </svg>
                    </a>
                </div>

                <a href="{{ route('articles.index') }}" class="inline-flex items-center gap-1.5 text-xs font-bold text-accent hover:underline">
                    <x-icon name="chevron-right" class="w-4 h-4" />
                    <span>العودة لجميع المقالات والنصائح</span>
                </a>
            </div>

            <!-- Locksmith Author Box -->
            <div class="p-6 rounded-3xl bg-surface border border-line flex items-center gap-4">
                <div
                    class="w-14 h-14 rounded-2xl bg-gradient-to-tr from-amber-500 to-yellow-300 text-on-brand flex items-center justify-center font-extrabold shrink-0 shadow-lg shadow-amber-500/20">
                    <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z" />
                    </svg>
                </div>
                <div>
                    <p class="text-sm font-bold text-ink mb-0.5">فريق فنيي
                        {{ $settings['site_name'] ?? 'مفتاح الإبداع' }}
                    </p>
                    <p class="text-xs text-ink-muted leading-relaxed">
                        نخبة من أمهر فنيي فتح الأقفال وبرمجة مفاتيح السيارات في {{ $site->city() }} بخبرة
                        تتجاوز {{ $settings['years_experience'] ?? '15' }} عاماً. نهدف من خلال هذه المقالات إلى إثراء
                        المحتوى التوعوي وحماية ممتلكاتكم.
                    </p>
                </div>
            </div>

            <!-- Emergency CTA Inside Article -->
            <div
                class="p-8 rounded-3xl bg-gradient-to-r from-amber-600 via-amber-500 to-yellow-500 text-on-brand flex flex-col sm:flex-row items-center justify-between gap-6 shadow-2xl">
                <div>
                    <h2 class="text-xl sm:text-2xl font-extrabold mb-1">هل تواجه موقف طوارئ الآن؟</h2>
                    <p class="text-xs sm:text-sm font-bold opacity-90">انقفل باب منزلك أو فقدت مفتاح سيارتك؟ نصلك خلال
                        {{ $site->arrivalTime() }} أينما كنت في {{ $site->city() }}.
                    </p>
                </div>
                <div class="flex items-center gap-3 shrink-0">
                    <a href="{{ $site->telUrl() }}"
                        class="px-6 py-3.5 rounded-2xl bg-surface-raised text-ink font-extrabold text-sm hover:bg-surface transition-colors shadow-lg">
                        اتصال طوارئ 24/7
                    </a>
                    <a href="{{ $site->whatsappUrl('مرحباً، قرأت مقال: ' . $article->title . ' وأحتاج خدمة فنية') }}"
                        target="_blank"
                        class="px-5 py-3.5 rounded-2xl bg-emerald-700 text-white font-bold text-sm hover:bg-emerald-600 transition-colors shadow-lg">
                        واتساب
                    </a>
                </div>
            </div>

            <!-- Related Articles -->
            @if($relatedArticles->isNotEmpty())
                <div class="pt-8 space-y-6">
                    <h2 class="text-xl font-extrabold text-ink">مقالات ذات صلة قد تهمك:</h2>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        @foreach($relatedArticles as $rel)
                            <div
                                class="bg-surface border border-line rounded-2xl overflow-hidden hover:border-amber-500/40 transition-all group flex flex-col justify-between hover-brand-card">
                                <div class="h-40 overflow-hidden bg-surface-raised">
                                    <img src="{{ $rel->image_url }}" alt="{{ $rel->title }}" loading="lazy"
                                        class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                                </div>
                                <div class="p-4 space-y-2">
                                    <span class="text-[10px] px-2 py-0.5 rounded bg-surface-hover text-accent font-bold">
                                        {{ $rel->category }}
                                    </span>
                                    <h3
                                        class="text-xs font-bold text-ink group-hover:text-accent transition-colors line-clamp-2">
                                        <a href="{{ route('articles.show', $rel->slug) }}">
                                            {{ $rel->title }}
                                        </a>
                                    </h3>
                                </div>
                                <div class="p-4 pt-0">
                                    <a href="{{ route('articles.show', $rel->slug) }}"
                                        class="text-[11px] font-bold text-accent hover:underline">
                                        قراءة المقال ←
                                    </a>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

        </div>
    </article>

@endsection