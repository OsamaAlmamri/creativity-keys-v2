@extends('admin.layouts.app')

@section('page_title', 'إدارة خدمات المحل')

@section('content')

    <div class="space-y-6">

        <x-admin.page-header title="الخدمات المعروضة في الموقع"
            subtitle="يمكنك إضافة أو تعديل أو حذف أي خدمة تظهر لزوار الموقع">
            <x-slot:actions>
                <x-admin.button :href="route('admin.service-categories.index')" variant="secondary" icon="folder">أصناف الخدمات</x-admin.button>
                <x-admin.button :href="route('admin.services.create')" icon="plus">إضافة خدمة جديدة</x-admin.button>
            </x-slot:actions>
        </x-admin.page-header>

        <x-admin.filter-bar :action="route('admin.services.index')" placeholder="ابحث باسم الخدمة أو وصفها...">
            <x-admin.filter-select name="category" label="الصنف:" :options="$categories" />
            <x-admin.filter-select name="status" label="الحالة:" :options="['active' => 'نشطة', 'inactive' => 'معطلة']" />
        </x-admin.filter-bar>

        @if($services->isEmpty() && request()->hasAny(['q', 'category', 'status']))
            <x-admin.card :padding="false">
                <x-admin.empty-state icon="search" title="لا توجد خدمات مطابقة للبحث" description="جرّب كلمات أخرى أو امسح التصفية." />
            </x-admin.card>
        @elseif($services->isEmpty())
            <x-admin.card :padding="false">
                <x-admin.empty-state icon="key" title="لا توجد خدمات مضافة حتى الآن"
                    description="أضف أول خدمة لتظهر لزوار الموقع في الصفحة الرئيسية وصفحة الخدمات.">
                    <x-admin.button :href="route('admin.services.create')" icon="plus">إضافة خدمة جديدة</x-admin.button>
                </x-admin.empty-state>
            </x-admin.card>
        @else
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6" x-data="sortableList(@js(route('admin.reorder', 'services')))" x-sort="persist()">
                @foreach($services as $service)
                    <article class="bg-slate-900 border border-slate-800 rounded-3xl p-6 flex flex-col justify-between shadow-lg" data-sort-id="{{ $service->id }}" x-sort:item="{{ $service->id }}">
                        <div class="space-y-4">
                            <div class="flex items-start justify-between">
                                <div class="w-12 h-12 rounded-2xl bg-amber-500/10 text-amber-400 flex items-center justify-center">
                                    <x-admin.icon name="key" class="w-6 h-6" />
                                </div>
                                <div class="flex items-center gap-2">
                                    <x-admin.sort-handle label="اسحب لإعادة ترتيب الخدمة" />
                                    @if($service->is_emergency)
                                        <x-badge variant="red" size="xs">طوارئ</x-badge>
                                    @endif
                                    <x-admin.status-toggle :action="route('admin.services.toggle', $service)" :active="$service->is_active"
                                        on="نشطة" off="معطلة" on-hint="اضغط لإيقاف الخدمة" off-hint="اضغط لتفعيل الخدمة" />
                                </div>
                            </div>

                            <div>
                                @if($service->category)
                                    <span class="inline-block px-2.5 py-0.5 rounded-full bg-slate-800 text-amber-400 text-xs font-bold mb-1.5 border border-slate-750">
                                        {{ $service->category->name }}
                                    </span>
                                @endif
                                <h3 class="text-base font-bold text-white mb-1">{{ $service->title }}</h3>
                                <p class="text-xs text-slate-400 leading-relaxed">{{ $service->short_description }}</p>
                            </div>

                            <div class="text-xs text-amber-400 font-bold">
                                {{ $service->price_starting_at ?? 'السعر عند الطلب' }}
                            </div>
                        </div>

                        <div class="pt-4 mt-4 border-t border-slate-800 flex items-center justify-between">
                            <div class="text-xs text-slate-400">ترتيب الظهور: {{ $service->sort_order }}</div>
                            <div class="flex items-center gap-2">
                                <x-admin.icon-button icon="external" variant="primary" label="معاينة صفحة الخدمة في الموقع"
                                    :href="route('services.show', $service->slug)" target="_blank" rel="noopener" />
                                <x-admin.icon-button icon="edit" label="تعديل الخدمة" :href="route('admin.services.edit', $service)" />
                                <form action="{{ route('admin.services.duplicate', $service) }}" method="POST">
                                    @csrf
                                    <x-admin.icon-button type="submit" icon="document" label="نسخ الخدمة كمسودة جديدة" />
                                </form>
                                @can('delete', $service)
                                <form action="{{ route('admin.services.destroy', $service) }}" method="POST"
                                    data-confirm-title="تأكيد حذف الخدمة الفنية" data-item-name="{{ $service->title }}"
                                    data-confirm-message="هل أنت متأكد من رغبتك في حذف هذه الخدمة؟ سيتم إزالتها نهائياً من الموقع.">
                                    @csrf
                                    @method('DELETE')
                                    <x-admin.icon-button type="submit" icon="trash" variant="danger" label="حذف الخدمة" class="btn-delete" />
                                </form>
                                @endcan
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>
        @endif

        @if($services->hasPages())
            <div class="pt-4">{{ $services->links() }}</div>
        @endif

    </div>

@endsection
