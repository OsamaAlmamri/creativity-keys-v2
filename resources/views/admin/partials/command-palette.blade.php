@php
    $user = auth()->user();
    $palettePages = collect([
        ['title' => 'الرئيسية', 'url' => route('admin.dashboard'), 'keywords' => 'لوحة التحكم'],
        ['title' => 'الطلبات والرسائل', 'url' => route('admin.messages.index'), 'keywords' => 'رسائل عملاء طوارئ'],
        ['title' => 'الخدمات', 'url' => route('admin.services.index'), 'keywords' => 'خدمة'],
        ['title' => 'إضافة خدمة جديدة', 'url' => route('admin.services.create'), 'keywords' => 'خدمة جديد'],
        ['title' => 'أصناف الخدمات', 'url' => route('admin.service-categories.index'), 'keywords' => 'تصنيف'],
        ['title' => 'المقالات', 'url' => route('admin.articles.index'), 'keywords' => 'مدونة'],
        ['title' => 'كتابة مقال جديد', 'url' => route('admin.articles.create'), 'keywords' => 'مقال جديد مدونة'],
        ['title' => 'معرض الأعمال', 'url' => route('admin.gallery.index'), 'keywords' => 'صور'],
        ['title' => 'التقييمات', 'url' => route('admin.reviews.index'), 'keywords' => 'آراء العملاء'],
        ['title' => 'حسابي وكلمة المرور', 'url' => route('admin.profile.edit'), 'keywords' => 'الملف الشخصي'],
    ]);

    if ($user->can('manage-settings')) {
        $palettePages->push(
            ['title' => 'بيانات المحل والإعدادات', 'url' => route('admin.settings.index'), 'keywords' => 'إعدادات أرقام شعار'],
            ['title' => 'محركات البحث (SEO)', 'url' => route('admin.settings.index', ['tab' => 'seo']), 'keywords' => 'سيو'],
            ['title' => 'أرقام الاتصال والطوارئ', 'url' => route('admin.settings.index', ['tab' => 'contact']), 'keywords' => 'هاتف واتساب بريد'],
            ['title' => 'المظهر والألوان', 'url' => route('admin.theme.index'), 'keywords' => 'ثيم خط لون'],
        );
    }

    if ($user->isAdmin()) {
        $palettePages->push(
            ['title' => 'المستخدمون', 'url' => route('admin.users.index'), 'keywords' => 'صلاحيات'],
            ['title' => 'سجل النشاطات', 'url' => route('admin.activity.index'), 'keywords' => 'تدقيق'],
            ['title' => 'صيانة النظام', 'url' => route('admin.system.index'), 'keywords' => 'كاش'],
        );
    }
@endphp

{{-- Ctrl/Cmd+K command palette. Opened by the top-bar search button (dispatches open-palette). --}}
<div x-data="commandPalette({ endpoint: @js(route('admin.search')), pages: @js($palettePages->values()) })"
    x-on:open-palette.window="show()" x-on:keydown.escape.window="open && hide()"
    x-show="open" x-cloak class="fixed inset-0 z-[60]" role="dialog" aria-modal="true" aria-label="البحث في لوحة التحكم">
    <div class="absolute inset-0 bg-slate-950/60 backdrop-blur-sm pointer-events-none" aria-hidden="true" x-show="open" x-transition.opacity></div>

    <div class="relative h-full w-full flex items-start justify-center p-4 pt-[12vh]" x-on:click.self="hide()">
        <div x-show="open" x-trap="open" x-transition
            class="w-full max-w-xl rounded-2xl bg-surface border border-line shadow-(--admin-shadow-pop) overflow-hidden">
            <div class="flex items-center gap-3 px-4 border-b border-line">
                <x-admin.icon name="search" class="w-5 h-5 text-ink-subtle shrink-0" />
                <input x-ref="input" type="search" x-model="query" x-on:input="search()"
                    x-on:keydown.arrow-down.prevent="move(1)" x-on:keydown.arrow-up.prevent="move(-1)" x-on:keydown.enter.prevent="go()"
                    placeholder="ابحث عن صفحة، خدمة، مقال، عميل أو رقم جوال..."
                    role="combobox" aria-expanded="true" aria-controls="palette-results" aria-autocomplete="list"
                    :aria-activedescendant="items.length ? 'palette-item-' + active : null"
                    class="palette-input flex-1 h-14 bg-transparent border-0 text-ink text-sm placeholder:text-ink-subtle focus:outline-none focus:ring-0">
                <span x-show="loading" class="w-4 h-4 rounded-full border-2 border-amber-500 border-t-transparent animate-spin" aria-hidden="true"></span>
                <kbd class="hidden sm:inline text-[11px] font-mono text-ink-subtle border border-line rounded px-1.5 py-0.5">Esc</kbd>
            </div>

            <div id="palette-results" role="listbox" aria-label="نتائج البحث" class="max-h-[55vh] overflow-y-auto p-2">
                <template x-if="pageMatches.length">
                    <div>
                        <p class="px-3 pt-2 pb-1 text-[11px] font-bold text-ink-subtle">الصفحات</p>
                        <template x-for="item in pageMatches" :key="item.url">
                            <a :href="item.url" :id="'palette-item-' + indexOf(item)" role="option" :aria-selected="(indexOf(item) === active).toString()"
                                x-on:mouseenter="active = indexOf(item)"
                                class="flex items-center gap-3 px-3 h-10 rounded-lg text-sm"
                                :class="indexOf(item) === active ? 'bg-amber-500/10 text-ink' : 'text-ink-muted'">
                                <x-admin.icon name="arrow-back" class="w-4 h-4 text-ink-subtle rotate-180" />
                                <span x-text="item.title"></span>
                            </a>
                        </template>
                    </div>
                </template>

                <template x-for="group in groups" :key="group.label">
                    <div>
                        <p class="px-3 pt-3 pb-1 text-[11px] font-bold text-ink-subtle" x-text="group.label"></p>
                        <template x-for="item in group.items" :key="item.url + item.title">
                            <a :href="item.url" :id="'palette-item-' + indexOf(item)" role="option" :aria-selected="(indexOf(item) === active).toString()"
                                x-on:mouseenter="active = indexOf(item)"
                                class="block px-3 py-2 rounded-lg"
                                :class="indexOf(item) === active ? 'bg-amber-500/10' : ''">
                                <span class="block text-sm font-semibold text-ink truncate" x-text="item.title"></span>
                                <span class="block text-xs text-ink-muted truncate" x-text="item.subtitle"></span>
                            </a>
                        </template>
                    </div>
                </template>

                <p x-show="query.trim().length >= 2 && ! loading && items.length === 0" class="px-3 py-10 text-center text-sm text-ink-muted">
                    لا توجد نتائج لـ «<span x-text="query"></span>»
                </p>
            </div>

            <div class="hidden sm:flex items-center gap-4 px-4 py-2.5 border-t border-line text-[11px] text-ink-subtle">
                <span><kbd class="font-mono">↑ ↓</kbd> للتنقل</span>
                <span><kbd class="font-mono">Enter</kbd> للفتح</span>
                <span><kbd class="font-mono">Ctrl K</kbd> للفتح من أي صفحة</span>
            </div>
        </div>
    </div>
</div>
