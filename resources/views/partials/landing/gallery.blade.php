<section id="gallery" class="py-24 bg-slate-100/70 dark:bg-slate-950 px-5 sm:px-8 border-t border-slate-200 dark:border-slate-800/80 relative overflow-hidden transition-colors duration-300">
    <div class="mx-auto max-w-7xl">

        <x-section-header split kicker="معرض الصور والأعمال" icon="image" title="لمحة من داخل محلنا وأحدث أجهزتنا."
            :description="'تصفّح صورًا حقيقية من داخل محل '.$site->name().': أجهزة نسخ وبرمجة المفاتيح، معدات تشخيص السيارات، وعرض شامل لمفاتيح جميع الماركات. اضغط على أي صورة لعرضها بحجم أكبر.'" />

        <!-- Filter Categories Tabs -->
        @if($galleryCategories->isNotEmpty() && $galleryCategories->count() > 1)
            <div class="flex flex-wrap items-center gap-2 pt-8" id="gallery-filters" role="group" aria-label="تصنيفات المعرض">
                <button type="button" data-filter="all" aria-pressed="true"
                    class="px-5 py-2.5 rounded-full text-xs sm:text-sm font-semibold transition-all duration-200 cursor-pointer border shadow-xs bg-white dark:bg-slate-900 text-slate-700 dark:text-slate-300 border-slate-200 dark:border-slate-800 hover:bg-slate-100 dark:hover:bg-slate-800 aria-pressed:bg-brand-primary aria-pressed:text-slate-950 aria-pressed:border-transparent aria-pressed:font-bold">
                    الكل ({{ $galleryItems->count() }})
                </button>
                @foreach($galleryCategories as $category)
                    <button type="button" data-filter="{{ $category }}" aria-pressed="false"
                        class="px-5 py-2.5 rounded-full text-xs sm:text-sm font-semibold transition-all duration-200 cursor-pointer border shadow-xs bg-white dark:bg-slate-900 text-slate-700 dark:text-slate-300 border-slate-200 dark:border-slate-800 hover:bg-slate-100 dark:hover:bg-slate-800 aria-pressed:bg-brand-primary aria-pressed:text-slate-950 aria-pressed:border-transparent aria-pressed:font-bold">
                        {{ $category }}
                    </button>
                @endforeach
            </div>
        @endif

        <!-- Gallery Grid with Enhanced Light & Dark Mode Design -->
        <div class="mt-10 grid gap-5 sm:grid-cols-2 lg:grid-cols-3" id="gallery-grid">
            @forelse($galleryItems as $index => $item)
                @php
                    $thumbWebp = preg_replace('/800_([a-zA-Z0-9_\-]+)\.(jpg|jpeg|png)$/i', '400_$1.webp', $item->image_url);
                    $thumbJpg = preg_replace('/800_([a-zA-Z0-9_\-]+)\.(jpg|jpeg|png)$/i', '400_$1.jpg', $item->image_url);
                    $hasThumbWebp = file_exists(public_path(ltrim($thumbWebp, '/')));
                    $hasThumbJpg = file_exists(public_path(ltrim($thumbJpg, '/')));
                    $cardImgSrc = $hasThumbJpg ? asset($thumbJpg) : $item->image_url;
                @endphp
                <figure
                    class="gallery-item glass-panel group relative overflow-hidden rounded-[1.8rem] p-2.5 transition-all duration-300 hover:-translate-y-1.5 hover:shadow-xl focus-within:ring-2 focus-within:ring-amber-500/70"
                    data-gallery-src="{{ $item->image_url }}"
                    data-gallery-title="{{ $item->title }}"
                    data-gallery-desc="{{ $item->description ?? '' }}"
                    data-gallery-category="{{ $item->category }}"
                    data-category="{{ $item->category }}">
                    
                    <!-- Clean, crystal-clear image container with subtle hover overlay -->
                    <div class="relative overflow-hidden rounded-[1.4rem] aspect-[4/3] bg-slate-200 dark:bg-slate-800">
                        <picture>
                            @if($hasThumbWebp)
                                <source srcset="{{ asset($thumbWebp) }}" type="image/webp">
                            @endif
                            <img alt="{{ $item->title }}" loading="lazy" width="400" height="300"
                                class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105"
                                src="{{ $cardImgSrc }}">
                        </picture>

                        <!-- Subtle hover veil with zoom icon (only visible on hover) -->
                        <div aria-hidden="true" class="absolute inset-0 bg-slate-950/30 opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex items-center justify-center">
                            <div class="w-12 h-12 rounded-full bg-white/90 dark:bg-slate-900/90 text-slate-800 dark:text-white flex items-center justify-center shadow-lg transform scale-75 group-hover:scale-100 transition-transform duration-300">
                                <svg class="w-5 h-5 stroke-[2.5]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0zM10 7v6m3-3H7" />
                                </svg>
                            </div>
                        </div>

                        <!-- Pill Category Badge (Clean contrast) -->
                        <div class="absolute top-3 start-3">
                            <span class="rounded-full bg-white/90 dark:bg-slate-900/90 backdrop-blur-md px-3 py-1 text-xs font-bold text-slate-800 dark:text-amber-400 border border-slate-200/80 dark:border-slate-700/60 shadow-xs">
                                {{ $item->category }}
                            </span>
                        </div>
                    </div>

                    <!-- Clean Typography Card Footer (High contrast in Light & Dark modes) -->
                    <figcaption class="px-3 pt-3 pb-1 flex flex-col gap-1">
                        <h3 class="text-slate-900 dark:text-white font-bold text-sm sm:text-base leading-snug group-hover:text-amber-600 dark:group-hover:text-amber-400 transition-colors">
                            {{ $item->title }}
                        </h3>
                        @if($item->description)
                            <p class="text-xs text-slate-500 dark:text-slate-400 line-clamp-1">
                                {{ $item->description }}
                            </p>
                        @endif
                    </figcaption>

                    <!-- The whole card opens the lightbox -->
                    <button type="button" data-gallery-open class="absolute inset-0 z-10 cursor-pointer rounded-[1.8rem] focus:outline-none"
                        aria-label="عرض الصورة: {{ $item->title }}"></button>
                </figure>
            @empty
                <div class="col-span-full text-center py-16 text-slate-500">
                    جاري تحديث معرض الصور والأعمال...
                </div>
            @endforelse
        </div>
    </div>
