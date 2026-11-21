@props(['active' => false])

@php($s = fn (string $key, $default = null) => \App\Models\Setting::get($key, $default))

<x-admin.settings.panel tab="branding" :active="$active">
    <x-admin.card title="شعار الموقع والهوية البصرية (Logo & Favicon)" description="يدعم الرفع المباشر للملفات أو وضع رابط خارجي URL">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 items-start">
            <x-admin.settings.image-setting name="site_logo" file-name="site_logo_file" remove-name="remove_site_logo"
                label="شعار الموقع الرسمي (Site Logo)" :current="$s('site_logo')"
                hint="يظهر في الهيدر والفوتر ولوحة التحكم. يفضل صورة شفافة PNG أو WebP بدقة 250×70 بكسل."
                accept="image/png,image/jpeg,image/gif,image/webp" remove-label="إزالة الشعار والعودة للأيقونة الافتراضية" />

            <x-admin.settings.image-setting name="site_favicon" file-name="site_favicon_file" remove-name="remove_site_favicon"
                label="أيقونة شريط المتصفح (Favicon)" :current="$s('site_favicon')" box-class="w-16 h-16" preview-class="w-8 h-8 object-contain"
                hint="تظهر في تبويب المتصفح. يفضل ملف ICO أو PNG بدقة 32×32 أو 64×64 بكسل."
                accept=".ico,image/png,image/jpeg,image/webp" remove-label="إزالة الأيقونة والعودة للافتراضية" />
        </div>
    </x-admin.card>

    <x-admin.card title="المعلومات العامة والهوية الأساسية">
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">
            <x-admin.form.input name="site_name" label="اسم المحل / المركز" required :value="$s('site_name', 'مفتاح الإبداع')" />
            <x-admin.form.input name="city_name" label="المدينة الرئيسية (نطاق العمل الأساسي)" required :value="$s('city_name', 'جدة')"
                placeholder="مثال: جدة أو مكة أو الرياض" hint="تُستبدل تلقائياً في كافة نصوص وهوية الموقع وشريط الطوارئ." />
            <x-admin.form.input name="site_tagline" label="الشعار اللفظي (Tagline)" :value="$s('site_tagline')"
                placeholder="مثال: قص وبرمجة المفاتيح الذكية" />
        </div>
    </x-admin.card>

    <x-admin.settings.save-bar note="يتم حفظ وتطبيق التعديلات على الشعار واسم المركز والمدينة فورياً." label="حفظ إعدادات الهوية والشعار" />
</x-admin.settings.panel>
