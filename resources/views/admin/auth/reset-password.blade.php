@extends('admin.layouts.auth')

@section('title', 'تعيين كلمة مرور جديدة')
@section('subtitle', 'اختر كلمة مرور جديدة لحسابك في لوحة التحكم.')

@section('card')
            <form action="{{ route('admin.password.update') }}" method="POST" class="space-y-4">
                @csrf
                <input type="hidden" name="token" value="{{ $token }}">

                <x-admin.form.input type="email" name="email" label="البريد الإلكتروني" required :value="$email" autocomplete="username" dir="ltr" />
                <x-admin.form.input type="password" name="password" label="كلمة المرور الجديدة" required autofocus minlength="8"
                    autocomplete="new-password" dir="ltr" hint="8 خانات على الأقل." />
                <x-admin.form.input type="password" name="password_confirmation" label="تأكيد كلمة المرور" required minlength="8"
                    autocomplete="new-password" dir="ltr" />

                <x-admin.button icon="key" class="w-full py-3.5 text-sm" loading-text="جاري الحفظ...">حفظ كلمة المرور</x-admin.button>
            </form>
@endsection
