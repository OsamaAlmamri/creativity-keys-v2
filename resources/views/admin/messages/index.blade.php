@extends('admin.layouts.app')

@section('page_title', 'رسائل واستفسارات الزوار')

@section('content')

    @php($filter = request('filter'))

    <div class="space-y-6">

        <x-admin.page-header title="صندوق طلبات واستفسارات الزوار"
            subtitle="الطلبات الواردة مباشرة من نموذج «اتصل بنا» في واجهة الموقع">
            <x-slot:actions>
                <x-admin.button size="sm" variant="secondary" icon="download" :href="route('admin.messages.export', request()->query())">
                    تصدير Excel (CSV)
                </x-admin.button>
                <nav class="flex flex-wrap items-center gap-2" aria-label="تصفية الرسائل">
                    <x-admin.filter-pill :href="route('admin.messages.index', request()->only(['q', 'from', 'to']))" :active="! $filter">جميع الرسائل</x-admin.filter-pill>
                    <x-admin.filter-pill :href="route('admin.messages.index', ['filter' => 'unread'] + request()->only(['q', 'from', 'to']))" :active="$filter === 'unread'">
                        غير المقروءة ({{ $unreadCount }})
                    </x-admin.filter-pill>
                    <x-admin.filter-pill :href="route('admin.messages.index', ['filter' => 'emergency'] + request()->only(['q', 'from', 'to']))" :active="$filter === 'emergency'" variant="red">
                        طلبات الطوارئ فقط
                    </x-admin.filter-pill>
                </nav>
            </x-slot:actions>
        </x-admin.page-header>

        <x-admin.filter-bar :action="route('admin.messages.index')" :keep="['filter']" placeholder="ابحث بالاسم أو الجوال أو نص الرسالة...">
            <div class="flex items-center gap-2">
                <label for="filter-from" class="text-xs font-bold text-slate-400">من:</label>
                <input type="date" id="filter-from" name="from" value="{{ request('from') }}" max="{{ now()->toDateString() }}"
                    class="bg-slate-900 border border-slate-800 rounded-xl px-3 py-1.5 text-white text-xs focus:border-amber-400 focus:outline-none">
            </div>
            <div class="flex items-center gap-2">
                <label for="filter-to" class="text-xs font-bold text-slate-400">إلى:</label>
                <input type="date" id="filter-to" name="to" value="{{ request('to') }}" max="{{ now()->toDateString() }}"
                    class="bg-slate-900 border border-slate-800 rounded-xl px-3 py-1.5 text-white text-xs focus:border-amber-400 focus:outline-none">
            </div>
        </x-admin.filter-bar>

        <div x-data="bulkSelect(@js($messages->pluck('id')))" class="space-y-3">
            <x-admin.bulk-bar resource="messages" noun="رسالة" :actions="[
                'mark-read' => ['تحديد كمقروءة', 'check', 'secondary'],
                'mark-unread' => ['تحديد كغير مقروءة', 'mail', 'secondary'],
                'delete' => ['حذف', 'trash', 'danger'],
            ]" />

        <x-admin.card :padding="false">
                @if($messages->isEmpty())
                    <x-admin.empty-state icon="inbox"
                        :title="request()->hasAny(['filter', 'q', 'from', 'to']) ? 'لا توجد رسائل مطابقة لهذا التصنيف أو البحث' : 'لا توجد رسائل مسجلة بعد'"
                        description="ستظهر هنا طلبات العملاء فور إرسالها من نموذج التواصل في الموقع." />
                @else
                    <x-admin.table>
                        <x-slot:head>
                            <th scope="col" class="ps-6 py-4 w-10"><x-admin.bulk-checkbox /></th>
                            <th scope="col" class="px-6 py-4">الحالة</th>
                            <th scope="col" class="px-6 py-4">اسم العميل</th>
                            <th scope="col" class="px-6 py-4">رقم الجوال</th>
                            <th scope="col" class="px-6 py-4">الخدمة المطلوبة</th>
                            <th scope="col" class="px-6 py-4">الحي / المنطقة</th>
                            <th scope="col" class="px-6 py-4">تاريخ الإرسال</th>
                            <th scope="col" class="px-6 py-4 text-center">إجراءات</th>
                        </x-slot:head>
    
                        @foreach($messages as $msg)
                            <tr class="hover:bg-slate-800/40 transition-colors {{ ! $msg->is_read ? 'bg-amber-500/5' : '' }}">
                                    <td data-label="تحديد" class="ps-6 py-4"><x-admin.bulk-checkbox :value="$msg->id" label="تحديد رسالة {{ $msg->name }}" /></td>
                                <td data-label="الحالة" class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex items-center gap-1.5">
                                        @if($msg->is_emergency)
                                            <x-badge variant="red" :ping="true">طوارئ</x-badge>
                                        @endif
                                        @if(! $msg->is_read)
                                            <x-badge variant="amber" size="xs">جديدة</x-badge>
                                        @else
                                            <x-badge variant="slate" size="xs">تم الاطلاع</x-badge>
                                        @endif
                                    </div>
                                </td>
                                <td data-label="اسم العميل" class="px-6 py-4 whitespace-nowrap font-bold text-white">
                                    <a href="{{ route('admin.messages.show', $msg) }}" class="hover:text-amber-400 transition-colors">{{ $msg->name }}</a>
                                </td>
                                <td data-label="رقم الجوال" class="px-6 py-4 whitespace-nowrap font-mono text-slate-300">
                                    <a href="tel:{{ $msg->phone }}" dir="ltr" class="hover:text-white">{{ $msg->phone }}</a>
                                </td>
                                <td data-label="الخدمة المطلوبة" class="px-6 py-4 text-slate-300">{{ $msg->service_needed ?? 'طلب عام' }}</td>
                                <td data-label="الحي / المنطقة" class="px-6 py-4 text-slate-400 whitespace-nowrap">{{ $msg->city_district ?? '—' }}</td>
                                <td data-label="تاريخ الإرسال" class="px-6 py-4 text-slate-400 whitespace-nowrap">
                                    <time datetime="{{ $msg->created_at->toIso8601String() }}" title="{{ $msg->created_at->format('Y-m-d H:i') }}">
                                        {{ $msg->created_at->diffForHumans() }}
                                    </time>
                                </td>
                                <td data-label="" class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex items-center justify-center gap-2">
                                        <x-admin.button size="sm" variant="secondary" :href="route('admin.messages.show', $msg)">عرض وتفاصيل</x-admin.button>
                                        <x-admin.button size="sm" variant="success" :href="$msg->whatsappUrl()" target="_blank" rel="noopener"
                                            aria-label="مراسلة {{ $msg->name }} عبر واتساب">واتساب</x-admin.button>
                                        @can('delete', $msg)
                                        <form action="{{ route('admin.messages.destroy', $msg) }}" method="POST"
                                            data-confirm-title="تأكيد حذف الرسالة" data-item-name="{{ $msg->name }} ({{ $msg->phone }})"
                                            data-confirm-message="هل أنت متأكد من رغبتك في حذف طلب وتواصل العميل؟">
                                            @csrf
                                            @method('DELETE')
                                            <x-admin.icon-button type="submit" icon="trash" variant="danger" label="حذف رسالة {{ $msg->name }}" class="btn-delete" />
                                        </form>
                                        @endcan
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </x-admin.table>
    
                    @if($messages->hasPages())
                        <div class="p-6 border-t border-slate-800">{{ $messages->withQueryString()->links() }}</div>
                    @endif
                @endif
            </x-admin.card>
        </div>

    </div>

@endsection
