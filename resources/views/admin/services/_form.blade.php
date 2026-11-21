@php
    $isEdit = isset($service) && $service->exists;
    $service ??= new \App\Models\Service;

    // Normalise repeater rows (old input wins) into a fixed shape for Alpine.
    $rowsFrom = fn (string $key, iterable $fallback, array $shape) => collect(old($key, $fallback))
        ->values()
        ->map(fn ($row) => collect($shape)->mapWithKeys(fn ($default, $field) => [$field => $row[$field] ?? $default])->all())
        ->all();

    $featureShape = ['title' => '', 'badge' => '', 'icon' => 'sparkles', 'description' => ''];
    $stepShape = ['title' => '', 'desc' => ''];
    $pricingShape = ['name' => '', 'price' => '', 'note' => ''];
    $faqShape = ['question' => '', 'answer' => ''];

    $featureRows = $rowsFrom('sub_features', $isEdit ? $service->featuresList->toArray() : [], $featureShape);
    $stepRows = $rowsFrom('steps', $isEdit && is_array($service->steps) ? $service->steps : [], $stepShape);
    $pricingRows = $rowsFrom('pricing_tiers', $isEdit ? $service->pricingTiers->toArray() : [], $pricingShape);
    $faqRows = $rowsFrom('faqs', $isEdit ? $service->faqs->toArray() : [], $faqShape);

    $tabs = [
        'basic' => '1. البيانات الأساسية والكرت',
        'content' => '2. الشرح والمحتوى الموسع',
        'features-steps' => '3. البطاقات الفرعية والخطوات',
        'pricing-faqs' => '4. الأسعار والأسئلة الشائعة',
        'seo' => '5. إعدادات محركات البحث (SEO)',
    ];

    $tabFields = [
        'basic' => ['title', 'category_id', 'slug', 'badge', 'price_starting_at', 'icon', 'sort_order', 'short_description', 'features', 'is_emergency', 'is_active'],
        'content' => ['hero_subtitle', 'overview_title', 'overview_content', 'features_title', 'process_title', 'pricing_title', 'pricing_note'],
        'features-steps' => ['sub_features', 'steps'],
        'pricing-faqs' => ['pricing_tiers', 'faqs'],
        'seo' => ['meta_title', 'meta_description', 'meta_keywords'],
    ];

    // Open the first tab that contains a validation error, and flag every tab with errors.
    $tabHasErrors = array_fill_keys(array_keys($tabs), false);
    foreach ($errors->keys() as $errorKey) {
        $root = explode('.', $errorKey)[0];
        foreach ($tabFields as $tabKey => $fields) {
            if (in_array($root, $fields, true)) {
                $tabHasErrors[$tabKey] = true;
            }
        }
    }
    $initialTab = array_key_first(array_filter($tabHasErrors)) ?? 'basic';

    $serviceIcons = [
        'cpu-chip' => 'شريحة ذكية (Smart Chip / Keyless)',
        'car-key' => 'مفتاح سيارة وريموت (Car Key)',
        'lock-open' => 'قفل مفتوح طوارئ (Door Unlock)',
        'shield-check' => 'أمان وخزائن (Security / Safes)',
        'key' => 'مفتاح وقص ليزر (Laser Cut Key)',
        'truck' => 'ورشة متنقلة (Mobile Workshop)',
    ];

    $featureIcons = [
        'cpu-chip' => 'شريحة ذكية',
        'sparkles' => 'بريق ولمعان',
        'shield-check' => 'درع أمان',
        'lock-open' => 'قفل مفتوح',
        'battery' => 'بطارية',
        'wrench' => 'مفتاح صيانة',
        'clock' => 'ساعة وسرعة',
        'key' => 'مفتاح',
    ];

    $featuresText = is_array($service->features) ? implode("\n", $service->features) : '';
    $featuresPlaceholder = implode("\n", ['قص ليزر مطابق للوكالة بدقة 100%', 'استخراج كود السيارة السري Pin Code', 'ضمان معتمد على دقة البرمجة']);

    $siteName = \App\Models\Setting::get('site_name', 'مفتاح الإبداع');
    $siteHost = parse_url(url('/'), PHP_URL_HOST) ?: 'creativity-keys.com';
    $rowInput = 'w-full bg-slate-900 border border-slate-800 rounded-xl px-3.5 py-2 text-white text-xs focus:border-amber-400 focus:ring-1 focus:ring-amber-400 focus:outline-none';
    $rowLabel = 'block text-xs text-slate-400 mb-1';
