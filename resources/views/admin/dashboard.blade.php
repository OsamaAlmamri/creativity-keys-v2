@extends('admin.layouts.app')

@section('page_title', 'لوحة التحكم الرئيسية')

@section('content')

    @php
        $statCards = [
            [
                'label' => 'الرسائل والطلبات',
                'value' => $stats['messages_count'],
                'note' => $stats['unread_messages'].' رسالة جديدة غير مقروءة',
                'icon' => 'mail',
                'color' => 'amber',
                'href' => route('admin.messages.index', $stats['unread_messages'] > 0 ? ['filter' => 'unread'] : []),
            ],
            [
                'label' => 'الخدمات النشطة',
                'value' => $stats['services_count'],
                'note' => 'معروضة في الصفحة الرئيسية',
                'icon' => 'cog',
                'color' => 'emerald',
                'href' => route('admin.services.index'),
            ],
            [
                'label' => 'معرض الصور',
                'value' => $stats['gallery_count'],
                'note' => 'صورة وأعمال منجزة',
                'icon' => 'image',
                'color' => 'blue',
                'href' => route('admin.gallery.index'),
            ],
            [
                'label' => 'التقييمات',
                'value' => $stats['reviews_count'],
                'note' => ($stats['average_rating'] ? 'متوسط ★ '.$stats['average_rating'].' • ' : '').$stats['pending_reviews'].' بحاجة لاعتماد',
                'icon' => 'star',
                'color' => 'amber',
                'href' => route('admin.reviews.index', $stats['pending_reviews'] > 0 ? ['status' => 'pending'] : []),
            ],
        ];

        $colorClasses = [
            'amber' => ['bg-amber-500/10 text-amber-400', 'text-amber-400'],
            'emerald' => ['bg-emerald-500/10 text-emerald-400', 'text-emerald-400'],
            'blue' => ['bg-blue-500/10 text-blue-400', 'text-blue-400'],
        ];
    @endphp

    <div class="space-y-8">

        @if($stats['emergency_messages'] > 0)
            <div role="alert"
                class="p-5 rounded-3xl bg-gradient-to-r from-red-600 to-amber-600 text-white flex flex-col sm:flex-row items-center justify-between gap-4 shadow-xl shadow-red-500/20">
                <div class="flex items-center gap-3">
                    <span class="w-4 h-4 rounded-full bg-white animate-ping shrink-0" aria-hidden="true"></span>
                    <div>
                        <div class="font-black text-lg">تنبيه طلبات طوارئ عاجلة!</div>
                        <div class="text-xs text-white/90">لديك {{ $stats['emergency_messages'] }} طلب طوارئ جديد بانتظار
                            التواصل الفوري مع العميل.</div>
                    </div>
                </div>
                <a href="{{ route('admin.messages.index', ['filter' => 'emergency']) }}"
                    class="px-5 py-2.5 rounded-xl bg-slate-950 text-white font-bold text-xs hover:bg-slate-900 transition-colors shrink-0">
                    عرض طلبات الطوارئ الآن
                </a>
            </div>
        @endif

        <!-- Quick Stats Grid -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            @foreach($statCards as $card)
                <a href="{{ $card['href'] }}"
                    class="group rounded-3xl bg-slate-900 border border-slate-800 hover:border-slate-700 p-6 flex items-center justify-between shadow-lg transition-colors">
                    <div>
                        <div class="text-xs font-bold text-slate-400 mb-1">{{ $card['label'] }}</div>
                        <div class="text-3xl font-black text-white font-mono">{{ $card['value'] }}</div>
                        <div class="text-xs font-semibold mt-1 {{ $colorClasses[$card['color']][1] }}">{{ $card['note'] }}</div>
                    </div>
                    <div class="w-14 h-14 rounded-2xl flex items-center justify-center transition-transform group-hover:scale-105 {{ $colorClasses[$card['color']][0] }}">
                        <x-admin.icon :name="$card['icon']" class="w-7 h-7" />
                    </div>
                </a>
            @endforeach
        </div>

        <!-- Activity chart & articles -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <x-admin.card class="lg:col-span-2">
                <x-admin.daily-bars :days="$messagesPerDay" title="الطلبات الواردة يومياً (آخر 30 يوماً)" unit="طلب" />
            </x-admin.card>

            <x-admin.card title="المقالات" :padding="false">
                <x-slot:actions>
                    <a href="{{ route('admin.articles.index') }}" class="text-xs font-bold text-amber-400 hover:underline">إدارة المقالات</a>
                </x-slot:actions>

                <dl class="grid grid-cols-3 divide-x divide-x-reverse divide-slate-800 border-b border-slate-800 text-center">
                    <div class="p-4">
                        <dt class="text-xs text-slate-400">منشورة</dt>
                        <dd class="text-xl font-black text-white font-mono">{{ $stats['articles_live'] }}</dd>
                    </div>
                    <div class="p-4">
                        <dt class="text-xs text-slate-400">مجدولة</dt>
                        <dd class="text-xl font-black text-white font-mono">{{ $stats['articles_scheduled'] }}</dd>
                    </div>
                    <div class="p-4">
                        <dt class="text-xs"><a href="{{ route('admin.articles.index', ['status' => 'draft']) }}" class="text-slate-400 hover:text-amber-400 underline-offset-4 hover:underline">مسودات</a></dt>
                        <dd class="text-xl font-black text-white font-mono">{{ $stats['articles_drafts'] }}</dd>
                    </div>
                </dl>

                <div class="p-6 space-y-3">
                    <h4 class="text-xs font-bold text-slate-400">الأكثر قراءة</h4>
                    @forelse($topArticles as $article)
                        <a href="{{ route('admin.articles.edit', $article) }}" class="flex items-center justify-between gap-3 group">
                            <span class="text-xs text-slate-200 group-hover:text-amber-400 line-clamp-1">{{ $article->title }}</span>
                            <span class="shrink-0 text-xs text-slate-400"><span class="font-mono text-white">{{ number_format($article->views_count) }}</span> مشاهدة</span>
                        </a>
                    @empty
                        <p class="text-xs text-slate-400">لا توجد مقالات منشورة بعد.</p>
                    @endforelse
                </div>
            </x-admin.card>
        </div>

        <!-- Quick Actions Row -->
        <x-admin.card title="إجراءات سريعة" description="إدارة محتوى الموقع بلمسة واحدة" :padding="false">
            <div class="p-6 flex flex-wrap items-center gap-3">
                <x-admin.button :href="route('admin.services.create')" icon="plus">إضافة خدمة جديدة</x-admin.button>
                <x-admin.button :href="route('admin.articles.create')" icon="document" variant="secondary">كتابة مقال جديد</x-admin.button>
                <x-admin.button :href="route('admin.gallery.index')" icon="image" variant="secondary">رفع صور للمعرض</x-admin.button>
                @can('manage-settings')
                    <x-admin.button :href="route('admin.settings.index', ['tab' => 'contact'])" icon="phone" variant="secondary">تعديل أرقام وعنوان المحل</x-admin.button>
                @endcan
            </div>
        </x-admin.card>

        <!-- Latest Messages Table -->
        <x-admin.card title="أحدث طلبات واستفسارات الزوار" description="آخر الرسائل المستلمة عبر نموذج الاتصال" :padding="false">
            <x-slot:actions>
                <a href="{{ route('admin.messages.index') }}" class="text-xs font-bold text-amber-400 hover:underline">
                    عرض جميع الرسائل ({{ $stats['messages_count'] }})
                </a>
            </x-slot:actions>

            @if($latestMessages->isEmpty())
                <x-admin.empty-state icon="inbox" title="لا توجد رسائل واردة حالياً"
                    description="ستظهر هنا طلبات العملاء فور إرسالها من نموذج التواصل في الموقع." />
            @else
                <x-admin.table>
                    <x-slot:head>
                        <th scope="col" class="px-6 py-4">الحالة</th>
                        <th scope="col" class="px-6 py-4">العميل</th>
                        <th scope="col" class="px-6 py-4">رقم الجوال</th>
                        <th scope="col" class="px-6 py-4">الخدمة المطلوبة</th>
                        <th scope="col" class="px-6 py-4">الحي / المنطقة</th>
                        <th scope="col" class="px-6 py-4">التاريخ</th>
                        <th scope="col" class="px-6 py-4 text-center">إجراءات</th>
                    </x-slot:head>

                    @foreach($latestMessages as $msg)
                        <tr class="hover:bg-slate-800/40 transition-colors {{ !$msg->is_read ? 'bg-amber-500/5' : '' }}">
                            <td data-label="الحالة" class="px-6 py-4 whitespace-nowrap">
                                @if($msg->is_emergency)
                                    <x-badge variant="red" :ping="true">طوارئ</x-badge>
                                @elseif(!$msg->is_read)
                                    <x-badge variant="amber">جديدة</x-badge>
                                @else
                                    <x-badge variant="slate">مقروءة</x-badge>
                                @endif
                            </td>
                            <td data-label="العميل" class="px-6 py-4 font-bold text-white whitespace-nowrap">{{ $msg->name }}</td>
                            <td data-label="رقم الجوال" class="px-6 py-4 font-mono text-slate-300 whitespace-nowrap" dir="ltr">{{ $msg->phone }}</td>
                            <td data-label="الخدمة المطلوبة" class="px-6 py-4 text-slate-300">{{ $msg->service_needed ?? 'طلب عام' }}</td>
                            <td data-label="الحي / المنطقة" class="px-6 py-4 text-slate-400">{{ $msg->city_district ?? '—' }}</td>
                            <td data-label="التاريخ" class="px-6 py-4 text-slate-400 whitespace-nowrap">
                                <time datetime="{{ $msg->created_at->toIso8601String() }}" title="{{ $msg->created_at->format('Y-m-d H:i') }}">
                                    {{ $msg->created_at->diffForHumans() }}
                                </time>
                            </td>
                            <td data-label="" class="px-6 py-4 whitespace-nowrap">
                                <div class="flex items-center justify-center gap-2">
                                    <x-admin.button size="sm" variant="secondary" :href="route('admin.messages.show', $msg)">عرض</x-admin.button>
                                    <x-admin.button size="sm" variant="success" target="_blank" rel="noopener"
                                        :href="$msg->whatsappUrl()"
                                        aria-label="مراسلة {{ $msg->name }} عبر واتساب">
                                        واتساب
                                    </x-admin.button>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </x-admin.table>
            @endif
        </x-admin.card>

        @if($recentActivity->isNotEmpty())
            <x-admin.card title="آخر النشاطات" description="آخر التعديلات وعمليات الدخول في لوحة التحكم" :padding="false">
                <x-slot:actions>
                    <a href="{{ route('admin.activity.index') }}" class="text-xs font-bold text-amber-400 hover:underline">عرض السجل الكامل</a>
                </x-slot:actions>

                <ul class="divide-y divide-slate-800">
                    @foreach($recentActivity as $log)
                        <li class="px-6 py-3 flex flex-wrap items-center justify-between gap-2 text-xs">
                            <span class="text-slate-300">
                                <strong class="text-white">{{ $log->user?->name ?? 'النظام / زائر' }}</strong>
                                <span class="text-slate-400">{{ $log->actionLabel() }}</span>
                                @if($log->subjectTypeLabel())
                                    <span class="text-slate-400">{{ $log->subjectTypeLabel() }}:</span>
                                @endif
                                {{ \Illuminate\Support\Str::limit($log->subject_label ?? '', 60) }}
                            </span>
                            <time class="text-slate-400" datetime="{{ $log->created_at->toIso8601String() }}">{{ $log->created_at->diffForHumans() }}</time>
                        </li>
                    @endforeach
                </ul>
            </x-admin.card>
        @endif

    </div>

@endsection
