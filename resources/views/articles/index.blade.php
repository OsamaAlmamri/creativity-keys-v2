@extends('layouts.app')

@section('title', 'المقالات والنصائح التوعوية للأقفال والمفاتيح | ' . ($settings['site_name'] ?? 'مفتاح الإبداع'))
@section('meta_description', 'دليل شامل ومقالات متخصصة في حماية المنازل وبرمجة مفاتيح وبصمات السيارات الحديثة والأقفال الذكية في ' . $site->city() . '.')


@section('content')

    <!-- Breadcrumb & Header Hero -->
    <div class="relative bg-gradient-to-b from-surface-raised via-surface to-surface-raised pt-16 pb-16 border-b border-line">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <x-breadcrumbs :items="[
                ['label' => 'الرئيسية', 'url' => route('home')],
                ['label' => 'المقالات والنصائح'],
            ]" />

            <div class="max-w-3xl space-y-4">
                <div
                    class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-amber-500/10 border border-amber-500/30 text-accent text-xs font-bold">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z" />
                    </svg>
                    مدونة ومكتبة {{ $settings['site_name'] ?? 'مفتاح الإبداع' }}
                </div>
                <h1 class="text-3xl sm:text-5xl font-extrabold text-ink leading-tight">
                    أحدث المقالات والإرشادات الأمنية للأقفال والمفاتيح
                </h1>
                <p class="text-ink/85 text-base leading-relaxed">
                    نشارككم خبرتنا الفنية الممتدة لأكثر من 15 عاماً في حماية المنازل، برمجة مفاتيح السيارات الحديثة،
                    والتعامل الآمن مع مواقف الطوارئ.
                </p>
            </div>

            <!-- Search & Filter Controls -->
            <div class="pt-8">
                <form action="{{ route('articles.index') }}" method="GET"
                    class="flex flex-col sm:flex-row items-center gap-3 max-w-2xl">
                    <div class="relative flex-1 w-full">
                        <input type="text" name="q" value="{{ request('q') }}"
                            placeholder="ابحث في المقالات (مثال: بصمة، برمجة، قفل ذكي)..."
                            class="w-full bg-surface border border-line-strong rounded-2xl px-5 py-3.5 ps-12 text-ink placeholder:text-ink-subtle focus:outline-none focus:border-amber-400 text-sm">
                        <svg class="w-5 h-5 text-ink-subtle absolute start-4 top-1/2 -translate-y-1/2" fill="none"
                            stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                    </div>
                    @if(request('category'))
                        <input type="hidden" name="category" value="{{ request('category') }}">
                    @endif
                    <button type="submit"
                        class="w-full sm:w-auto px-6 py-3.5 rounded-2xl bg-amber-500 hover:bg-amber-400 text-on-brand font-bold text-sm transition-colors shrink-0">
                        بحث
                    </button>
                    @if(request()->hasAny(['q', 'category']))
                        <a href="{{ route('articles.index') }}"
                            class="text-xs text-ink-muted hover:text-ink underline shrink-0">إلغاء الفلترة</a>
                    @endif
                </form>

                <!-- Category Pills -->
                @if($categories->isNotEmpty())
                    <div class="flex flex-wrap items-center gap-2 pt-6">
                        <a href="{{ route('articles.index') }}"
                            class="px-4 py-1.5 rounded-full text-xs font-bold transition-all {{ !request('category') ? 'bg-amber-500 text-on-brand' : 'bg-surface-hover text-ink/85 hover:bg-surface-hover' }}">
                            الكل
                        </a>
                        @foreach($categories as $cat)
                            <a href="{{ route('articles.index', ['category' => $cat]) }}"
                                class="px-4 py-1.5 rounded-full text-xs font-bold transition-all {{ request('category') === $cat ? 'bg-amber-500 text-on-brand' : 'bg-surface-hover text-ink/85 hover:bg-surface-hover' }}">
                                {{ $cat }}
                            </a>
                        @endforeach
                    </div>
                @endif
            </div>

        </div>
    </div>

    <!-- Articles Grid Section -->
    <div class="py-16 bg-surface-raised">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                @forelse($articles as $article)
                    <x-article-card :article="$article" />
                @empty
                    <div class="col-span-full rounded-card border border-line bg-surface py-14 px-6 text-center">
                        <x-icon name="search" class="mx-auto mb-4 w-10 h-10 text-accent" />
                        @if(request()->filled('q') || request()->filled('category'))
                            <p class="text-lg font-bold text-ink">لا توجد مقالات مطابقة لبحثك</p>
                            <p class="mt-2 text-sm text-ink-muted">جرّب كلمات أخرى أو تصفح كل المقالات.</p>
                            <a href="{{ route('articles.index') }}"
                                class="mt-6 inline-flex min-h-11 items-center rounded-full border border-line bg-surface-raised px-6 text-sm font-bold text-ink hover:border-brand">
                                مسح الفلاتر وعرض كل المقالات
                            </a>
                        @else
                            <p class="text-lg font-bold text-ink">لا توجد مقالات منشورة بعد</p>
                        @endif
                    </div>
                @endforelse
            </div>

            <!-- Pagination -->
            <div class="pt-12">
                {{ $articles->links() }}
            </div>

        </div>
    </div>

@endsection