@extends('admin.layouts.app')

@section('page_title', 'إعدادات وبيانات المحل')

@section('content')

    <div class="max-w-5xl mx-auto space-y-8"
        x-data="settingsTabs(@js($activeTab), @js(url('admin/settings')))">

        <x-admin.page-header title="إعدادات وبيانات المركز والموقع"
            subtitle="إدارة مستقلة لكل قسم: الهوية والشعار، محركات البحث، وسائل التواصل، الاتصال، التغطية، العنوان، وإحصائيات الثقة.">
            <x-slot:actions>
                <x-admin.button variant="secondary" icon="external" :href="url('/')" target="_blank" rel="noopener">معاينة الموقع</x-admin.button>
            </x-slot:actions>
        </x-admin.page-header>

        <x-admin.settings.navigation :active-tab="$activeTab" />

        <x-admin.settings.branding-tab :active="$activeTab === 'branding'" />
        <x-admin.settings.seo-tab :active="$activeTab === 'seo'" />
        <x-admin.settings.social-tab :active="$activeTab === 'social'" />
        <x-admin.settings.contact-tab :active="$activeTab === 'contact'" />
        <x-admin.settings.coverage-tab :active="$activeTab === 'coverage'" />
        <x-admin.settings.location-tab :active="$activeTab === 'location'" />
        <x-admin.settings.stats-tab :active="$activeTab === 'stats'" />

    </div>

@endsection
