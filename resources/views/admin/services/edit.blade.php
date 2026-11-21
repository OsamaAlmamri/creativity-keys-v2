@extends('admin.layouts.app')

@section('page_title', 'تعديل الخدمة: '.$service->title)

@section('breadcrumbs')
    <x-admin.crumb :href="route('admin.services.index')">الخدمات</x-admin.crumb>
@endsection

@section('content')

    <div class="max-w-5xl mx-auto space-y-6">

        <x-admin.page-header title="تعديل الخدمة ومحتواها التفاعلي"
            subtitle="تحديث تفاصيل الخدمة وإعدادات محركات البحث: {{ $service->title }}">
            <x-slot:actions>
                <x-admin.button variant="secondary" icon="external" :href="route('services.show', $service->slug)"
                    target="_blank" rel="noopener">معاينة الصفحة العامة</x-admin.button>
                <x-admin.button variant="ghost" icon="arrow-back" :href="route('admin.services.index')">العودة للخدمات</x-admin.button>
            </x-slot:actions>
        </x-admin.page-header>

        <x-admin.card>
            <form action="{{ route('admin.services.update', $service) }}" method="POST" data-unsaved-warning>
                @csrf
                @method('PUT')

                @include('admin.services._form')
            </form>
        </x-admin.card>

    </div>

@endsection
