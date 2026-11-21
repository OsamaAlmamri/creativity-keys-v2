@props(['active' => false])

@php
    $s = fn (string $key, $default = null) => \App\Models\Setting::get($key, $default);
    $defaultOgImage = 'https://images.unsplash.com/photo-1581092160607-ee22621dd758?auto=format&fit=crop&w=1200&h=630&q=80';
@endphp

<x-admin.settings.panel tab="seo" :active="$active">
    <x-admin.card title="إعدادات محركات البحث والظهور الرقمي (SEO & Social Cards)" description="Google Search, WhatsApp Previews, Twitter/X Cards">
        <x-admin.form.textarea name="meta_description" label="وصف الموقع التعريفي لمحركات البحث (Meta Description)" rows="3"
            :value="$s('meta_description')" :counter="160"
            hint="يظهر كملخص للموقع في نتائج بحث Google. يوصى بطول بين 140 و 160 حرفاً شاملاً كلماتك المفتاحية." />

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
            <x-admin.form.textarea name="meta_keywords" label="الكلمات المفتاحية لموقع الويب (Meta Keywords)" rows="3"
                :value="$s('meta_keywords', 'قص مفاتيح جدة, برمجة مفاتيح سيارات جدة, فتح ابواب منازل طوارئ, فتح سيارات مقفلة, صب مفاتيح جدة, اقفال ذكية جدة, مفاتيح سيارات مشفرة, ريموت بصمة, نجار فتح اقفال 24 ساعة, فني مفاتيح شمال جدة')"
                placeholder="مثال: قص مفاتيح جدة, برمجة مفاتيح سيارات, فتح اقفال منازل..."
                hint="افصل بين الكلمات بفواصل لتغذية محركات البحث بفهرس خدماتك." />
            <x-admin.form.input name="seo_alternate_name" label="الاسم التجاري البديل في السكيما (Schema Alternate Name)"
                :value="$s('seo_alternate_name', 'محل مفتاح الإبداع لقص وبرمجة المفاتيح بجدة')"
                hint="الاسم التعريفي الكامل لنشاطك في بيانات Schema.org لتعزيز الظهور المحلي." />
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">
            <x-admin.form.select name="seo_robots" label="توجيهات أرشفة روبوتات البحث (Robots Meta)" :value="$s('seo_robots', 'index, follow')"
                :options="['index, follow' => '✅ السماح بالفهرسة الكاملة (موصى به)', 'noindex, nofollow' => '🚫 حجب الفهرسة مؤقتاً']"
                hint="تحكم بما إذا كان Google يقوم بأرشفة صفحات موقعك." />
            <x-admin.form.input name="google_site_verification" label="رمز التحقق من Google Search Console" dir="ltr" class="font-mono"
                :value="$s('google_site_verification')" placeholder="google-site-verification code"
                hint="لإثبات ملكية موقعك في أدوات مشرفي المواقع." />
            <x-admin.form.input name="google_analytics_id" label="معرف Google Analytics 4 (GA4)" dir="ltr" class="font-mono"
                :value="$s('google_analytics_id')" placeholder="G-XXXXXXXXXX" hint="تتبع زوار موقعك ومصادر الزيارات تلقائياً." />
        </div>

        <!-- Share image with card preview -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 items-start" x-data="{ shareImage: {{ \Illuminate\Support\Js::from($s('og_image') ?: $defaultOgImage) }} }">
            <x-admin.settings.image-setting name="og_image" file-name="og_image_file" remove-name="remove_og_image"
                label="صورة المشاركة في وسائل التواصل (OG Image)" :current="$s('og_image')" :fallback="$defaultOgImage"
                box-class="w-28 h-16" preview-class="w-full h-full object-cover" hint="المقاس الموصى به: 1200×630 بكسل."
                remove-label="إعادة تعيين الصورة الافتراضية" x-effect="shareImage = preview" />

            <figure class="rounded-2xl border border-slate-800 bg-slate-900 overflow-hidden shadow-xl" aria-label="معاينة بطاقة المشاركة">
                <div class="relative h-40 bg-slate-950">
                    <img :src="shareImage" alt="" class="w-full h-full object-cover">
                    <span class="absolute top-2 start-2 px-2 py-0.5 rounded-md bg-slate-950/80 text-xs font-bold text-emerald-400 border border-emerald-500/30">
                        معاينة المشاركة في WhatsApp و X
                    </span>
                </div>
                <figcaption class="p-3 space-y-1 border-t border-slate-800">
                    <div class="text-xs font-mono text-emerald-400" dir="ltr">{{ url('/') }}</div>
                    <div class="text-xs font-bold text-white truncate">{{ $s('site_name', 'مفتاح الإبداع') }} | خدمات المفاتيح</div>
                    <div class="text-xs text-slate-400 line-clamp-1">{{ $s('meta_description') }}</div>
                </figcaption>
            </figure>
        </div>
    </x-admin.card>

    <x-admin.settings.save-bar note="تحديث فوري لبيانات الميتا تاغ وسكيما محركات البحث وكروت المشاركة." label="حفظ إعدادات محركات البحث (SEO)" />
</x-admin.settings.panel>
