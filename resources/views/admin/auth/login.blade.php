@extends('admin.layouts.auth')

@section('title', 'تسجيل الدخول')

@section('card')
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

                <p class="text-center text-xs">
                    <a href="{{ route('admin.password.request') }}" class="text-slate-400 hover:text-amber-400 font-bold">نسيت كلمة المرور؟</a>
                </p>
            </form>
@endsection
