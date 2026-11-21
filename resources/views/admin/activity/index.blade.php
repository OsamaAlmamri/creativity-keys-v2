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
                <label for="activity-from" class="text-xs font-bold text-ink-muted">من:</label>
                <input type="date" id="activity-from" name="from" value="{{ request('from') }}"
                    class="bg-surface border border-line rounded-xl px-3 py-1.5 text-ink text-xs focus:border-amber-400 focus:outline-none">
            </div>
            <div class="flex items-center gap-2">
                <label for="activity-to" class="text-xs font-bold text-ink-muted">إلى:</label>
                <input type="date" id="activity-to" name="to" value="{{ request('to') }}"
                    class="bg-surface border border-line rounded-xl px-3 py-1.5 text-ink text-xs focus:border-amber-400 focus:outline-none">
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
                        <tr class="align-top hover:bg-surface-hover transition-colors">
                            <td data-label="الوقت" class="px-6 py-4 whitespace-nowrap text-ink-muted">
                                <time datetime="{{ $log->created_at->toIso8601String() }}"
                                    title="{{ $log->created_at->format('Y-m-d H:i') }}">
                                    {{ $log->created_at->diffForHumans() }}
                                </time>
                            </td>
                            <td data-label="المستخدم" class="px-6 py-4 whitespace-nowrap font-bold text-ink">{{ $log->user?->name ?? 'النظام / زائر' }}</td>
                            <td data-label="الإجراء" class="px-6 py-4 whitespace-nowrap">
                                <x-badge :variant="$actionVariants[$log->action] ?? 'slate'" size="xs">{{ $log->actionLabel() }}</x-badge>
                            </td>
                            <td data-label="العنصر" class="px-6 py-4 text-ink/85">
                                @if($log->subjectTypeLabel())
                                    <span class="text-xs text-ink-muted">{{ $log->subjectTypeLabel() }}:</span>
                                @endif
                                {{ $log->subject_label ?? '—' }}
                            </td>
                            <td data-label="التفاصيل" class="px-6 py-4 text-ink/85">
                                @if($log->changes)
                                    <details>
                                        <summary class="cursor-pointer text-xs font-bold text-amber-400 hover:underline">{{ count($log->changes) }} حقل تغيّر</summary>
                                        <dl class="mt-2 space-y-2 text-xs max-w-md">
                                            @foreach($log->changes as $field => $change)
                                                <div>
                                                    <dt class="font-bold text-ink-muted">{{ $fieldLabel($field) }}</dt>
                                                    <dd class="text-ink/85 break-words">
                                                        <span class="line-through text-ink-subtle">{{ $display($change['old'] ?? null) }}</span>
                                                        <span aria-hidden="true">←</span>
                                                        <span class="sr-only">أصبح</span>
                                                        <span class="text-ink">{{ $display($change['new'] ?? null) }}</span>
                                                    </dd>
                                                </div>
                                            @endforeach
                                        </dl>
                                    </details>
                                @else
                                    <span class="text-ink-subtle">—</span>
                                @endif
                            </td>
                            <td data-label="IP" class="px-6 py-4 whitespace-nowrap font-mono text-xs text-ink-muted" dir="ltr">{{ $log->ip_address ?? '—' }}</td>
                        </tr>
                    @endforeach
                </x-admin.table>

                @if($logs->hasPages())
                    <div class="p-6 border-t border-line">{{ $logs->links() }}</div>
                @endif
            @endif
        </x-admin.card>

    </div>

@endsection
