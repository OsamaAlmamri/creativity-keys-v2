@extends('admin.layouts.app')

@section('page_title', 'حسابي')

@section('content')

    <div class="max-w-3xl mx-auto space-y-8">

        <x-admin.page-header title="الملف الشخصي" subtitle="تحديث بياناتك وكلمة المرور الخاصة بحسابك في لوحة التحكم." />

        <x-admin.card title="بيانات الحساب">
            <form method="POST" action="{{ route('admin.profile.update') }}" class="space-y-5" data-unsaved-warning>
                @csrf
                @method('PUT')
                <input type="hidden" name="_bag" value="profile">

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                    <x-admin.form.input bag="profile" name="name" label="الاسم الكامل" required :value="$user->name" autocomplete="name" />
                    <x-admin.form.input bag="profile" name="phone" label="رقم الجوال" dir="ltr" inputmode="tel" :value="$user->phone" autocomplete="tel" />
                </div>
                <x-admin.form.input bag="profile" type="email" name="email" label="البريد الإلكتروني (يُستخدم لتسجيل الدخول)" required dir="ltr"
                    :value="$user->email" autocomplete="email" />

                <div class="flex flex-wrap items-center justify-between gap-3 pt-2">
                    <p class="text-xs text-slate-400">
                        الصلاحية: <strong class="text-white">{{ $user->role === 'admin' ? 'مدير النظام' : 'مشرف فرع' }}</strong>
                        (يغيّرها مدير النظام فقط)
                    </p>
                    <x-admin.button icon="save" loading-text="جاري الحفظ...">حفظ البيانات</x-admin.button>
                </div>
            </form>
        </x-admin.card>

        <x-admin.card title="تغيير كلمة المرور" description="بعد التغيير سيتم تسجيل خروج حسابك من الأجهزة الأخرى.">
            <form method="POST" action="{{ route('admin.profile.password') }}" class="space-y-5">
                @csrf
                @method('PUT')
                <input type="hidden" name="_bag" value="password">

                <x-admin.form.input bag="password" type="password" name="current_password" label="كلمة المرور الحالية" required dir="ltr"
                    autocomplete="current-password" />
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                    <x-admin.form.input bag="password" type="password" name="password" label="كلمة المرور الجديدة" required minlength="8" dir="ltr"
                        autocomplete="new-password" hint="8 خانات على الأقل." />
                    <x-admin.form.input bag="password" type="password" name="password_confirmation" label="تأكيد كلمة المرور الجديدة" required
                        minlength="8" dir="ltr" autocomplete="new-password" />
                </div>

                <div class="flex justify-end">
                    <x-admin.button icon="key" loading-text="جاري التغيير...">تغيير كلمة المرور</x-admin.button>
                </div>
            </form>
        </x-admin.card>

    </div>

@endsection