</section>

<!-- Lightbox Modal matching reference website with keyboard navigation & counter -->
<div id="galleryLightbox" class="gallery-lightbox" role="dialog" aria-modal="true" aria-label="عرض صور المحل" hidden>
    <!-- Close button -->
    <button type="button" id="galleryClose" class="gallery-lightbox-close" aria-label="إغلاق الصورة">
        <x-icon name="close" class="w-6 h-6" />
    </button>

    <!-- Previous: right side in RTL -->
    <button type="button" id="galleryPrev" class="gallery-lightbox-nav gallery-lightbox-prev" aria-label="الصورة السابقة">
        <x-icon name="chevron-right" class="w-6 h-6" />
    </button>

    <!-- Main Content Container -->
    <div class="gallery-lightbox-content flex flex-col items-center max-w-full max-h-full px-4 select-none">
        <img id="galleryLightboxImg" alt="" class="gallery-lightbox-img">

        <div class="mt-4 flex flex-col sm:flex-row items-center justify-between gap-3 max-w-3xl w-full px-2">
            <div class="flex items-center gap-2 text-center sm:text-start">
                <span id="galleryLightboxCategory" class="px-2.5 py-0.5 rounded-full bg-amber-500/20 text-amber-300 text-xs font-semibold border border-amber-500/30"></span>
                <p id="galleryLightboxTitle" class="text-white font-bold text-sm sm:text-base drop-shadow"></p>
            </div>
            <span id="galleryLightboxCounter" aria-live="polite" class="px-3 py-1 rounded-full bg-white/10 backdrop-blur text-white/80 text-xs font-bold border border-white/10 shrink-0">1 / 1</span>
        </div>
        <p id="galleryLightboxDesc" class="mt-1 text-xs text-slate-300 max-w-3xl w-full px-2 text-center sm:text-start drop-shadow line-clamp-2"></p>
    </div>

    <!-- Next: left side in RTL -->
    <button type="button" id="galleryNext" class="gallery-lightbox-nav gallery-lightbox-next" aria-label="الصورة التالية">
        <x-icon name="chevron-left" class="w-6 h-6" />
    </button>
</div>
