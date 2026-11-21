@extends('errors.layout')

@section('code', '419')
@section('title', 'انتهت صلاحية الصفحة')
@section('heading', 'انتهت صلاحية النموذج')
@section('message', 'بقيت الصفحة مفتوحة وقتاً طويلاً. ارجع للصفحة وأعد إرسال طلبك، أو تواصل معنا مباشرة.')
@section('actions')
    <a href="{{ url('/') }}#contact" class="inline-flex min-h-11 items-center rounded-full border border-line bg-surface px-6 text-sm font-bold text-ink hover:border-brand">العودة إلى نموذج التواصل</a>
@endsection
