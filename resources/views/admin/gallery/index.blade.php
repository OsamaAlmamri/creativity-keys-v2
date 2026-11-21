@extends('admin.layouts.app')

@section('page_title', 'إدارة معرض الصور والأعمال')

@section('content')

    @php
        $categorySuggestions = collect($categories ?? [])
            ->merge(['مفاتيح سيارات', 'أقفال ذكية', 'طوارئ وفتح أبواب', 'خزنات وتجوري', 'أجهزة ومعدات'])
            ->filter()
            ->unique();

        $editPayload = fn ($item) => [
            'action' => route('admin.gallery.update', $item),
            'id' => $item->id,
            'title' => $item->title,
            'category' => $item->category,
            'image_url' => $item->image_url,
            'description' => $item->description ?? '',
            'sort_order' => $item->sort_order,
            'is_active' => (bool) $item->is_active,
        ];

        $reopenEdit = old('_bag') === 'edit' && old('_edit_id');
        $reopenPayload = $reopenEdit ? [
            'action' => route('admin.gallery.update', old('_edit_id')),
            'id' => old('_edit_id'),
            'title' => old('title', ''),
            'category' => old('category', ''),
            'image_url' => old('image_url', ''),
            'description' => old('description', ''),
            'sort_order' => old('sort_order', 0),
            'is_active' => (bool) old('is_active'),
        ] : [];
    @endphp

    <div class="space-y-8">

        <x-admin.page-header title="معرض الصور والأعمال"
            subtitle="إضافة صور من أعمال الورشة والأجهزة والأقفال لعرضها للزوار" />

        <datalist id="gallery-categories">
            @foreach($categorySuggestions as $suggestion)
                <option value="{{ $suggestion }}"></option>
            @endforeach
        </datalist>

        <!-- Add Photo -->
        <x-admin.card title="إضافة عمل أو صورة جديدة للمعرض">
            <form action="{{ route('admin.gallery.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                @csrf

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <x-admin.form.input name="title" label="عنوان الصورة / العمل" required placeholder="مثال: برمجة بصمة لاندكروزر 2024" />
                    <x-admin.form.input name="category" label="التصنيف" required list="gallery-categories" value="مفاتيح سيارات"
                        placeholder="اختر أو اكتب تصنيف جديد" />
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <x-admin.form.file-input name="image_file" label="رفع ملف صورة من جهازك (خيار 1)"
                        hint="JPG أو PNG أو WEBP، بحد أقصى 5 ميجابايت." />
                    <x-admin.form.input inputmode="url" name="image_url" label="أو رابط صورة مباشر (خيار 2)" dir="ltr"
                        placeholder="https://images.unsplash.com/..." />
                </div>

                <x-admin.form.input name="description" label="وصف موجز للعمل (اختياري)"
                    placeholder="مثال: تم قص المفتاح بالليزر في موقع العميل خلال 20 دقيقة" />

                <div class="flex justify-end">
                    <x-admin.button icon="upload" loading-text="جاري الرفع...">إضافة إلى المعرض</x-admin.button>
                </div>
            </form>
        </x-admin.card>

        <!-- Existing Photos -->
        <section class="space-y-4" aria-labelledby="gallery-items-title">
            <h3 id="gallery-items-title" class="text-base font-bold text-white">الصور المعروضة حالياً ({{ $items->total() }})</h3>

            <x-admin.filter-bar :action="route('admin.gallery.index')" placeholder="ابحث بعنوان الصورة أو وصفها...">
                <x-admin.filter-select name="category" label="التصنيف:"
                    :options="$categories->filter()->mapWithKeys(fn ($category) => [$category => $category])" />
                <x-admin.filter-select name="status" label="الحالة:" :options="['active' => 'ظاهرة', 'hidden' => 'مخفية']" />
            </x-admin.filter-bar>

            @if($items->isEmpty() && request()->hasAny(['q', 'category', 'status']))
                <x-admin.card :padding="false">
                    <x-admin.empty-state icon="search" title="لا توجد صور مطابقة للبحث" description="جرّب كلمات أخرى أو امسح التصفية." />
                </x-admin.card>
            @elseif($items->isEmpty())
                <x-admin.card :padding="false">
                    <x-admin.empty-state icon="image" title="لا توجد صور في المعرض حالياً"
                        description="أضف صوراً من أعمالك لتظهر في معرض الأعمال بالموقع." />
                </x-admin.card>
            @else
                <div x-data="bulkSelect(@js($items->pluck('id')))" class="space-y-4">
                <x-admin.bulk-bar resource="gallery" noun="صورة" :actions="[
                    'show' => ['إظهار في المعرض', 'eye', 'success'],
                    'hide' => ['إخفاء', 'close', 'secondary'],
                    'delete' => ['حذف', 'trash', 'danger'],
                ]" />
                <label class="inline-flex items-center gap-2 text-xs font-bold text-slate-400 cursor-pointer">
                    <x-admin.bulk-checkbox />
                    تحديد كل الصور في هذه الصفحة
                </label>
                <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6" x-data="sortableList(@js(route('admin.reorder', 'gallery')))" x-sort="persist()">
                    @foreach($items as $item)
                        <article class="relative bg-slate-900 border border-slate-800 rounded-3xl overflow-hidden shadow-lg group flex flex-col" data-sort-id="{{ $item->id }}" x-sort:item="{{ $item->id }}"
                            :class="selected.includes('{{ $item->id }}') && 'ring-2 ring-amber-400'">
                            <div class="relative h-48 overflow-hidden bg-slate-950">
                                <img src="{{ $item->image_url }}" alt="{{ $item->title }}" loading="lazy"
                                    class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                                <span class="absolute top-3 end-3 p-1.5 rounded-lg bg-slate-950/80 backdrop-blur-sm">
                                    <x-admin.bulk-checkbox :value="$item->id" label="تحديد {{ $item->title }}" class="block" />
                                </span>
                            </div>

                            <div class="p-4 space-y-1 flex-1">
                                <span class="inline-block px-2 py-0.5 rounded-full bg-slate-800 text-amber-400 text-xs font-bold">{{ $item->category }}</span>
                                <h4 class="text-sm font-bold text-white truncate" title="{{ $item->title }}">{{ $item->title }}</h4>
                                @if($item->description)
                                    <p class="text-xs text-slate-400 line-clamp-1">{{ $item->description }}</p>
                                @endif
                            </div>

                            <div class="p-3 border-t border-slate-800/80 flex items-center justify-between gap-2">
                                <span class="flex items-center gap-1 text-xs text-slate-400"><x-admin.sort-handle label="اسحب لإعادة ترتيب الصورة" /> الترتيب: {{ $item->sort_order }}</span>
                                <div class="flex items-center gap-2">
                                    <x-admin.status-toggle :action="route('admin.gallery.toggle', $item)" :active="$item->is_active"
                                        on="ظاهرة" off="مخفية" on-hint="اضغط لإخفاء الصورة" off-hint="اضغط لإظهار الصورة" />
                                    <x-admin.icon-button icon="eye" label="معاينة الصورة بالحجم الكامل" :href="$item->image_url" target="_blank" rel="noopener" />
                                    <x-admin.icon-button icon="edit" label="تعديل {{ $item->title }}"
                                        x-on:click="$dispatch('open-modal', { name: 'edit-gallery', payload: {{ \Illuminate\Support\Js::from($editPayload($item)) }} })" />
                                    @can('delete', $item)
                                    <form action="{{ route('admin.gallery.destroy', $item) }}" method="POST"
                                        data-confirm-title="تأكيد حذف الصورة" data-item-name="{{ $item->title }}"
                                        data-confirm-message="هل أنت متأكد من رغبتك في حذف هذه الصورة من معرض الأعمال؟">
                                        @csrf
                                        @method('DELETE')
                                        <x-admin.icon-button type="submit" icon="trash" variant="danger" label="حذف {{ $item->title }}" class="btn-delete" />
                                    </form>
                                    @endcan
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>

                </div>
                @if($items->hasPages())
                    <div class="pt-2">{{ $items->links() }}</div>
                @endif
            @endif
        </section>

    </div>

    <!-- Edit Gallery Item Modal -->
    <x-admin.modal name="edit-gallery" title="تعديل عنصر معرض الأعمال" :open-on-load="$reopenEdit" :payload="$reopenPayload">
        <form :action="payload.action" method="POST" enctype="multipart/form-data" class="space-y-4">
            @csrf
            @method('PUT')
            <input type="hidden" name="_bag" value="edit">
            <input type="hidden" name="_edit_id" :value="payload.id">

            <div class="flex items-center gap-4 p-3 rounded-2xl bg-slate-950 border border-slate-800">
                <img :src="payload.image_url" alt="الصورة الحالية" class="w-20 h-16 rounded-xl object-cover border border-slate-800 shrink-0" x-show="payload.image_url">
                <p class="text-xs text-slate-400">الصورة الحالية. ارفع ملفاً أو ضع رابطاً جديداً لاستبدالها.</p>
            </div>

            <x-admin.form.input bag="edit" name="title" label="عنوان الصورة / العمل" required autofocus x-model="payload.title" />
            <x-admin.form.input bag="edit" name="category" label="التصنيف" required list="gallery-categories" x-model="payload.category" />
            <x-admin.form.input bag="edit" inputmode="url" name="image_url" label="رابط الصورة (URL)" dir="ltr" x-model="payload.image_url" />
            <x-admin.form.file-input bag="edit" name="image_file" label="أو استبدال برفع ملف صورة جديد" />
            <x-admin.form.input bag="edit" name="description" label="الوصف" x-model="payload.description" />

            <div class="grid grid-cols-2 gap-4 items-end">
                <x-admin.form.input bag="edit" type="number" name="sort_order" label="ترتيب الظهور" x-model="payload.sort_order" />
                <div class="pb-2.5">
                    <x-admin.form.checkbox bag="edit" name="is_active" label="ظاهرة في المعرض" x-model="payload.is_active" />
                </div>
            </div>

            <div class="pt-4 flex justify-end gap-3 border-t border-slate-800">
                <x-admin.button type="button" variant="secondary" x-on:click="hide()">إلغاء</x-admin.button>
                <x-admin.button icon="check" loading-text="جاري الحفظ...">حفظ التعديلات</x-admin.button>
            </div>
        </form>
    </x-admin.modal>

@endsection
