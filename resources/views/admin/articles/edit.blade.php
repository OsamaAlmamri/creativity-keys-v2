@extends('admin.layouts.app')

@section('page_title', 'تعديل المقال: '.$article->title)

@section('breadcrumbs')
    <x-admin.crumb :href="route('admin.articles.index')">المقالات</x-admin.crumb>
@endsection

@section('content')

    <div class="max-w-4xl mx-auto space-y-6">

        <x-admin.page-header title="تعديل المقال" subtitle="تحديث نص ومحتوى المقال وتصنيفه">
            <x-slot:actions>
                @if($article->is_published && ! $article->isScheduled())
                    <x-admin.button variant="secondary" icon="external" :href="route('articles.show', $article->slug)"
                        target="_blank" rel="noopener">معاينة المقال في الموقع</x-admin.button>
                @else
                    <x-admin.button variant="secondary" icon="eye" target="_blank" rel="noopener"
                        :href="\Illuminate\Support\Facades\URL::temporarySignedRoute('articles.preview', now()->addDays(7), ['article' => $article])"
                        title="رابط خاص صالح لمدة 7 أيام يمكن مشاركته للمراجعة">معاينة المسودة (رابط خاص)</x-admin.button>
                @endif
                <x-admin.button variant="ghost" icon="arrow-back" :href="route('admin.articles.index')">العودة للمقالات</x-admin.button>
            </x-slot:actions>
        </x-admin.page-header>

        <x-admin.card>
            <form action="{{ route('admin.articles.update', $article) }}" method="POST" enctype="multipart/form-data" data-unsaved-warning>
                @csrf
                @method('PUT')
                @include('admin.articles._form')
            </form>
        </x-admin.card>

    </div>

@endsection
