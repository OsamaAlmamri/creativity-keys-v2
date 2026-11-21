@extends('admin.layouts.app')

@section('page_title', 'تفاصيل الطلب من: '.$message->name)

@section('breadcrumbs')
    <x-admin.crumb :href="route('admin.messages.index')">الرسائل</x-admin.crumb>
@endsection

@section('content')

    <div class="max-w-4xl mx-auto space-y-6">

        <div class="flex flex-wrap items-center justify-between gap-3">
            <x-admin.button variant="ghost" icon="arrow-back" :href="route('admin.messages.index')">العودة لقائمة الرسائل</x-admin.button>

            <div class="flex items-center gap-2">
                <form action="{{ route('admin.messages.read', $message) }}" method="POST">
                    @csrf
                    @method('PATCH')
                    <x-admin.button size="sm" :variant="$message->is_read ? 'secondary' : 'primary'">
                        {{ $message->is_read ? 'تحديد كـ «غير مقروءة»' : 'تحديد كـ «مقروءة»' }}
                    </x-admin.button>
                </form>

                @can('delete', $message)
                <form action="{{ route('admin.messages.destroy', $message) }}" method="POST"
                    data-confirm-title="حذف الرسالة نهائياً" data-item-name="{{ $message->name }}"
                    data-confirm-message="هل أنت متأكد من رغبتك في حذف هذه الرسالة نهائياً؟ سيتم إزالتها من سجل الطلبات.">
                    @csrf
                    @method('DELETE')
                    <x-admin.button size="sm" variant="danger" icon="trash" class="btn-delete">حذف الرسالة</x-admin.button>
                </form>
                @endcan
            </div>
        </div>

        @if($message->is_emergency)
            <div role="alert" class="p-4 rounded-2xl bg-red-500/15 border-2 border-red-500/40 text-red-300 flex items-center gap-3">
                <span class="w-3 h-3 rounded-full bg-red-500 animate-ping shrink-0" aria-hidden="true"></span>
                <span class="font-bold text-sm">تنبيه: العميل حدد هذا الطلب كـ «حالة طوارئ مستعجلة»! يرجى الاتصال به في الحال.</span>
            </div>
        @endif

        <x-admin.card>
            <!-- Sender -->
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-6 border-b border-slate-800">
                <div class="flex items-center gap-4">
                    <div class="w-14 h-14 rounded-2xl bg-gradient-to-tr from-amber-500 to-yellow-300 text-white flex items-center justify-center font-black text-xl" aria-hidden="true">
                        {{ mb_substr($message->name, 0, 1) }}
                    </div>
                    <div>
                        <h2 class="text-xl font-black text-white">{{ $message->name }}</h2>
                        <div class="flex flex-wrap items-center gap-x-3 gap-y-1 text-xs text-slate-400 mt-1">
                            <span>الحي: {{ $message->city_district ?? 'غير محدد' }}</span>
                            <span aria-hidden="true">•</span>
                            <span>الخدمة: {{ $message->service_needed ?? 'طلب عام' }}</span>
                        </div>
                    </div>
                </div>

                <div class="flex flex-wrap items-center gap-2">
                    <x-admin.button variant="secondary" icon="phone" :href="'tel:'.$message->phone" aria-label="اتصال بالرقم {{ $message->phone }}">
                        <span dir="ltr">{{ $message->phone }}</span>
                    </x-admin.button>
                    <x-admin.button variant="success" icon="chat" target="_blank" rel="noopener"
                        :href="$message->whatsappUrl('مرحباً '.$message->name.'، معك فني '.\App\Models\Setting::get('site_name', 'مفتاح الإبداع').' بخصوص طلبك.')">
                        مراسلة عبر واتساب
                    </x-admin.button>
                </div>
            </div>

            <!-- Message -->
            <div class="space-y-2">
                <h3 class="text-xs font-bold text-slate-400">نص وتفاصيل المشكلة / الطلب:</h3>
                <div class="p-6 rounded-2xl bg-slate-950 border border-slate-800 text-slate-200 text-sm leading-relaxed whitespace-pre-line">{{ $message->message }}</div>
                <p class="text-xs text-slate-400">
                    أُرسلت في:
                    <time datetime="{{ $message->created_at->toIso8601String() }}">{{ $message->created_at->format('Y-m-d h:i A') }}</time>
                    ({{ $message->created_at->diffForHumans() }})
                </p>
            </div>

            <!-- Internal notes -->
            <form action="{{ route('admin.messages.notes', $message) }}" method="POST" class="pt-6 border-t border-slate-800 space-y-3" data-unsaved-warning>
                @csrf
                <x-admin.form.textarea name="notes" label="ملاحظات داخلية لفريق العمل (لا تظهر للعميل)" rows="3"
                    :value="$message->notes" :counter="1000"
                    placeholder="اكتب ملاحظاتك، مثل: تم إرسال الفني أحمد للموقع، التكلفة المتفق عليها 200 ريال..." />
                <div class="flex justify-end">
                    <x-admin.button size="sm" variant="secondary" icon="save" loading-text="جاري الحفظ...">حفظ الملاحظة</x-admin.button>
                </div>
            </form>
        </x-admin.card>

    </div>

@endsection
