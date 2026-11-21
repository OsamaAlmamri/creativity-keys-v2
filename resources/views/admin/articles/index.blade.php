@extends('admin.layouts.app')

@section('page_title', 'إدارة المقالات والمدونة')

@section('content')

    @php($status = request('status'))

    <div class="space-y-6">

        <x-admin.page-header title="المقالات والنصائح التوعوية"
            subtitle="نشر وإدارة المقالات والمدونة التعليمية لتعزيز أمان العملاء وظهور الموقع في محركات البحث (SEO)">
            <x-slot:actions>
                <x-admin.button :href="route('admin.articles.create')" icon="plus">كتابة مقال جديد</x-admin.button>
            </x-slot:actions>
        </x-admin.page-header>

        <!-- Filters -->
        <div class="flex flex-col gap-3">
            <nav class="flex flex-wrap items-center gap-2" aria-label="تصفية حسب حالة النشر">
                <x-admin.filter-pill :href="route('admin.articles.index', request()->only(['category', 'q']))" :active="! $status">جميع المقالات</x-admin.filter-pill>
                <x-admin.filter-pill :href="route('admin.articles.index', ['status' => 'published'] + request()->only(['category', 'q']))" :active="$status === 'published'" variant="emerald">المنشورة فقط</x-admin.filter-pill>
                <x-admin.filter-pill :href="route('admin.articles.index', ['status' => 'draft'] + request()->only(['category', 'q']))" :active="$status === 'draft'">المسودات المخفية</x-admin.filter-pill>
            </nav>

            <x-admin.filter-bar :action="route('admin.articles.index')" :keep="['status']" placeholder="ابحث بعنوان المقال أو ملخصه...">
                <x-admin.filter-select name="category" label="التصنيف:" placeholder="كل التصنيفات"
                    :options="$categories->filter()->mapWithKeys(fn ($category) => [$category => $category])" />
            </x-admin.filter-bar>
        </div>

        <div x-data="bulkSelect(@js($articles->pluck('id')))" class="space-y-3">
            <x-admin.bulk-bar resource="articles" noun="مقال" :actions="[
                'publish' => ['نشر', 'check', 'success'],
                'unpublish' => ['تحويل لمسودة', 'eye', 'secondary'],
                'delete' => ['حذف', 'trash', 'danger'],
            ]" />

        <x-admin.card :padding="false">
                @if($articles->isEmpty())
                    <x-admin.empty-state icon="document"
                        :title="request()->hasAny(['status', 'category', 'q']) ? 'لا توجد مقالات مطابقة للتصفية الحالية' : 'لا توجد مقالات مضافة حالياً'"
                        description="المقالات التوعوية تساعد العملاء وتحسن ظهور الموقع في نتائج البحث.">
                        <x-admin.button :href="route('admin.articles.create')" icon="plus">كتابة مقال جديد</x-admin.button>
                    </x-admin.empty-state>
                @else
                    <x-admin.table>
                        <x-slot:head>
                            <th scope="col" class="ps-6 py-4 w-10"><x-admin.bulk-checkbox /></th>
                            <th scope="col" class="px-6 py-4">المقال</th>
                            <th scope="col" class="px-6 py-4">التصنيف</th>
                            <th scope="col" class="px-6 py-4 text-center">المشاهدات</th>
                            <th scope="col" class="px-6 py-4">الحالة</th>
                            <th scope="col" class="px-6 py-4">تاريخ النشر</th>
                            <th scope="col" class="px-6 py-4 text-center">إجراءات</th>
                        </x-slot:head>
    
                        @foreach($articles as $art)
                            <tr class="hover:bg-slate-800/40 transition-colors">
                                    <td data-label="تحديد" class="ps-6 py-4"><x-admin.bulk-checkbox :value="$art->id" label="تحديد مقال {{ $art->title }}" /></td>
                                <td data-label="" class="px-6 py-4">
                                    <div class="flex items-center gap-3">
                                        <div class="w-12 h-12 rounded-xl overflow-hidden bg-slate-950 shrink-0 border border-slate-800">
                                            <img src="{{ $art->image_url }}" alt="" loading="lazy" class="w-full h-full object-cover">
                                        </div>
                                        <div class="max-w-sm min-w-0">
                                            <a href="{{ route('admin.articles.edit', $art) }}"
                                                class="article-title font-bold text-white hover:text-amber-400 transition-colors line-clamp-1 block text-sm"
                                                title="{{ $art->title }}">{{ $art->title }}</a>
                                            <div class="text-xs text-slate-400 line-clamp-1 mt-0.5">{{ $art->excerpt }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td data-label="التصنيف" class="px-6 py-4 whitespace-nowrap">
                                    <span class="px-2.5 py-1 rounded-full bg-slate-800 text-amber-400 border border-slate-750 font-bold">{{ $art->category }}</span>
                                </td>
                                <td data-label="المشاهدات" class="px-6 py-4 whitespace-nowrap md:text-center font-mono text-slate-300">{{ number_format($art->views_count) }}</td>
                                <td data-label="الحالة" class="px-6 py-4 whitespace-nowrap">
                                    <form action="{{ route('admin.articles.toggle', $art) }}" method="POST">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit"
                                            class="px-2.5 py-1 rounded-full text-xs font-bold transition-colors {{ $art->is_published ? 'bg-emerald-500/10 text-emerald-400 border border-emerald-500/20 hover:bg-emerald-500/20' : 'bg-slate-800 text-slate-400 hover:bg-slate-700' }}"
                                            aria-label="{{ $art->is_published ? 'منشور، اضغط لإخفاء المقال' : 'مسودة، اضغط لنشر المقال' }}">
                                            {{ $art->is_published ? 'منشور' : 'مسودة' }}
                                        </button>
                                    </form>
                                </td>
                                <td data-label="تاريخ النشر" class="px-6 py-4 whitespace-nowrap font-mono text-slate-400">
                                    {{ $art->published_at ? $art->published_at->format('Y-m-d') : 'لم ينشر' }}
                                </td>
                                <td data-label="" class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex items-center justify-center gap-2">
                                        <x-admin.icon-button icon="edit" label="تعديل المقال" :href="route('admin.articles.edit', $art)" />
                                        <x-admin.icon-button icon="eye" label="معاينة المقال في الموقع" :href="route('articles.show', $art->slug)" target="_blank" rel="noopener" />
                                        <form action="{{ route('admin.articles.destroy', $art) }}" method="POST"
                                            data-confirm-title="تأكيد حذف المقال" data-item-name="{{ $art->title }}"
                                            data-confirm-message="هل أنت متأكد من رغبتك في حذف هذا المقال نهائياً من المدونة؟">
                                            @csrf
                                            @method('DELETE')
                                            <x-admin.icon-button type="submit" icon="trash" variant="danger" label="حذف المقال" class="btn-delete" />
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </x-admin.table>
    
                    @if($articles->hasPages())
                        <div class="p-6 border-t border-slate-800">{{ $articles->withQueryString()->links() }}</div>
                    @endif
                @endif
            </x-admin.card>
        </div>

    </div>

@endsection
