@extends('admin.layouts.app')

@section('page_title', 'صيانة النظام')

@section('content')

    <div class="space-y-6">

        <div>
            <h2 class="text-xl font-black text-white">صيانة النظام</h2>
            <p class="text-xs text-slate-400">أوامر صيانة آمنة ومحددة مسبقاً لتشغيلها على الاستضافة دون الحاجة لسطر الأوامر.</p>
        </div>

        @if(session('command_output'))
            <div class="rounded-3xl bg-slate-900 border border-slate-800 p-6">
                <h3 class="text-sm font-bold text-white mb-3">مخرجات آخر أمر</h3>
                <pre dir="ltr" class="text-left text-xs font-mono text-emerald-300 bg-slate-950 border border-slate-800 rounded-xl p-4 overflow-x-auto whitespace-pre-wrap">{{ session('command_output') }}</pre>
            </div>
        @endif

        <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-6">
            @foreach($commands as $key => $command)
                <div class="rounded-3xl bg-slate-900 border border-slate-800 p-6 flex flex-col justify-between gap-5">
                    <div class="space-y-1.5">
                        <h3 class="text-base font-bold text-white">{{ $command['label'] }}</h3>
                        <p class="text-xs text-slate-400 leading-relaxed">{{ $command['description'] }}</p>
                        <code dir="ltr" class="inline-block text-[11px] font-mono text-amber-400">php artisan {{ $command['command'] }}</code>
                    </div>

                    <form action="{{ route('admin.system.run', $key) }}" method="POST">
                        @csrf
                        <button type="submit"
                            class="w-full inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl bg-amber-500 hover:bg-amber-400 text-white font-bold text-xs transition-colors">
                            تنفيذ الأمر
                        </button>
                    </form>
                </div>
            @endforeach
        </div>

    </div>

@endsection
