@extends('admin.layouts.app')

@section('page_title', 'صيانة النظام')

@section('content')

    <div class="space-y-6">

        <x-admin.page-header title="صيانة النظام"
            subtitle="أوامر صيانة آمنة ومحددة مسبقاً لتشغيلها على الاستضافة دون الحاجة لسطر الأوامر." />

        @if(session('command_output'))
            <x-admin.card title="مخرجات آخر أمر">
                <pre dir="ltr" class="text-left text-xs font-mono text-emerald-300 bg-slate-950 border border-slate-800 rounded-xl p-4 overflow-x-auto whitespace-pre-wrap">{{ session('command_output') }}</pre>
            </x-admin.card>
        @endif

        <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-6">
            @foreach($commands as $key => $command)
                <x-admin.card :title="$command['label']" :description="$command['description']" class="flex flex-col">
                    <code dir="ltr" class="block text-xs font-mono text-amber-400">php artisan {{ $command['command'] }}</code>

                    <form action="{{ route('admin.system.run', $key) }}" method="POST">
                        @csrf
                        <x-admin.button icon="refresh" class="w-full" loading-text="جاري التنفيذ...">تنفيذ الأمر</x-admin.button>
                    </form>
                </x-admin.card>
            @endforeach
        </div>

    </div>

@endsection
