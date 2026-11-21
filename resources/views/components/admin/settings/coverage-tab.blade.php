@props(['active' => false])

@php($s = fn (string $key, $default = null) => \App\Models\Setting::get($key, $default))

<x-admin.settings.panel tab="coverage" :active="$active">
    <x-admin.card title="نطاق التغطية والخدمات الميدانية" description="تظهر في كرت الطوارئ بالهيرو وشريط التنبيهات">
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
            <x-admin.form.textarea name="coverage_areas" label="أحياء ونطاق التغطية الفورية" rows="3"
                :value="$s('coverage_areas', 'الروضة • السلامة • الزهراء • الشاطئ • الحمراء • المروة • الصفا • أبحر')"
                hint="افصل بين الأحياء بنقطة أو فاصلة لتظهر بشكل متناسق في شريط التغطية." />
            <x-admin.form.input name="coverage_note" label="ملاحظة تغطية شريط الطوارئ العلوي"
                :value="$s('coverage_note', 'ورش متنقلة وفنيون مرخصون لجميع الأحياء والمناطق')"
                hint="تظهر في الشريط بأعلى الصفحة لجذب انتباه العميل للخدمة السريعة." />
        </div>
    </x-admin.card>

    <x-admin.settings.save-bar note="تحديث فوري لبيانات التغطية في الصفحة الرئيسية وشريط التنبيهات." label="حفظ نطاق التغطية" />
</x-admin.settings.panel>
