@props(['active' => false])

@php
    $platforms = [
        'social_twitter' => ['منصة X (تويتر)', 'https://x.com/username'],
        'social_instagram' => ['انستغرام (Instagram)', 'https://instagram.com/username'],
        'social_tiktok' => ['تيك توك (TikTok)', 'https://tiktok.com/@username'],
        'social_telegram' => ['تيليجرام (Telegram)', 'https://t.me/username'],
        'social_snapchat' => ['سناب شات (Snapchat)', 'https://snapchat.com/add/username'],
        'social_facebook' => ['فيسبوك (Facebook)', 'https://facebook.com/pagename'],
        'social_youtube' => ['يوتيوب (YouTube)', 'https://youtube.com/@channel'],
        'social_linkedin' => ['لينكد إن (LinkedIn)', 'https://linkedin.com/company/name'],
    ];
@endphp

<x-admin.settings.panel tab="social" :active="$active">
    <x-admin.card title="حسابات وروابط وسائل التواصل الاجتماعي" description="تظهر في فوتر الموقع وترتبط بملف السكيما">
        <x-admin.alert variant="info">
            <strong class="font-bold">قاعدة العرض التلقائي:</strong>
            المنصات التي تكتب رابطها أدناه تظهر تلقائياً كأيقونة في فوتر الموقع وتُربط بملف السكيما (Schema sameAs).
            <strong class="font-bold text-white">أي منصة يُترك حقلها فارغاً لن تظهر في الموقع.</strong>
        </x-admin.alert>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($platforms as $key => [$label, $placeholder])
                <x-admin.form.input type="url" :name="$key" :label="$label" dir="ltr" class="font-mono"
                    :value="\App\Models\Setting::get($key)" :placeholder="$placeholder" />
            @endforeach
        </div>
    </x-admin.card>

    <x-admin.settings.save-bar note="يتم تحديث أيقونات الفوتر فوراً وإخفاء أي منصة فارغة." label="حفظ روابط وسائل التواصل" />
</x-admin.settings.panel>
