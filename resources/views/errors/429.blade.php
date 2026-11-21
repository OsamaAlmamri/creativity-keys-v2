@extends('errors.layout')

@section('code', '429')
@section('title', 'طلبات كثيرة')
@section('heading', 'طلبات كثيرة خلال وقت قصير')
@section('message', 'لحماية الموقع من الرسائل المزعجة نحدّ عدد الطلبات. انتظر دقيقة ثم حاول مجدداً، أو اتصل بنا مباشرة.')
@section('actions')
    <a href="{{ url('/') }}" class="inline-flex min-h-11 items-center rounded-full border border-line bg-surface px-6 text-sm font-bold text-ink hover:border-brand">الصفحة الرئيسية</a>
@endsection
