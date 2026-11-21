@extends('admin.layouts.app')

@section('page_title', 'سجل النشاطات')

@section('content')

    @php
        $actionVariants = ['created' => 'emerald', 'updated' => 'blue', 'deleted' => 'red', 'settings.updated' => 'purple', 'auth.failed' => 'red'];
        $fieldLabel = fn (string $field) => \Illuminate\Support\Facades\Lang::has("validation.attributes.$field") ? __("validation.attributes.$field") : $field;
        $display = fn ($value) => match (true) {
            $value === null || $value === '' => '—',
            is_bool($value) => $value ? 'نعم' : 'لا',
            default => (string) $value,
        };
    @endphp

    <div class="space-y-6">

        <x-admin.page-header title="سجل النشاطات"
            subtitle="من أضاف أو عدّل أو حذف ماذا ومتى، بالإضافة إلى عمليات تسجيل الدخول. تُحذف السجلات الأقدم من {{ \App\Models\ActivityLog::RETENTION_DAYS }} يوماً تلقائياً." />

        <x-admin.filter-bar :action="route('admin.activity.index')" placeholder="ابحث باسم العنصر أو البريد...">
            <x-admin.filter-select name="user" label="المستخدم:" :options="$users" />
            <x-admin.filter-select name="type" label="القسم:" :options="\App\Models\ActivityLog::SUBJECT_LABELS" />
            <x-admin.filter-select name="action" label="الإجراء:"
                :options="['created' => 'إضافة', 'updated' => 'تعديل', 'deleted' => 'حذف', 'settings.updated' => 'تعديل إعداد', 'auth' => 'الدخول والخروج']" />
            <div class="flex items-center gap-2">
                <label for="activity-from" class="text-xs font-bold text-slate-400">من:</label>
                <input type="date" id="activity-from" name="from" value="{{ request('from') }}"
                    class="bg-slate-900 border border-slate-800 rounded-xl px-3 py-1.5 text-white text-xs focus:border-amber-400 focus:outline-none">
            </div>
            <div class="flex items-center gap-2">
                <label for="activity-to" class="text-xs font-bold text-slate-400">إلى:</label>
                <input type="date" id="activity-to" name="to" value="{{ request('to') }}"
                    class="bg-slate-900 border border-slate-800 rounded-xl px-3 py-1.5 text-white text-xs focus:border-amber-400 focus:outline-none">
            </div>
        </x-admin.filter-bar>

        <x-admin.card :padding="false">
            @if($logs->isEmpty())
                <x-admin.empty-state icon="document" title="لا توجد نشاطات مطابقة" description="ستظهر هنا التعديلات وعمليات الدخول فور حدوثها." />
            @else
                <x-admin.table>
                    <x-slot:head>
                        <th scope="col" class="px-6 py-4">الوقت</th>
                        <th scope="col" class="px-6 py-4">المستخدم</th>
                        <th scope="col" class="px-6 py-4">الإجراء</th>
                        <th scope="col" class="px-6 py-4">العنصر</th>
                        <th scope="col" class="px-6 py-4">التفاصيل</th>
                        <th scope="col" class="px-6 py-4">IP</th>
                    </x-slot:head>

                    @foreach($logs as $log)
                        <tr class="align-top hover:bg-slate-800/40 transition-colors">
                            <td data-label="الوقت" class="px-6 py-4 whitespace-nowrap text-slate-400">
                                <time datetime="{{ $log->created_at->toIso8601String() }}"
                                    title="{{ $log->created_at->copy()->setTimezone(config('app.display_timezone'))->format('Y-m-d H:i') }}">
                                    {{ $log->created_at->diffForHumans() }}
                                </time>
                            </td>
                            <td data-label="المستخدم" class="px-6 py-4 whitespace-nowrap font-bold text-white">{{ $log->user?->name ?? 'النظام / زائر' }}</td>
                            <td data-label="الإجراء" class="px-6 py-4 whitespace-nowrap">
                                <x-badge :variant="$actionVariants[$log->action] ?? 'slate'" size="xs">{{ $log->actionLabel() }}</x-badge>
                            </td>
                            <td data-label="العنصر" class="px-6 py-4 text-slate-300">
                                @if($log->subjectTypeLabel())
                                    <span class="text-xs text-slate-400">{{ $log->subjectTypeLabel() }}:</span>
                                @endif
                                {{ $log->subject_label ?? '—' }}
                            </td>
                            <td data-label="التفاصيل" class="px-6 py-4 text-slate-300">
                                @if($log->changes)
                                    <details>
                                        <summary class="cursor-pointer text-xs font-bold text-amber-400 hover:underline">{{ count($log->changes) }} حقل تغيّر</summary>
                                        <dl class="mt-2 space-y-2 text-xs max-w-md">
                                            @foreach($log->changes as $field => $change)
                                                <div>
                                                    <dt class="font-bold text-slate-400">{{ $fieldLabel($field) }}</dt>
                                                    <dd class="text-slate-300 break-words">
                                                        <span class="line-through text-slate-500">{{ $display($change['old'] ?? null) }}</span>
                                                        <span aria-hidden="true">←</span>
                                                        <span class="sr-only">أصبح</span>
                                                        <span class="text-white">{{ $display($change['new'] ?? null) }}</span>
                                                    </dd>
                                                </div>
                                            @endforeach
                                        </dl>
                                    </details>
                                @else
                                    <span class="text-slate-500">—</span>
                                @endif
                            </td>
                            <td data-label="IP" class="px-6 py-4 whitespace-nowrap font-mono text-xs text-slate-400" dir="ltr">{{ $log->ip_address ?? '—' }}</td>
                        </tr>
                    @endforeach
                </x-admin.table>

                @if($logs->hasPages())
                    <div class="p-6 border-t border-slate-800">{{ $logs->links() }}</div>
                @endif
            @endif
        </x-admin.card>

    </div>

@endsection
