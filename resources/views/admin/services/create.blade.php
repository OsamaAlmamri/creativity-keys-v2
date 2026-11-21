@extends('admin.layouts.app')

@section('page_title', 'إضافة خدمة جديدة')

@section('breadcrumbs')
    <x-admin.crumb :href="route('admin.services.index')">الخدمات</x-admin.crumb>
@endsection

@section('content')

    <div class="max-w-5xl mx-auto space-y-6">

        <x-admin.page-header title="إضافة خدمة فنية جديدة"
            subtitle="ستظهر هذه الخدمة لزوار الموقع وتُنشأ لها صفحة تفاصيل مخصصة مع أرشفة SEO">
            <x-slot:actions>
                <x-admin.button variant="ghost" icon="arrow-back" :href="route('admin.services.index')">العودة لقائمة الخدمات</x-admin.button>
            </x-slot:actions>
        </x-admin.page-header>

        <x-admin.card>
            <form action="{{ route('admin.services.store') }}" method="POST" data-unsaved-warning>
                @csrf

                @include('admin.services._form')
            </form>
        </x-admin.card>

    </div>

@endsection
