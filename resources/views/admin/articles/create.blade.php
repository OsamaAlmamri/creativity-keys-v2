@extends('admin.layouts.app')

@section('page_title', 'كتابة مقال جديد')

@section('breadcrumbs')
    <x-admin.crumb :href="route('admin.articles.index')">المقالات</x-admin.crumb>
@endsection

@section('content')

    <div class="max-w-4xl mx-auto space-y-6">

        <x-admin.page-header title="كتابة ونشر مقال جديد"
            subtitle="سيظهر المقال في قسم المدونة والنصائح بالموقع لزيادة ثقة العملاء وتحسين محركات البحث">
            <x-slot:actions>
                <x-admin.button variant="ghost" icon="arrow-back" :href="route('admin.articles.index')">العودة لقائمة المقالات</x-admin.button>
            </x-slot:actions>
        </x-admin.page-header>

        <x-admin.card>
            <form action="{{ route('admin.articles.store') }}" method="POST" enctype="multipart/form-data" data-unsaved-warning>
                @csrf
                @include('admin.articles._form')
            </form>
        </x-admin.card>

    </div>

@endsection
