@extends('admin.layouts.auth')

@section('title', 'استعادة كلمة المرور')
@section('subtitle', 'أدخل بريدك الإلكتروني وسنرسل لك رابطاً لتعيين كلمة مرور جديدة.')

@section('card')
            @if(session('info'))
                <x-admin.alert variant="success" class="text-xs font-bold">{{ session('info') }}</x-admin.alert>
            @endif

            <form action="{{ route('admin.password.email') }}" method="POST" class="space-y-4">
                @csrf
                <x-admin.form.input type="email" name="email" label="البريد الإلكتروني" required autofocus autocomplete="username"
                    dir="ltr" placeholder="name@example.com" />
                <x-admin.button icon="mail" class="w-full py-3.5 text-sm" loading-text="جاري الإرسال...">إرسال رابط الاستعادة</x-admin.button>
            </form>

            <p class="text-center text-xs">
                <a href="{{ route('admin.login') }}" class="text-slate-400 hover:text-amber-400 font-bold">العودة لتسجيل الدخول</a>
            </p>
@endsection
