<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>تسجيل الدخول إلى لوحة التحكم | مفتاح الإبداع</title>

    @php
        $siteFavicon = \App\Models\Setting::get('site_favicon');
        $loginLogo = \App\Models\Setting::get('site_logo');
        $siteName = \App\Models\Setting::get('site_name', 'مفتاح الإبداع');
    @endphp

    @if(!empty($siteFavicon))
        <link rel="icon" href="{{ $siteFavicon }}">
        <link rel="apple-touch-icon" href="{{ $siteFavicon }}">
    @else
        <link rel="icon" type="image/svg+xml"
            href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='%23f59e0b'><path d='M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z'/></svg>">
    @endif

    @include('partials.theme-styles')

    @vite(['resources/css/app.css', 'resources/css/admin.css', 'resources/js/admin.js'])
</head>

<body
    class="admin-shell bg-slate-950 text-slate-100 font-sans antialiased min-h-screen flex items-center justify-center p-4 selection:bg-amber-500 selection:text-white">

    <div class="w-full max-w-md">
        <!-- Logo & Title -->
        <div class="text-center mb-8 space-y-3">
            @if(!empty($loginLogo))
                <div
                    class="h-16 flex items-center justify-center p-2 rounded-3xl bg-slate-900 border border-slate-800 shadow-2xl max-w-[220px] mx-auto">
                    <img src="{{ $loginLogo }}" alt="{{ $siteName }}" class="max-h-full max-w-full object-contain">
                </div>
            @else
                <div
                    class="w-16 h-16 rounded-3xl bg-gradient-to-tr from-amber-500 to-yellow-300 text-white flex items-center justify-center font-black shadow-2xl shadow-amber-500/20 mx-auto">
                    <svg class="w-9 h-9" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z" />
                    </svg>
                </div>
            @endif
            <h1 class="text-2xl font-black text-white">لوحة تحكم {{ $siteName }}</h1>
            <p class="text-xs text-slate-400">سجل الدخول لإدارة الخدمات، الطلبات، ومعرض الأعمال</p>
        </div>

        <!-- Login Card -->
        <div class="bg-slate-900 border border-slate-800 rounded-3xl p-8 shadow-2xl space-y-6">

            @if(session('info'))
                <x-admin.alert variant="info" class="text-xs font-bold">{{ session('info') }}</x-admin.alert>
            @endif

            <form action="{{ route('admin.login.submit') }}" method="POST" class="space-y-4">
                @csrf

                <x-admin.form.input type="email" name="email" label="البريد الإلكتروني" required autofocus
                    autocomplete="username" dir="ltr" placeholder="name@example.com" />

                @php($passwordError = $errors->first('password'))
                <div class="space-y-1.5" x-data="{ visible: false }">
                    <label for="field-password" class="block text-xs font-bold text-slate-300">
                        كلمة المرور <span class="text-red-400" aria-hidden="true">*</span>
                    </label>
                    <div class="relative">
                        <input :type="visible ? 'text' : 'password'" type="password" id="field-password" name="password" required
                            autocomplete="current-password" dir="ltr" placeholder="••••••••"
                            @if($passwordError) aria-invalid="true" aria-describedby="field-password-error" @endif
                            class="w-full bg-slate-950 border {{ $passwordError ? 'border-red-500/60' : 'border-slate-800' }} rounded-xl ps-4 pe-12 py-3 text-white placeholder-slate-500 focus:outline-none focus:border-amber-400 focus:ring-1 focus:ring-amber-400 text-sm">
                        <button type="button" x-on:click="visible = ! visible"
                            class="absolute inset-y-0 end-0 px-3 flex items-center text-slate-400 hover:text-white"
                            :aria-label="visible ? 'إخفاء كلمة المرور' : 'إظهار كلمة المرور'" aria-label="إظهار كلمة المرور"
                            :aria-pressed="visible.toString()" aria-controls="field-password">
                            <x-admin.icon name="eye" />
                        </button>
                    </div>
                    @if($passwordError)
                        <p id="field-password-error" class="text-xs font-bold text-red-400">{{ $passwordError }}</p>
                    @endif
                </div>

                <div class="flex items-center justify-between text-xs pt-1">
                    <label class="flex items-center gap-2 text-slate-400 cursor-pointer">
                        <input type="checkbox" name="remember" value="1" @checked(old('remember'))
                            class="rounded border-slate-800 bg-slate-950 text-amber-500 focus:ring-amber-400">
                        <span>تذكرني على هذا الجهاز</span>
                    </label>
                </div>

                <x-admin.button class="w-full py-3.5 text-sm" loading-text="جاري تسجيل الدخول...">تسجيل الدخول</x-admin.button>
            </form>

            <!-- Back to site -->
            <div class="text-center pt-2">
                <a href="{{ route('home') }}"
                    class="text-xs text-slate-400 hover:text-white transition-colors inline-flex items-center gap-1">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M14 5l7 7m0 0l-7 7m7-7H3" />
                    </svg>
                    <span>العودة إلى واجهة الموقع الرئيسية</span>
                </a>
            </div>

        </div>
    </div>

</body>

</html>