@endphp

<div x-data="tabbedForm(@js($initialTab), {
        title: @js(old('title', $service->title ?? '')),
        slug: @js(old('slug', $service->slug ?? '')),
        shortDescription: @js(old('short_description', $service->short_description ?? '')),
        metaTitle: @js(old('meta_title', $service->meta_title ?? '')),
        metaDescription: @js(old('meta_description', $service->meta_description ?? '')),
    })" x-on:invalid.capture="onInvalid($event)" class="space-y-6">

    {{-- يخبر الخادم أن صفوف المكررات أُرسلت، حتى يُعتبر حذف جميع الصفوف تفريغاً مقصوداً --}}
    <input type="hidden" name="repeaters_submitted" value="1">

    <!-- Navigation Tabs -->
    <div role="tablist" aria-label="أقسام نموذج الخدمة"
        x-on:keydown.arrow-right.prevent="moveTab(-1, $el)" x-on:keydown.arrow-left.prevent="moveTab(1, $el)"
        class="flex items-center gap-2 border-b border-slate-800 pb-4 overflow-x-auto admin-scrollbar">
        @foreach($tabs as $tabKey => $tabLabel)
            <button type="button" role="tab" id="service-tab-btn-{{ $tabKey }}" aria-controls="service-tab-{{ $tabKey }}"
                :aria-selected="(tab === @js($tabKey)).toString()" :tabindex="tab === @js($tabKey) ? 0 : -1"
                x-on:click="select(@js($tabKey))"
                class="relative shrink-0 px-4 py-2.5 rounded-xl font-bold text-xs sm:text-sm transition-colors border"
                :class="tab === @js($tabKey) ? 'bg-amber-500 text-white shadow-md border-amber-500' : 'bg-slate-900 hover:bg-slate-800 text-slate-400 hover:text-white border-slate-800'">
                {{ $tabLabel }}
                @if($tabHasErrors[$tabKey])
                    <span class="absolute -top-1 -end-1 w-2.5 h-2.5 rounded-full bg-red-500 ring-2 ring-slate-900" aria-hidden="true"></span>
                    <span class="sr-only">(يحتوي على أخطاء)</span>
                @endif
            </button>
        @endforeach
    </div>

    <!-- ==================== TAB 1: BASIC INFORMATION ==================== -->
    <section id="service-tab-basic" role="tabpanel" aria-labelledby="service-tab-btn-basic" data-tab="basic"
        x-show="tab === 'basic'" @if($initialTab !== 'basic') x-cloak @endif class="space-y-6">
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
            <x-admin.form.input name="title" label="اسم أو عنوان الخدمة" :value="$service->title" required
                placeholder="مثال: برمجة مفاتيح وبصمات السيارات المشفرة" x-model="title" />

            <x-admin.form.select name="category_id" label="صنف أو تصنيف الخدمة" placeholder="-- بدون صنف (عام) --"
                :options="$categories->pluck('name', 'id')" :value="$service->category_id" />
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">
            <x-admin.form.input name="slug" label="الرابط الدائم (Slug)" :value="$service->slug" dir="ltr"
                class="font-mono" placeholder="مثال: car-keys-programming" x-model="slug"
                hint="اتركه فارغاً ليتم توليده آلياً من العنوان" />

            <x-admin.form.input name="badge" label="الوسم الترويجي (Badge)" :value="$service->badge"
                placeholder="مثال: تقنية ذكية / طوارئ سريعة" />

            <x-admin.form.input name="price_starting_at" label="السعر التقديري (يظهر في الكرت)"
                :value="$service->price_starting_at" placeholder="مثال: يبدأ من 150 ر.س" />
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
            <x-admin.form.select name="icon" label="نوع الأيقونة" :options="$serviceIcons" :value="$service->icon ?? 'key'" />

            <x-admin.form.input type="number" name="sort_order" label="ترتيب الظهور في الموقع" :value="$service->sort_order ?? 0" />
        </div>

        <x-admin.form.textarea name="short_description" label="الوصف المختصر (يظهر في كرت الصفحة الرئيسية)" rows="3"
            :value="$service->short_description" required x-model="shortDescription"
            placeholder="شرح موجز لا يتجاوز سطرين أو ثلاثة عن ماهية الخدمة" />

        <x-admin.form.textarea name="features" label="النقاط السريعة للكرت (ضع كل ميزة في سطر جديد)" rows="4"
            :value="$featuresText" :placeholder="$featuresPlaceholder" />

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-4 border-t border-slate-800">
            <x-modern-switch name="is_emergency" :checked="(bool) old('is_emergency', $service->is_emergency ?? false)"
                label="خدمة طوارئ 24 ساعة" subtitle="تمييزها ببطاقة حمراء وبادج طوارئ 24/7" color="red"
                activeBadge="طوارئ" />

            <x-modern-switch name="is_active" :checked="(bool) old('is_active', $service->is_active ?? true)"
                label="حالة الخدمة: نشطة" subtitle="تظهر للزوار في الموقع وخريطة الـ Sitemap" color="emerald"
                activeBadge="نشطة" inactiveBadge="معطلة" />
        </div>
    </section>

    <!-- ==================== TAB 2: EXTENDED CONTENT ==================== -->
    <section id="service-tab-content" role="tabpanel" aria-labelledby="service-tab-btn-content" data-tab="content"
        x-show="tab === 'content'" @if($initialTab !== 'content') x-cloak @endif class="space-y-6">
        <x-admin.form.input name="hero_subtitle" label="العبارة الترويجية البارزة في هيدر صفحة الخدمة"
            :value="$service->hero_subtitle"
            placeholder="مثال: برمجة وتوليف أحدث مفاتيح وبصمات السيارات بأحدث أجهزة الكمبيوتر دون سحب السيارة" />

        <x-admin.form.input name="overview_title" label="عنوان قسم الشرح التفصيلي" :value="$service->overview_title"
            placeholder="مثال: التكنولوجيا الحديثة في برمجة المفاتيح المشفرة" />

        <x-admin.form.textarea name="overview_content" label="المحتوى والشرح التفصيلي الموسع (فقرات متعددة تثري الصفحة وتدعم الـ SEO)"
            rows="6" :value="$service->overview_content"
            placeholder="اكتب شرحاً وافياً ومقنعاً عن كيفية تنفيذ الخدمة، التجهيزات المستخدمة، والمميزات التنافسية..." />

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-6 pt-4 border-t border-slate-800">
            <x-admin.form.input name="features_title" label="عنوان قسم الخيارات والأنواع" :value="$service->features_title"
                placeholder="مثال: أنواع المفاتيح التي نبرمجها" />
            <x-admin.form.input name="process_title" label="عنوان قسم خطوات التنفيذ" :value="$service->process_title"
                placeholder="مثال: خطوات برمجة المفتاح" />
            <x-admin.form.input name="pricing_title" label="عنوان جدول الأسعار والعروض" :value="$service->pricing_title"
                placeholder="مثال: الأسعار والعروض التقديرية" />
        </div>

        <x-admin.form.input name="pricing_note" label="ملاحظة أسفل جدول الأسعار" :value="$service->pricing_note"
            placeholder="مثال: * الأسعار تقريبية وتعتمد على موديل السيارة ونوع الشريحة الإلكترونية." />
    </section>

    <!-- ==================== TAB 3: SUB-FEATURES & STEPS ==================== -->
    <section id="service-tab-features-steps" role="tabpanel" aria-labelledby="service-tab-btn-features-steps"
        data-tab="features-steps" x-show="tab === 'features-steps'" @if($initialTab !== 'features-steps') x-cloak @endif
        class="space-y-8">

        <!-- Sub-Features Repeater -->
        <div x-data="repeater(@js($featureRows), @js($featureShape))" class="space-y-4">
            <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-800 pb-3">
                <div>
                    <h3 class="text-sm font-bold text-white flex items-center gap-2">
                        <span class="w-2 h-2 rounded-full bg-amber-400" aria-hidden="true"></span>
                        بطاقات المزايا والأنواع (Sub-Features)
                    </h3>
                    <p class="text-xs text-slate-400">تظهر في شبكة كروت مثل "أنواع المفاتيح"، "أسباب تعطل الريموت"، أو "لماذا تختارنا". اسحب البطاقات لإعادة ترتيبها.</p>
                </div>
                <x-admin.button type="button" size="sm" icon="plus" x-on:click="add()">إضافة بطاقة ميزة</x-admin.button>
            </div>

            <p x-show="rows.length === 0" class="text-center py-6 text-slate-400 text-xs border border-dashed border-slate-800 rounded-2xl">
                لا توجد بطاقات فرعية مضافة حتى الآن. اضغط "إضافة بطاقة ميزة" لإضافة كروت تفاعلية لصفحة الخدمة.
            </p>

            <div x-ref="list" x-sort="sortTo($item, $position)" class="space-y-3">
                <template x-for="(row, index) in rows" :key="row._key">
                    <div data-repeater-row x-sort:item="row._key" class="p-4 rounded-2xl bg-slate-950 border border-slate-800 space-y-3">
                        <div class="flex items-center justify-between gap-3">
                            <div class="flex items-center gap-2">
                                <button type="button" x-sort:handle class="p-1 cursor-grab text-slate-400 hover:text-white" aria-label="اسحب لإعادة ترتيب البطاقة">
                                    <x-admin.icon name="grip" />
                                </button>
                                <span class="text-xs font-bold text-amber-400" x-text="`بطاقة #${index + 1}`"></span>
                            </div>
                            <button type="button" x-on:click="remove(index)" class="text-red-400 hover:text-red-300 text-xs font-bold p-1">
                                حذف البطاقة ✕
                            </button>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                            <label class="block">
                                <span class="{{ $rowLabel }}">عنوان الميزة</span>
                                <input type="text" :name="`sub_features[${row._key}][title]`" x-model="row.title" required
                                    placeholder="مثال: المفاتيح الذكية" class="{{ $rowInput }} font-bold">
                            </label>
                            <label class="block">
                                <span class="{{ $rowLabel }}">الوسم الفرعي</span>
                                <input type="text" :name="`sub_features[${row._key}][badge]`" x-model="row.badge"
                                    placeholder="مثال: الأكثر طلباً" class="{{ $rowInput }}">
                            </label>
                            <label class="block">
                                <span class="{{ $rowLabel }}">الأيقونة</span>
                                <select :name="`sub_features[${row._key}][icon]`" x-model="row.icon" class="{{ $rowInput }}">
                                    @foreach($featureIcons as $iconValue => $iconLabel)
                                        <option value="{{ $iconValue }}">{{ $iconLabel }} ({{ $iconValue }})</option>
                                    @endforeach
                                </select>
                            </label>
                        </div>

                        <label class="block">
                            <span class="{{ $rowLabel }}">وصف الميزة</span>
                            <textarea :name="`sub_features[${row._key}][description]`" x-model="row.description" rows="2"
                                placeholder="شرح موجز للميزة وتأثيرها للعميل..." class="{{ $rowInput }} leading-relaxed"></textarea>
                        </label>
                    </div>
                </template>
            </div>
        </div>

        <!-- Work Process Steps Repeater -->
        <div x-data="repeater(@js($stepRows), @js($stepShape))" class="space-y-4 pt-6 border-t border-slate-800">
            <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-800 pb-3">
                <div>
                    <h3 class="text-sm font-bold text-white flex items-center gap-2">
                        <span class="w-2 h-2 rounded-full bg-emerald-400" aria-hidden="true"></span>
                        خطوات تنفيذ الخدمة (Work Process Steps)
                    </h3>
                    <p class="text-xs text-slate-400">تظهر للعميل لتبسيط الخطوات وطمأنته حول سرعة واحترافية الإنجاز.</p>
                </div>
                <x-admin.button type="button" size="sm" variant="success" icon="plus" x-on:click="add()">إضافة خطوة عمل</x-admin.button>
            </div>

            <p x-show="rows.length === 0" class="text-center py-6 text-slate-400 text-xs border border-dashed border-slate-800 rounded-2xl">
                لا توجد خطوات عمل مضافة. اضغط "إضافة خطوة عمل" لترتيب مراحل تقديم الخدمة.
            </p>

            <div x-ref="list" x-sort="sortTo($item, $position)" class="space-y-3">
                <template x-for="(row, index) in rows" :key="row._key">
                    <div data-repeater-row x-sort:item="row._key" class="p-4 rounded-2xl bg-slate-950 border border-slate-800 space-y-2">
                        <div class="flex items-center justify-between gap-3">
                            <div class="flex items-center gap-2">
                                <button type="button" x-sort:handle class="p-1 cursor-grab text-slate-400 hover:text-white" aria-label="اسحب لإعادة ترتيب الخطوة">
                                    <x-admin.icon name="grip" />
                                </button>
                                <span class="text-xs font-bold text-emerald-400" x-text="`الخطوة ${index + 1}`"></span>
                            </div>
                            <button type="button" x-on:click="remove(index)" class="text-red-400 hover:text-red-300 text-xs font-bold p-1">
                                حذف الخطوة ✕
                            </button>
                        </div>

                        <label class="block">
                            <span class="{{ $rowLabel }}">عنوان الخطوة</span>
                            <input type="text" :name="`steps[${row._key}][title]`" x-model="row.title" required
                                placeholder="مثال: فحص النظام / الوصول السريع" class="{{ $rowInput }} font-bold">
                        </label>
                        <label class="block">
                            <span class="{{ $rowLabel }}">شرح الخطوة</span>
                            <textarea :name="`steps[${row._key}][desc]`" x-model="row.desc" rows="2"
                                placeholder="شرح الخطوة بإيجاز..." class="{{ $rowInput }} leading-relaxed"></textarea>
                        </label>
                    </div>
                </template>
            </div>
        </div>
    </section>

    <!-- ==================== TAB 4: PRICING TIERS & FAQS ==================== -->
    <section id="service-tab-pricing-faqs" role="tabpanel" aria-labelledby="service-tab-btn-pricing-faqs"
        data-tab="pricing-faqs" x-show="tab === 'pricing-faqs'" @if($initialTab !== 'pricing-faqs') x-cloak @endif
        class="space-y-8">

        <!-- Pricing Tiers Repeater -->
        <div x-data="repeater(@js($pricingRows), @js($pricingShape))" class="space-y-4">
            <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-800 pb-3">
                <div>
                    <h3 class="text-sm font-bold text-white flex items-center gap-2">
                        <span class="w-2 h-2 rounded-full bg-amber-400" aria-hidden="true"></span>
                        صفوف جدول الأسعار والعروض (Pricing Tiers)
                    </h3>
                    <p class="text-xs text-slate-400">تظهر في جدول الأسعار الشفاف في صفحة الخدمة.</p>
                </div>
                <x-admin.button type="button" size="sm" icon="plus" x-on:click="add()">إضافة صف سعر</x-admin.button>
            </div>

            <p x-show="rows.length === 0" class="text-center py-6 text-slate-400 text-xs border border-dashed border-slate-800 rounded-2xl">
                لا توجد صفوف أسعار مضافة. اضغط "إضافة صف سعر" لعرض جدول شفاف بالأسعار التقديرية.
            </p>

            <div x-ref="list" x-sort="sortTo($item, $position)" class="space-y-3">
                <template x-for="(row, index) in rows" :key="row._key">
                    <div data-repeater-row x-sort:item="row._key"
                        class="p-4 rounded-2xl bg-slate-950 border border-slate-800 flex flex-col sm:flex-row sm:items-end gap-3">
                        <button type="button" x-sort:handle class="p-1 cursor-grab text-slate-400 hover:text-white self-start sm:self-center" aria-label="اسحب لإعادة ترتيب الصف">
                            <x-admin.icon name="grip" />
                        </button>
                        <label class="block flex-1 w-full">
                            <span class="{{ $rowLabel }}">نوع الخدمة / موديل السيارة</span>
                            <input type="text" :name="`pricing_tiers[${row._key}][name]`" x-model="row.name" required
                                placeholder="مثال: برمجة مفتاح ذكي (بصمة Smart Key)" class="{{ $rowInput }} font-bold">
                        </label>
                        <label class="block w-full sm:w-44">
                            <span class="{{ $rowLabel }}">السعر التقديري</span>
                            <input type="text" :name="`pricing_tiers[${row._key}][price]`" x-model="row.price"
                                placeholder="مثال: يبدأ من 250 ر.س" class="{{ $rowInput }} font-mono font-bold">
                        </label>
                        <label class="block flex-1 w-full">
                            <span class="{{ $rowLabel }}">ملاحظة إضافية (اختياري)</span>
                            <input type="text" :name="`pricing_tiers[${row._key}][note]`" x-model="row.note"
                                placeholder="مثال: شامل فحص الكمبيوتر وبرمجة الشريحة" class="{{ $rowInput }}">
                        </label>
                        <x-admin.icon-button icon="trash" variant="danger" label="حذف صف السعر" x-on:click="remove(index)" class="self-end sm:self-auto" />
                    </div>
                </template>
            </div>
        </div>

        <!-- FAQs Repeater -->
        <div x-data="repeater(@js($faqRows), @js($faqShape))" class="space-y-4 pt-6 border-t border-slate-800">
            <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-800 pb-3">
                <div>
                    <h3 class="text-sm font-bold text-white flex items-center gap-2">
                        <span class="w-2 h-2 rounded-full bg-cyan-400" aria-hidden="true"></span>
                        الأسئلة الشائعة الخاصة بالخدمة (FAQ Items)
                    </h3>
                    <p class="text-xs text-slate-400">تظهر في أكورديون تفاعلي وتولد كود Schema.org FAQPage لمحركات البحث تلقائياً.</p>
                </div>
                <x-admin.button type="button" size="sm" variant="secondary" icon="plus" x-on:click="add()">إضافة سؤال شائع</x-admin.button>
            </div>

            <p x-show="rows.length === 0" class="text-center py-6 text-slate-400 text-xs border border-dashed border-slate-800 rounded-2xl">
                لا توجد أسئلة شائعة مضافة. اضغط "إضافة سؤال شائع" لرفع تصنيف الصفحة في جوجل ومساعدة العملاء.
            </p>

            <div x-ref="list" x-sort="sortTo($item, $position)" class="space-y-3">
                <template x-for="(row, index) in rows" :key="row._key">
                    <div data-repeater-row x-sort:item="row._key" class="p-4 rounded-2xl bg-slate-950 border border-slate-800 space-y-2">
                        <div class="flex items-center justify-between gap-3">
                            <div class="flex items-center gap-2">
                                <button type="button" x-sort:handle class="p-1 cursor-grab text-slate-400 hover:text-white" aria-label="اسحب لإعادة ترتيب السؤال">
                                    <x-admin.icon name="grip" />
                                </button>
                                <span class="text-xs font-bold text-cyan-400" x-text="`سؤال #${index + 1}`"></span>
                            </div>
                            <button type="button" x-on:click="remove(index)" class="text-red-400 hover:text-red-300 text-xs font-bold p-1">
                                حذف السؤال ✕
                            </button>
                        </div>

                        <label class="block">
                            <span class="{{ $rowLabel }}">نص السؤال</span>
                            <input type="text" :name="`faqs[${row._key}][question]`" x-model="row.question" required
                                placeholder="مثال: هل سيتم كسر زجاج السيارة لفتحها؟" class="{{ $rowInput }} font-bold">
                        </label>
                        <label class="block">
                            <span class="{{ $rowLabel }}">الإجابة</span>
                            <textarea :name="`faqs[${row._key}][answer]`" x-model="row.answer" rows="2" required
                                placeholder="الإجابة الشافية والمعتمدة..." class="{{ $rowInput }} leading-relaxed"></textarea>
                        </label>
                    </div>
                </template>
            </div>
        </div>
    </section>

    <!-- ==================== TAB 5: SEO META TAGS ==================== -->
    <section id="service-tab-seo" role="tabpanel" aria-labelledby="service-tab-btn-seo" data-tab="seo"
        x-show="tab === 'seo'" @if($initialTab !== 'seo') x-cloak @endif class="space-y-6">
        <x-admin.form.input name="meta_title" label="عنوان الصفحة المخصص لمحركات البحث (Meta Title)"
            :value="$service->meta_title" :counter="60" x-model="metaTitle"
            placeholder="مثال: برمجة مفاتيح وبصمات السيارات في جدة | مفتاح الإبداع"
            hint="العنوان المثالي بين 45 و 60 حرفاً ويحتوي على الكلمة المفتاحية واسم المدينة." />

        <x-admin.form.textarea name="meta_description" label="وصف محركات البحث (Meta Description)" rows="3"
            :value="$service->meta_description" :counter="160" x-model="metaDescription"
            placeholder="أفضل محل لبرمجة ونسخ مفاتيح وبصمات السيارات في جدة..."
            hint="الوصف المثالي بين 120 و 155 حرفاً ويحفز الباحث على النقر." />

        <x-admin.form.input name="meta_keywords" label="الكلمات المفتاحية (مفصولة بفواصل)" :value="$service->meta_keywords"
            placeholder="مثال: برمجة مفاتيح سيارات جدة, بصمة سيارة, مفتاح ذكي" />

        <!-- Google SERP Live Preview -->
        <div class="p-6 rounded-2xl bg-slate-950 border border-slate-800 space-y-3">
            <div class="flex items-center gap-2 text-xs font-bold text-slate-400">
                <x-admin.icon name="eye" class="w-4 h-4 text-emerald-400" />
                <span>معاينة حية لشكل ظهور الصفحة في نتائج بحث Google:</span>
            </div>

            <div class="p-4 rounded-xl bg-[#202124] font-sans text-sm space-y-1 shadow-inner border border-slate-800" dir="ltr">
                <div class="text-xs text-[#dadce0] truncate">
                    https://{{ $siteHost }} › services › <span x-text="slug.trim() || @js($service->slug ?: 'service-slug')"></span>
                </div>
                <p class="text-[#8ab4f8] text-base font-medium truncate" dir="rtl"
                    x-text="(metaTitle.trim() || title.trim() || 'عنوان الخدمة في نتائج البحث') + ' | ' + @js($siteName)"></p>
                <p class="text-[#bdc1c6] text-xs leading-relaxed line-clamp-2" dir="rtl"
                    x-text="metaDescription.trim() || shortDescription.trim() || 'وصف الخدمة ومميزاتها سيظهر هنا لجذب العملاء في نتائج البحث...'"></p>
            </div>
        </div>
    </section>

    <!-- ==================== SUBMISSION ACTIONS ==================== -->
    <div class="pt-6 border-t border-slate-800 flex flex-col-reverse sm:flex-row sm:items-center justify-between gap-4">
        <p class="text-xs text-slate-400">تأكد من مراجعة التبويبات قبل الحفظ النهائي</p>

        <div class="flex items-center gap-3">
            <x-admin.button variant="secondary" :href="route('admin.services.index')">إلغاء</x-admin.button>
            <x-admin.button icon="check" loading-text="جاري الحفظ...">
                {{ $isEdit ? 'حفظ التعديلات الشاملة' : 'حفظ ونشر الخدمة الجديدة' }}
            </x-admin.button>
        </div>
    </div>
</div>
