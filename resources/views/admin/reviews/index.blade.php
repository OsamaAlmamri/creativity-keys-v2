@extends('admin.layouts.app')

@section('page_title', 'إدارة تقييمات العملاء')

@section('content')

    @php
        $ratingOptions = [
            5 => '★★★★★ (5 نجوم - ممتاز)',
            4 => '★★★★☆ (4 نجوم - جيد جداً)',
            3 => '★★★☆☆ (3 نجوم - جيد)',
            2 => '★★☆☆☆ (نجمتان - مقبول)',
            1 => '★☆☆☆☆ (نجمة واحدة - ضعيف)',
        ];

        $editPayload = fn ($review) => [
            'action' => route('admin.reviews.update', $review),
            'id' => $review->id,
            'client_name' => $review->client_name,
            'client_title' => $review->client_title ?? '',
            'rating' => (string) $review->rating,
            'service_rendered' => $review->service_rendered ?? '',
            'comment' => $review->comment,
            'is_approved' => (bool) $review->is_approved,
        ];

        $reopenEdit = old('_bag') === 'edit' && old('_edit_id');
        $reopenPayload = $reopenEdit ? [
            'action' => route('admin.reviews.update', old('_edit_id')),
            'id' => old('_edit_id'),
            'client_name' => old('client_name', ''),
            'client_title' => old('client_title', ''),
            'rating' => (string) old('rating', 5),
            'service_rendered' => old('service_rendered', ''),
            'comment' => old('comment', ''),
            'is_approved' => (bool) old('is_approved'),
        ] : [];
    @endphp

    <div class="space-y-8">

        <x-admin.page-header title="آراء وتقييمات العملاء"
            subtitle="إدارة التقييمات المعروضة في قسم «آراء العملاء» بالصفحة الرئيسية" />

        <!-- Add Review -->
        <x-admin.card title="إضافة تقييم جديد">
            <form action="{{ route('admin.reviews.store') }}" method="POST" class="space-y-6">
                @csrf

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">
                    <x-admin.form.input name="client_name" label="اسم العميل" required placeholder="مثال: تركي الشمري" />
                    <x-admin.form.input name="client_title" label="المدينة أو الحي"
                        :value="'حي الروضة، '.\App\Models\Setting::get('city_name', 'جدة')" />
                    <x-admin.form.select name="rating" label="التقييم (النجوم)" :options="$ratingOptions" value="5" />
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 items-end">
                    <x-admin.form.input name="service_rendered" label="نوع الخدمة المقدمة للعميل" placeholder="مثال: فتح باب شقة طوارئ" />
                    <div class="pb-2.5">
                        <x-admin.form.checkbox name="is_approved" label="اعتماد ونشر التقييم في الصفحة الرئيسية فوراً" :checked="true" />
                    </div>
                </div>

                <x-admin.form.textarea name="comment" label="نص التقييم أو تجربة العميل" rows="3" required
                    placeholder="أشيد بسرعة الاستجابة واحترافية الفني في قص وبرمجة مفتاح سيارتي..." />

                <div class="flex justify-end">
                    <x-admin.button icon="plus" loading-text="جاري الحفظ...">حفظ التقييم</x-admin.button>
                </div>
            </form>
        </x-admin.card>

        <!-- Reviews List -->
        <x-admin.filter-bar :action="route('admin.reviews.index')" placeholder="ابحث باسم العميل أو نص التقييم...">
            <x-admin.filter-select name="status" label="الحالة:"
                :options="['pending' => 'بانتظار الاعتماد ('.$pendingCount.')', 'approved' => 'معتمدة ومنشورة']" />
            <x-admin.filter-select name="rating" label="النجوم:" :options="[5 => '5 نجوم', 4 => '4 نجوم', 3 => '3 نجوم', 2 => 'نجمتان', 1 => 'نجمة واحدة']" />
        </x-admin.filter-bar>

        <div x-data="bulkSelect(@js($reviews->pluck('id')))" class="space-y-3">
            <x-admin.bulk-bar resource="reviews" noun="تقييم" :actions="[
                'approve' => ['اعتماد ونشر', 'check', 'success'],
                'unapprove' => ['إخفاء', 'eye', 'secondary'],
                'delete' => ['حذف', 'trash', 'danger'],
            ]" />

        <x-admin.card :title="'التقييمات المسجلة ('.$reviews->total().')'" :padding="false">
                @if($reviews->isEmpty() && request()->hasAny(['q', 'status', 'rating']))
                    <x-admin.empty-state icon="search" title="لا توجد تقييمات مطابقة للبحث" description="جرّب كلمات أخرى أو امسح التصفية." />
                @elseif($reviews->isEmpty())
                    <x-admin.empty-state icon="star" title="لا توجد تقييمات مسجلة بعد"
                        description="أضف آراء عملائك لتظهر في قسم آراء العملاء بالصفحة الرئيسية." />
                @else
                    <x-admin.table :sort-url="route('admin.reorder', 'reviews')">
                        <x-slot:head>
                            <th scope="col" class="ps-6 py-4 w-10"><x-admin.bulk-checkbox /></th>
                            <th scope="col" class="px-6 py-4">الحالة</th>
                            <th scope="col" class="px-6 py-4">العميل</th>
                            <th scope="col" class="px-6 py-4">التقييم</th>
                            <th scope="col" class="px-6 py-4">الخدمة</th>
                            <th scope="col" class="px-6 py-4">نص التقييم</th>
                            <th scope="col" class="px-6 py-4 text-center">إجراءات</th>
                        </x-slot:head>
    
                        @foreach($reviews as $rev)
                            <tr class="hover:bg-slate-800/40 transition-colors" data-sort-id="{{ $rev->id }}" x-sort:item="{{ $rev->id }}">
                                    <td data-label="تحديد" class="ps-6 py-4"><div class="flex items-center gap-1"><x-admin.sort-handle label="اسحب لإعادة ترتيب التقييم" /><x-admin.bulk-checkbox :value="$rev->id" label="تحديد تقييم {{ $rev->client_name }}" /></div></td>
                                <td data-label="الحالة" class="px-6 py-4 whitespace-nowrap">
                                    <form action="{{ route('admin.reviews.toggle', $rev) }}" method="POST">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit"
                                            class="px-2.5 py-1 rounded-full text-xs font-bold transition-colors {{ $rev->is_approved ? 'bg-emerald-500/10 text-emerald-400 border border-emerald-500/20 hover:bg-emerald-500/20' : 'bg-slate-800 text-slate-400 hover:bg-slate-700' }}"
                                            aria-label="{{ $rev->is_approved ? 'معتمد ومنشور، اضغط لإخفائه' : 'مخفي، اضغط لاعتماده ونشره' }}">
                                            {{ $rev->is_approved ? 'معتمد ومنشور' : 'مخفي' }}
                                        </button>
                                    </form>
                                </td>
                                <td data-label="العميل" class="px-6 py-4 whitespace-nowrap font-bold text-white">
                                    {{ $rev->client_name }}
                                    <div class="text-xs text-slate-400 font-normal">{{ $rev->client_title }}</div>
                                </td>
                                <td data-label="التقييم" class="px-6 py-4 text-amber-400 font-black whitespace-nowrap">
                                    <span aria-label="{{ $rev->rating }} من 5 نجوم">{{ str_repeat('★', $rev->rating) }}<span class="text-slate-700">{{ str_repeat('★', 5 - $rev->rating) }}</span></span>
                                </td>
                                <td data-label="الخدمة" class="px-6 py-4 text-slate-300 whitespace-nowrap">{{ $rev->service_rendered ?? '—' }}</td>
                                <td data-label="نص التقييم" class="px-6 py-4 text-slate-300 max-w-xs">
                                    <p class="line-clamp-2">{{ $rev->comment }}</p>
                                </td>
                                <td data-label="" class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex items-center justify-center gap-2">
                                        <x-admin.icon-button icon="edit" label="تعديل تقييم {{ $rev->client_name }}"
                                            x-on:click="$dispatch('open-modal', { name: 'edit-review', payload: {{ \Illuminate\Support\Js::from($editPayload($rev)) }} })" />
                                        <form action="{{ route('admin.reviews.destroy', $rev) }}" method="POST"
                                            data-confirm-title="تأكيد حذف التقييم"
                                            data-item-name="تقييم: {{ $rev->client_name }} ({{ $rev->rating }} نجوم)"
                                            data-confirm-message="هل أنت متأكد من حذف تقييم العميل؟ سيتم حذفه من الموقع بشكل نهائي.">
                                            @csrf
                                            @method('DELETE')
                                            <x-admin.icon-button type="submit" icon="trash" variant="danger" label="حذف تقييم {{ $rev->client_name }}" class="btn-delete" />
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </x-admin.table>
    
                    @if($reviews->hasPages())
                        <div class="p-6 border-t border-slate-800">{{ $reviews->links() }}</div>
                    @endif
                @endif
            </x-admin.card>
        </div>

    </div>

    <!-- Edit Review Modal -->
    <x-admin.modal name="edit-review" title="تعديل بيانات التقييم" :open-on-load="$reopenEdit" :payload="$reopenPayload">
        <form :action="payload.action" method="POST" class="space-y-4">
            @csrf
            @method('PUT')
            <input type="hidden" name="_bag" value="edit">
            <input type="hidden" name="_edit_id" :value="payload.id">

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <x-admin.form.input bag="edit" name="client_name" label="اسم العميل" required autofocus x-model="payload.client_name" />
                <x-admin.form.input bag="edit" name="client_title" label="المدينة أو الحي" x-model="payload.client_title" />
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <x-admin.form.select bag="edit" name="rating" label="التقييم بالنجوم" :options="$ratingOptions" x-model="payload.rating" />
                <x-admin.form.input bag="edit" name="service_rendered" label="نوع الخدمة" x-model="payload.service_rendered" />
            </div>

            <x-admin.form.textarea bag="edit" name="comment" label="نص التقييم" rows="3" required x-model="payload.comment" />

            <x-admin.form.checkbox bag="edit" name="is_approved" label="معتمد ومنشور على الموقع" x-model="payload.is_approved" />

            <div class="pt-4 flex justify-end gap-3 border-t border-slate-800">
                <x-admin.button type="button" variant="secondary" x-on:click="hide()">إلغاء</x-admin.button>
                <x-admin.button icon="check" loading-text="جاري الحفظ...">حفظ التعديلات</x-admin.button>
            </div>
        </form>
    </x-admin.modal>

@endsection
