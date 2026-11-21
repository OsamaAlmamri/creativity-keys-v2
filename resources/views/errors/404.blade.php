@extends('errors.layout')

@section('code', '404')
@section('title', 'الصفحة غير موجودة')
@section('heading', 'لم نجد هذه الصفحة')
@section('message', 'ربما تغيّر رابط الصفحة أو حُذفت. يمكنك العودة إلى الصفحة الرئيسية أو تصفح خدماتنا.')
@section('actions')
    <a href="{{ url('/') }}" class="inline-flex min-h-11 items-center rounded-full border border-line bg-surface px-6 text-sm font-bold text-ink hover:border-brand">الصفحة الرئيسية</a>
    <a href="{{ url('/services') }}" class="inline-flex min-h-11 items-center rounded-full border border-line bg-surface px-6 text-sm font-bold text-ink hover:border-brand">خدماتنا</a>
@endsection
