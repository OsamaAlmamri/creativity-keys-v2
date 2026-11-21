@extends('admin.layouts.app')

@section('page_title', 'إدارة أصناف الخدمات')

@section('breadcrumbs')
    <x-admin.crumb :href="route('admin.services.index')">الخدمات</x-admin.crumb>
@endsection

@section('content')

    @php
        $categoryIcons = [
            'key' => 'مفتاح عام (Key)',
            'car-key' => 'مفتاح سيارة (Car Key)',
            'lock-open' => 'قفل مفتوح (Lockout)',
            'cpu-chip' => 'أقفال ذكية (Smart Locks)',
            'shield-check' => 'خزنة وتجوري (Safe / Security)',
            'truck' => 'ورشة متنقلة (Mobile)',
        ];

        $editPayload = fn ($category) => [
            'action' => route('admin.service-categories.update', $category),
            'id' => $category->id,
            'name' => $category->name,
            'slug' => $category->slug,
            'icon' => $category->icon ?: 'key',
            'description' => $category->description ?? '',
            'sort_order' => $category->sort_order,
            'is_active' => (bool) $category->is_active,
        ];

        // Re-open the edit modal with the submitted values after a failed update.
        $reopenEdit = old('_bag') === 'edit' && old('_edit_id');
        $reopenPayload = $reopenEdit ? [
            'action' => route('admin.service-categories.update', old('_edit_id')),
            'id' => old('_edit_id'),
            'name' => old('name', ''),
            'slug' => old('slug', ''),
            'icon' => old('icon', 'key'),
            'description' => old('description', ''),
            'sort_order' => old('sort_order', 0),
            'is_active' => (bool) old('is_active'),
        ] : [];
    @endphp

    <div class="space-y-8">

        <x-admin.page-header title="أصناف وتصنيفات الخدمات"
            subtitle="تقسيم وتنظيم خدمات المحل (مثل: مفاتيح السيارات، فتح الأبواب، الأقفال الذكية، الخزنات)">
            <x-slot:actions>
                <x-admin.button variant="ghost" icon="arrow-back" :href="route('admin.services.index')">العودة لقائمة الخدمات</x-admin.button>
            </x-slot:actions>
        </x-admin.page-header>

        <!-- Add Category -->
        <x-admin.card title="إضافة صنف خدمة جديد">
            <form action="{{ route('admin.service-categories.store') }}" method="POST" class="space-y-6">
                @csrf

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">
                    <x-admin.form.input name="name" label="اسم صنف الخدمة" required placeholder="مثال: أقفال الأبواب السكنية" />
                    <x-admin.form.select name="icon" label="أيقونة الصنف" :options="$categoryIcons" value="key" />
                    <x-admin.form.input type="number" name="sort_order" label="ترتيب الظهور" :value="0" />
                </div>

                <x-admin.form.input name="description" label="وصف توضيحي لهذا الصنف (اختياري)"
                    placeholder="شرح مختصر عن نوعية الخدمات التي تندرج تحت هذا الصنف" />

                <div class="flex flex-wrap items-center justify-between gap-4 pt-2">
                    <x-admin.form.checkbox name="is_active" label="صنف نشط ومفعل" :checked="true" />
                    <x-admin.button icon="plus" loading-text="جاري الإضافة...">إضافة الصنف</x-admin.button>
                </div>
            </form>
        </x-admin.card>

        <!-- Categories Table -->
        <x-admin.card :title="'الأصناف الحالية ('.$categories->count().')'" :padding="false">
            @if($categories->isEmpty())
                <x-admin.empty-state icon="folder" title="لا توجد أصناف مضافة حتى الآن"
                    description="أضف صنفاً لتنظيم الخدمات وتسهيل تصفحها للزوار." />
            @else
                <x-admin.table :sort-url="route('admin.reorder', 'categories')">
                    <x-slot:head>
                        <th scope="col" class="ps-6 py-4 w-10"><span class="sr-only">ترتيب</span></th>
                        <th scope="col" class="px-6 py-4">اسم الصنف</th>
                        <th scope="col" class="px-6 py-4">الرمز التعريفي (Slug)</th>
                        <th scope="col" class="px-6 py-4">الوصف</th>
                        <th scope="col" class="px-6 py-4 text-center">عدد الخدمات التابعة</th>
                        <th scope="col" class="px-6 py-4">الحالة</th>
                        <th scope="col" class="px-6 py-4 text-center">الترتيب</th>
                        <th scope="col" class="px-6 py-4 text-center">إجراءات</th>
                    </x-slot:head>

                    @foreach($categories as $cat)
                        <tr class="hover:bg-slate-800/40 transition-colors" data-sort-id="{{ $cat->id }}" x-sort:item="{{ $cat->id }}">
                            <td data-label="ترتيب" class="ps-6 py-4"><x-admin.sort-handle label="اسحب لإعادة ترتيب الصنف" /></td>
                            <td data-label="اسم الصنف" class="px-6 py-4 font-bold text-white whitespace-nowrap">
                                <div class="flex items-center gap-2.5">
                                    <div class="w-8 h-8 rounded-lg bg-amber-500/10 text-amber-400 flex items-center justify-center">
                                        <x-admin.icon name="key" />
                                    </div>
                                    <span>{{ $cat->name }}</span>
                                </div>
                            </td>
                            <td data-label="Slug" class="px-6 py-4 font-mono text-slate-400 whitespace-nowrap" dir="ltr">{{ $cat->slug }}</td>
                            <td data-label="الوصف" class="px-6 py-4 text-slate-300 max-w-xs">
                                <span class="line-clamp-1">{{ $cat->description ?? '—' }}</span>
                            </td>
                            <td data-label="الخدمات" class="px-6 py-4 md:text-center whitespace-nowrap">
                                <span class="px-2.5 py-1 rounded-full bg-slate-800 text-amber-400 font-bold">{{ $cat->services_count }} خدمات</span>
                            </td>
                            <td data-label="الحالة" class="px-6 py-4 whitespace-nowrap">
                                <x-badge :variant="$cat->is_active ? 'emerald' : 'slate'" size="xs">{{ $cat->is_active ? 'نشط' : 'معطل' }}</x-badge>
                            </td>
                            <td data-label="الترتيب" class="px-6 py-4 md:text-center font-mono text-slate-400 whitespace-nowrap">{{ $cat->sort_order }}</td>
                            <td data-label="" class="px-6 py-4 whitespace-nowrap">
                                <div class="flex items-center justify-center gap-2">
                                    <x-admin.icon-button icon="edit" label="تعديل الصنف {{ $cat->name }}"
                                        x-data x-on:click="$dispatch('open-modal', { name: 'edit-category', payload: {{ \Illuminate\Support\Js::from($editPayload($cat)) }} })" />
                                    @can('delete', $cat)
                                    <form action="{{ route('admin.service-categories.destroy', $cat) }}" method="POST"
                                        data-confirm-title="تأكيد حذف صنف الخدمات" data-item-name="{{ $cat->name }}"
                                        data-confirm-message="{{ $cat->services_count > 0
                                            ? 'سيتم حذف هذا الصنف وإزالة ارتباط '.$cat->services_count.' خدمة به (ستبقى الخدمات بدون صنف). هل أنت متأكد؟'
                                            : 'هل أنت متأكد من رغبتك في حذف هذا الصنف؟' }}">
                                        @csrf
                                        @method('DELETE')
                                        <x-admin.icon-button type="submit" icon="trash" variant="danger" label="حذف الصنف {{ $cat->name }}" class="btn-delete" />
                                    </form>
                                    @endcan
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </x-admin.table>
            @endif
        </x-admin.card>

    </div>

    <!-- Edit Category Modal -->
    <x-admin.modal name="edit-category" title="تعديل صنف الخدمة" :open-on-load="$reopenEdit" :payload="$reopenPayload">
        <form :action="payload.action" method="POST" class="space-y-4">
            @csrf
            @method('PUT')
            <input type="hidden" name="_bag" value="edit">
            <input type="hidden" name="_edit_id" :value="payload.id">

            <x-admin.form.input bag="edit" name="name" label="اسم صنف الخدمة" required autofocus x-model="payload.name" />
            <x-admin.form.input bag="edit" name="slug" label="الرابط اللطيف (Slug)" dir="ltr" class="font-mono" x-model="payload.slug" />

            <div class="grid grid-cols-2 gap-4">
                <x-admin.form.select bag="edit" name="icon" label="الأيقونة" :options="$categoryIcons" x-model="payload.icon" />
                <x-admin.form.input bag="edit" type="number" name="sort_order" label="ترتيب الظهور" x-model="payload.sort_order" />
            </div>

            <x-admin.form.input bag="edit" name="description" label="الوصف" x-model="payload.description" />

            <x-admin.form.checkbox bag="edit" name="is_active" label="صنف نشط ومفعل" x-model="payload.is_active" />

            <div class="pt-4 flex justify-end gap-3 border-t border-slate-800">
                <x-admin.button type="button" variant="secondary" x-on:click="hide()">إلغاء</x-admin.button>
                <x-admin.button icon="check" loading-text="جاري الحفظ...">حفظ التعديلات</x-admin.button>
            </div>
        </form>
    </x-admin.modal>

@endsection
