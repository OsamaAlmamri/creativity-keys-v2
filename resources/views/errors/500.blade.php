@extends('errors.layout')

@section('code', '500')
@section('title', 'خطأ في الخادم')
@section('heading', 'حدث خطأ غير متوقع')
@section('message', 'نعتذر، حدثت مشكلة من جهتنا. حاول مجدداً بعد قليل، وإذا كنت بحاجة لخدمة عاجلة اتصل بنا مباشرة.')
@section('actions')
    <a href="{{ url('/') }}" class="inline-flex min-h-11 items-center rounded-full border border-line bg-surface px-6 text-sm font-bold text-ink hover:border-brand">الصفحة الرئيسية</a>
@endsection
