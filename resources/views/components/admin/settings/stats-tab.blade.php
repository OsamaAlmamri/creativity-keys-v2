@props(['active' => false])

@php($s = fn (string $key, $default = null) => \App\Models\Setting::get($key, $default))

<x-admin.settings.panel tab="stats" :active="$active">
    <x-admin.card title="أرقام وإحصائيات الثقة (Trust & Stats Badges)" description="تظهر في بطاقات الثقة وقسم من نحن والصفحة الرئيسية">
        <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
            <x-admin.form.input name="years_experience" label="سنوات الخبرة" class="text-center" :value="$s('years_experience', '15+')" />
            <x-admin.form.input name="arrival_time" label="سرعة الوصول للطوارئ" class="text-center" :value="$s('arrival_time', '15 - 25 دقيقة')" />
            <x-admin.form.input name="happy_clients" label="العملاء المخدومين" class="text-center" :value="$s('happy_clients', '18,500+')" />
            <x-admin.form.input name="team_size" label="عدد الفنيين" class="text-center" :value="$s('team_size', '12 فني')" />
        </div>
    </x-admin.card>

    <x-admin.card title="إعدادات تقييمات Google وبطاقة التقييم العام">
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <x-admin.form.input name="google_review_rating" label="التقييم العام في قوقل (من 5)" inputmode="decimal" class="text-center font-bold"
                :value="$s('google_review_rating', '4.9')" />
            <x-admin.form.input name="google_reviews_count" label="إجمالي التقييمات / العملاء" class="text-center"
                :value="$s('google_reviews_count', '185+')" />
            <x-admin.form.input type="url" name="google_reviews_url" label="رابط التقييمات على خرائط Google" dir="ltr" class="font-mono text-xs"
                :value="$s('google_reviews_url', 'https://maps.app.goo.gl/5Z8Yifuj6SPKphLK8')" />
        </div>

        {{-- This setting was saved by the controller but missing from the form, so every save blanked it. --}}
        <x-admin.form.input name="google_reviews_subtitle" label="النص التوضيحي أسفل التقييم العام"
            :value="$s('google_reviews_subtitle', 'بناءً على تقييمات عملائنا على Google')" />

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <x-admin.form.input name="reviews_title" label="عنوان قسم التقييمات" :value="$s('reviews_title', 'ثقة عملائنا هي وسام نعتز به')" />
            <x-admin.form.input name="reviews_description" label="وصف قسم التقييمات"
                :value="$s('reviews_description', 'سعداء بتقييمات عملائنا الكرام على Google، والتي تعكس جودة خدمتنا والتزامنا بالدقة والأمان في كل زيارة.')" />
        </div>
    </x-admin.card>

    <x-admin.settings.save-bar note="تحديث فوري لأرقام الإحصائيات وبطاقات الثقة بالواجهة." label="حفظ إحصائيات وأرقام الثقة" />
</x-admin.settings.panel>
