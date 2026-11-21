@props(['active' => false])

@php($s = fn (string $key, $default = null) => \App\Models\Setting::get($key, $default))

<x-admin.settings.panel tab="contact" :active="$active">
    <x-admin.card title="أرقام الاتصال وخطوط الطوارئ السريعة (24/7)" description="تظهر في الأزرار العائمة وشريط الهيدر والفوتر">
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
            <x-admin.form.input name="emergency_phone" label="رقم خط الطوارئ السريع (24 ساعة)" required dir="ltr" inputmode="tel" class="font-mono"
                :value="$s('emergency_phone', '0559998877')" hint="الرقم المخصص للحالات الطارئة وفتح الأبواب الفوري." />
            <x-admin.form.input name="phone" label="رقم الهاتف الأرضي أو الثابت" dir="ltr" inputmode="tel" class="font-mono"
                :value="$s('phone', '0551234567')" hint="رقم الاتصال المباشر بالمعرض للاستفسارات العامة." />
            <x-admin.form.input name="whatsapp" label="رقم الواتساب (مع الرمز الدولي بدون +)" dir="ltr" inputmode="tel" class="font-mono"
                :value="$s('whatsapp', '966551234567')" placeholder="966551234567" hint="يستخدم لزر المحادثة الفورية." />
            <x-admin.form.input type="email" name="email" label="البريد الإلكتروني الرسمي" dir="ltr"
                :value="$s('email')" placeholder="info@example.com" hint="يظهر في الفوتر ويُستخدم للمراسلات الرسمية." />
        </div>
    </x-admin.card>

    <x-admin.card title="إشعارات الطلبات الجديدة بالبريد" description="يصلك بريد فور إرسال أي عميل لنموذج التواصل، وبعنوان مميز لطلبات الطوارئ.">
        <x-admin.form.textarea name="notify_email" label="البريد الإلكتروني لاستقبال الإشعارات" rows="2" dir="ltr"
            :value="$s('notify_email')" placeholder="owner@example.com, manager@example.com"
            hint="يمكن إدخال أكثر من بريد مفصولة بفاصلة. اتركه فارغاً لإيقاف الإشعارات. يتطلب ضبط إعدادات البريد (MAIL_*) على الخادم." />
    </x-admin.card>

    <x-admin.settings.save-bar note="تحديث فوري لأرقام الاتصال وأزرار الاتصال السريع بالموقع." label="حفظ أرقام الاتصال والطوارئ" />
</x-admin.settings.panel>
