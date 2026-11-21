@php
    $isEdit = isset($article) && $article->exists;
    $article ??= new \App\Models\Article;
    $categorySuggestions = collect($existingCategories ?? [])
        ->merge(['مفاتيح سيارات', 'أقفال ذكية', 'نصائح أمنية', 'طوارئ وفتح أبواب', 'خزنات وتجوري'])
        ->filter()
        ->unique();
@endphp

<div class="space-y-6">
    <x-admin.form.input name="title" label="عنوان المقال الرئيسي" :value="$article->title" required :counter="70"
        placeholder="مثال: كيف تحافظ على بطارية ريموت سيارتك الذكية من التلف؟" />

    <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">
        <x-admin.form.input name="category" label="التصنيف" list="article-categories" required
            :value="$article->category ?? 'مفاتيح سيارات'" />
        <datalist id="article-categories">
            @foreach($categorySuggestions as $suggestion)
                <option value="{{ $suggestion }}"></option>
            @endforeach
        </datalist>

        <x-admin.form.input name="slug" :label="$isEdit ? 'الرابط المخصص (Slug)' : 'الرابط المخصص (Slug - اختياري)'"
            :value="$article->slug" dir="ltr" class="font-mono" placeholder="auto-generated-if-empty"
            :hint="$isEdit ? 'تغيير الرابط يغيّر عنوان صفحة المقال المؤرشفة في محركات البحث.' : 'اتركه فارغاً ليتم توليده آلياً من العنوان.'" />

        <x-admin.form.input name="read_time" label="وقت القراءة التقديري" :value="$article->read_time ?? '4 دقائق قراءة'" />
    </div>

    <x-admin.form.textarea name="excerpt" label="المقدمة والملخص المختصر" rows="2" required :counter="160"
        :value="$article->excerpt" placeholder="سطرين يوضحان فكرة المقال وتظهر في بطاقة المعاينة والبحث" />

    <x-admin.form.rich-editor name="content" label="نص ومحتوى المقال بالكامل" required :value="$article->content"
        hint="استخدم العناوين والقوائم لتسهيل القراءة وتحسين الظهور في محركات البحث." />

    <!-- Cover image -->
    <fieldset class="p-4 sm:p-5 rounded-2xl bg-slate-950 border border-slate-800 space-y-4">
        <legend class="px-2 text-xs font-bold text-slate-300">صورة الغلاف</legend>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
            <x-admin.form.file-input name="image_file" :label="$isEdit ? 'رفع صورة جديدة من جهازك' : 'رفع صورة الغلاف (من جهازك)'"
                :current="$article->image_url" hint="JPG أو PNG أو WEBP، بحد أقصى 5 ميجابايت." />

            <x-admin.form.input inputmode="url" name="image_url" label="أو رابط صورة مباشر (URL)" :value="$article->image_url"
                dir="ltr" placeholder="https://images.unsplash.com/..." hint="يُستخدم الرابط فقط إذا لم ترفع ملفاً." />
        </div>
    </fieldset>

    <!-- SEO -->
    <fieldset class="p-4 sm:p-5 rounded-2xl bg-slate-950 border border-slate-800 space-y-4">
        <legend class="px-2 text-xs font-bold text-slate-300">إعدادات محركات البحث (اختياري)</legend>
        <x-admin.form.input name="meta_title" label="عنوان الصفحة في نتائج البحث (Meta Title)" :value="$article->meta_title" :counter="60"
            hint="إن تُرك فارغاً يُستخدم عنوان المقال." />
        <x-admin.form.textarea name="meta_description" label="وصف الصفحة في نتائج البحث (Meta Description)" rows="2"
            :value="$article->meta_description" :counter="160" hint="إن تُرك فارغاً يُستخدم الملخص المختصر." />
    </fieldset>

    <x-modern-switch name="is_published" id="is_published" :checked="(bool) old('is_published', $article->is_published ?? true)"
        label="حالة النشر: متاح للزوار" subtitle="نشر المقال فوراً في قسم المقالات والمدونة في الموقع الرئيسي" color="emerald"
        activeBadge="منشور" inactiveBadge="مسودة" />

    <x-admin.form.input type="datetime-local" name="published_at" label="تاريخ ووقت النشر (اختياري)" dir="ltr" class="sm:max-w-xs"
        :value="$article->published_at?->copy()->setTimezone(config('app.display_timezone'))->format('Y-m-d\TH:i')"
        hint="اختر وقتاً مستقبلياً لجدولة النشر: يبقى المقال مخفياً عن الزوار حتى يحين الموعد (مع تفعيل حالة النشر)." />

    <div class="pt-4 flex items-center justify-end gap-3 border-t border-slate-800">
        <x-admin.button variant="secondary" :href="route('admin.articles.index')">إلغاء</x-admin.button>
        <x-admin.button icon="check" loading-text="جاري الحفظ...">{{ $isEdit ? 'حفظ التعديلات' : 'حفظ ونشر المقال' }}</x-admin.button>
    </div>
</div>
