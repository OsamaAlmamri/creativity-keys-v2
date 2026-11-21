@extends('admin.layouts.app')

@section('page_title', 'نظرة عامة')

@section('content')

    @php
        $hour = now()->hour;
        $greeting = $hour < 12 ? 'صباح الخير' : 'مساء الخير';
        $firstName = \Illuminate\Support\Str::before(auth()->user()->name, ' ') ?: auth()->user()->name;
    @endphp

    <div class="space-y-6">

        <x-admin.page-header :title="$greeting.'، '.$firstName" :subtitle="now()->translatedFormat('l j F Y').' — إليك ملخص نشاط المحل.'">
            <x-slot:actions>
                <x-admin.button variant="secondary" icon="inbox" :href="route('admin.messages.index', $stats['unread_messages'] > 0 ? ['filter' => 'unread'] : [])">
                    الطلبات @if($stats['unread_messages'] > 0)({{ $stats['unread_messages'] }})@endif
                </x-admin.button>
                <x-admin.button icon="plus" :href="route('admin.services.create')">خدمة جديدة</x-admin.button>
            </x-slot:actions>
        </x-admin.page-header>

        @if($stats['emergency_messages'] > 0)
            <div role="alert" class="admin-surface rounded-2xl p-4 flex flex-col sm:flex-row sm:items-center justify-between gap-3 border-red-500/40 bg-red-500/[0.06]">
                <div class="flex items-center gap-3">
                    <span class="relative flex w-3 h-3 shrink-0" aria-hidden="true">
                        <span class="absolute inset-0 rounded-full bg-red-500 animate-ping opacity-60"></span>
                        <span class="relative w-3 h-3 rounded-full bg-red-500"></span>
                    </span>
                    <div>
                        <p class="text-sm font-black text-ink">{{ $stats['emergency_messages'] }} طلب طوارئ بانتظار التواصل</p>
                        <p class="text-xs text-ink-muted">العميل حدد الطلب كحالة مستعجلة، يُفضّل الاتصال به فوراً.</p>
                    </div>
                </div>
                <x-admin.button size="sm" class="!bg-red-600 hover:!bg-red-500 !shadow-red-500/25" :href="route('admin.messages.index', ['filter' => 'emergency'])">
                    عرض طلبات الطوارئ
                </x-admin.button>
            </div>
        @endif

        <!-- KPIs -->
        <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
            <x-admin.stat-card label="طلبات آخر 30 يوماً" :value="$stats['messages_last_30']" icon="inbox"
                :trend="$stats['messages_trend']" trend-label="عن الـ 30 يوماً السابقة"
                :note="$stats['messages_count'].' طلب منذ البداية'" :href="route('admin.messages.index')" />
            <x-admin.stat-card label="بانتظار الرد" :value="$stats['unread_messages']" icon="bell" tone="rose"
                :note="$stats['unread_messages'] > 0 ? 'طلبات لم تُفتح بعد' : 'لا توجد طلبات معلقة'"
                :href="route('admin.messages.index', ['filter' => 'unread'])" />
            <x-admin.stat-card label="الخدمات النشطة" :value="$stats['services_count']" icon="key" tone="emerald"
                :note="$stats['gallery_count'].' صورة في معرض الأعمال'" :href="route('admin.services.index')" />
            <x-admin.stat-card label="تقييم العملاء" :value="$stats['average_rating'] ? number_format($stats['average_rating'], 1).' / 5' : '—'" icon="star" tone="blue"
                :note="$stats['reviews_count'].' تقييم • '.$stats['pending_reviews'].' بانتظار الاعتماد'"
                :href="route('admin.reviews.index', $stats['pending_reviews'] > 0 ? ['status' => 'pending'] : [])" />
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

                <dl class="grid grid-cols-3 divide-x  divide-line border-b border-line text-center">
                    <div class="p-4">
                        <dt class="text-xs text-ink-muted">منشورة</dt>
                        <dd class="text-xl font-black text-ink font-mono">{{ $stats['articles_live'] }}</dd>
                    </div>
                    <div class="p-4">
                        <dt class="text-xs text-ink-muted">مجدولة</dt>
                        <dd class="text-xl font-black text-ink font-mono">{{ $stats['articles_scheduled'] }}</dd>
                    </div>
                    <div class="p-4">
                        <dt class="text-xs"><a href="{{ route('admin.articles.index', ['status' => 'draft']) }}" class="text-ink-muted hover:text-amber-400 underline-offset-4 hover:underline">مسودات</a></dt>
                        <dd class="text-xl font-black text-ink font-mono">{{ $stats['articles_drafts'] }}</dd>
                    </div>
                </dl>

                <div class="p-6 space-y-3">
                    <h4 class="text-xs font-bold text-ink-muted">الأكثر قراءة</h4>
                    @forelse($topArticles as $article)
                        <a href="{{ route('admin.articles.edit', $article) }}" class="flex items-center justify-between gap-3 group">
                            <span class="text-xs text-ink group-hover:text-amber-400 line-clamp-1">{{ $article->title }}</span>
                            <span class="shrink-0 text-xs text-ink-muted"><span class="font-mono text-ink">{{ number_format($article->views_count) }}</span> مشاهدة</span>
                        </a>
                    @empty
                        <p class="text-xs text-ink-muted">لا توجد مقالات منشورة بعد.</p>
                    @endforelse
                </div>
            </x-admin.card>
        </div>

        <div class="grid grid-cols-1 xl:grid-cols-3 gap-6 items-start">
            <div class="{{ $recentActivity->isNotEmpty() ? 'xl:col-span-2' : 'xl:col-span-3' }} min-w-0">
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
                <ul class="divide-y divide-line">
                    @foreach($latestMessages as $msg)
                        <li class="px-6 py-4 flex items-center gap-4 {{ ! $msg->is_read ? 'bg-amber-500/[0.04]' : '' }}">
                            <span class="w-10 h-10 rounded-xl shrink-0 flex items-center justify-center text-sm font-black
                                {{ $msg->is_emergency ? 'bg-red-500/10 text-red-500' : 'bg-surface-hover text-ink-muted' }}" aria-hidden="true">
                                {{ mb_substr($msg->name, 0, 1) }}
                            </span>
                            <div class="min-w-0 flex-1">
                                <div class="flex flex-wrap items-center gap-2">
                                    <a href="{{ route('admin.messages.show', $msg) }}" class="text-sm font-bold text-ink hover:text-amber-500 truncate">{{ $msg->name }}</a>
                                    @if($msg->is_emergency)
                                        <x-badge variant="red" size="xs">طوارئ</x-badge>
                                    @elseif(! $msg->is_read)
                                        <x-badge variant="amber" size="xs">جديدة</x-badge>
                                    @endif
                                </div>
                                <p class="text-xs text-ink-muted truncate">
                                    {{ $msg->service_needed ?: 'طلب عام' }}
                                    @if($msg->city_district) • {{ $msg->city_district }} @endif
                                    • <span dir="ltr" class="font-mono">{{ $msg->phone }}</span>
                                </p>
                            </div>
                            <time class="hidden sm:block text-xs text-ink-subtle shrink-0" datetime="{{ $msg->created_at->toIso8601String() }}"
                                title="{{ $msg->created_at->format('Y-m-d H:i') }}">{{ $msg->created_at->diffForHumans() }}</time>
                            <div class="flex items-center gap-1.5 shrink-0">
                                <x-admin.icon-button icon="eye" label="عرض طلب {{ $msg->name }}" :href="route('admin.messages.show', $msg)" />
                                <x-admin.icon-button icon="chat" variant="success" label="مراسلة {{ $msg->name }} عبر واتساب"
                                    :href="$msg->whatsappUrl()" target="_blank" rel="noopener" />
                            </div>
                        </li>
                    @endforeach
                </ul>
            @endif
        </x-admin.card>
            </div>

        @if($recentActivity->isNotEmpty())
            <x-admin.card class="min-w-0" title="آخر النشاطات" description="آخر التعديلات وعمليات الدخول في لوحة التحكم" :padding="false">
                <x-slot:actions>
                    <a href="{{ route('admin.activity.index') }}" class="text-xs font-bold text-amber-400 hover:underline">عرض السجل الكامل</a>
                </x-slot:actions>

                <ul class="divide-y divide-line">
                    @foreach($recentActivity as $log)
                        <li class="px-6 py-3 flex flex-wrap items-center justify-between gap-2 text-xs">
                            <span class="text-ink/85">
                                <strong class="text-ink">{{ $log->user?->name ?? 'النظام / زائر' }}</strong>
                                <span class="text-ink-muted">{{ $log->actionLabel() }}</span>
                                @if($log->subjectTypeLabel())
                                    <span class="text-ink-muted">{{ $log->subjectTypeLabel() }}:</span>
                                @endif
                                {{ \Illuminate\Support\Str::limit($log->subject_label ?? '', 60) }}
                            </span>
                            <time class="text-ink-muted" datetime="{{ $log->created_at->toIso8601String() }}">{{ $log->created_at->diffForHumans() }}</time>
                        </li>
                    @endforeach
                </ul>
            </x-admin.card>
        @endif
        </div>

    </div>

@endsection
