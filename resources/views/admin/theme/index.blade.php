@extends('admin.layouts.app')

@section('page_title', 'المظهر والثيم والخطوط')

@section('content')

    @php
        $previewLogo = \App\Models\Setting::get('site_logo');
        $siteName = \App\Models\Setting::get('site_name', 'مفتاح الإبداع');
        $radiusOptions = [
            'sharp' => ['كلاسيكي خفيف (Sharp)', '0.5rem (8px)', 'rounded-lg', 'rounded-md', 'زوايا حادة'],
            'medium' => ['عصري متوازن (Modern - موصى به)', '1rem (16px)', 'rounded-2xl', 'rounded-xl', 'زوايا ناعمة'],
            'pill' => ['منحني فاخر (Curved / Pill)', '1.5rem (24px)', 'rounded-3xl', 'rounded-2xl', 'زوايا دائرية عريضة'],
        ];
        $modeOptions = [
            'dark' => ['🌙', 'الوضع الليلي الفاخر (Dark)', 'موصى به؛ يمنح الموقع فخامة عالية وإضاءات نيون جذابة لخدمات قص الأقفال والمفاتيح.'],
            'light' => ['☀️', 'الوضع النهاري الفاتح (Light)', 'خلفيات بيضاء ناصعة ونظيفة مع تباين فائق للقراءة والوضوح في النهار.'],
            'system' => ['💻', 'تلقائي حسب جهاز الزائر (System)', 'يتبع تلقائياً تفضيل هاتف أو كمبيوتر العميل (Dark / Light).'],
        ];
        $radioCard = 'h-full p-4 rounded-2xl bg-slate-950 border-2 border-slate-800 peer-checked:border-amber-400 peer-checked:bg-slate-900 group-hover:border-slate-700 transition-colors';
    @endphp

    <div class="max-w-5xl mx-auto space-y-8 pb-12"
        x-data="themePreview({{ \Illuminate\Support\Js::from([
            'preset' => old('theme_preset', $current['theme_preset']),
            'presets' => $presets,
            'customColor' => old('theme_custom_color', $current['theme_custom_color']),
            'mode' => old('theme_mode', $current['theme_mode']),
            'font' => old('theme_font', $current['theme_font']),
            'radius' => old('theme_radius', $current['theme_radius']),
        ]) }})">

        <x-admin.page-header title="تخصيص المظهر والثيم والهوية البصرية"
            subtitle="تحكم فوري بألوان الموقع، نمط العرض (ليلي / نهاري)، الخط العربي، وحواف العناصر لجميع صفحات الموقع ولوحة التحكم.">
            <x-slot:actions>
                <form action="{{ route('admin.theme.reset') }}" method="POST" class="confirm-delete-form"
                    data-confirm-variant="warning"
                    data-confirm-title="استعادة إعدادات المظهر" data-item-name="الوضع الأصلي (Default)"
                    data-confirm-message="هل أنت متأكد من رغبتك في استعادة إعدادات المظهر الأصلية؟ سيتم إلغاء كافة التخصيصات الحالية وإعادة الألوان والخطوط للوضع الافتراضي."
                    data-confirm-text="نعم، استعادة الافتراضي">
                    @csrf
                    <x-admin.button variant="secondary" icon="refresh">استعادة الإعدادات الافتراضية</x-admin.button>
                </form>
            </x-slot:actions>
        </x-admin.page-header>

        <!-- Live Preview -->
        <x-admin.card :padding="false" class="shadow-2xl">
            <div class="p-6 sm:p-8 space-y-4">
                <div class="flex flex-wrap items-center justify-between gap-2 border-b border-slate-800 pb-3">
                    <span class="text-xs font-black text-amber-400 flex items-center gap-2">
                        <span class="w-2 h-2 rounded-full bg-amber-400 animate-pulse" aria-hidden="true"></span>
                        معاينة حية فورية للمظهر (تتغير مباشرة عند تحديد الخيارات أدناه)
                    </span>
                    <span class="text-xs text-slate-400 font-mono" x-text="colorName" aria-live="polite"></span>
                </div>

                <div class="theme-preview-mockup p-6 rounded-2xl bg-slate-950 border border-slate-800/80 space-y-6 transition-colors"
                    :class="mode === 'light' ? 'theme-preview-light' : ''"
                    :style="`font-family: '${font}', sans-serif; --preview-radius: ${radiusValue}`">
                    <div class="flex flex-wrap items-center justify-between gap-3">
                        <div class="flex items-center gap-3">
                            @if(!empty($previewLogo))
                                <div class="h-10 p-1 rounded-xl bg-slate-900 border border-slate-800 flex items-center justify-center shrink-0" data-preview-rounded>
                                    <img src="{{ $previewLogo }}" alt="شعار الموقع" class="max-h-full max-w-[120px] object-contain">
                                </div>
                            @else
                                <div class="w-10 h-10 rounded-xl flex items-center justify-center text-white shadow-lg" data-preview-rounded
                                    :style="`background-color: ${color}`">
                                    <x-admin.icon name="key" class="w-5 h-5" />
                                </div>
                            @endif
                            <div>
                                <span class="text-sm font-black text-white block">{{ $siteName }}</span>
                                <span class="text-xs font-bold block" :style="`color: ${color}`">قص وبرمجة الأقفال 24/7</span>
                            </div>
                        </div>

                        <div class="flex items-center gap-2">
                            <span class="px-3 py-1 rounded-full text-xs font-bold border"
                                :style="`background-color: rgba(${rgb}, 0.12); color: ${color}; border-color: rgba(${rgb}, 0.3)`">
                                طوارئ 24 ساعة
                            </span>
                            <span class="px-4 py-2 rounded-xl text-xs font-black text-white shadow-md" data-preview-rounded
                                :style="`background-color: ${color}`">
                                طلب الخدمة الآن
                            </span>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div class="p-4 rounded-xl bg-slate-900 border border-slate-800 space-y-2" data-preview-rounded>
                            <div class="flex items-center justify-between gap-2">
                                <span class="text-xs font-bold text-white">برمجة ريموت بصمة سيارة</span>
                                <span class="text-xs font-mono font-bold" :style="`color: ${color}`">ابتداءً من 180 ر.س</span>
                            </div>
                            <p class="text-xs text-slate-400">عينة توضيحية لخط الموقع: نستخدم أحدث أجهزة الليزر الرقمي لقص وبرمجة مفاتيح السيارات في موقعك.</p>
                        </div>

                        <div class="p-4 rounded-xl bg-slate-900 border border-slate-800 flex items-center justify-between" data-preview-rounded>
                            <div class="space-y-1">
                                <span class="text-xs font-bold text-white block">سرعة وصول الورشة المتنقلة</span>
                                <span class="text-xs text-slate-400 block">فنيين معتمدين على مدار الساعة</span>
                            </div>
                            <div class="w-10 h-10 rounded-xl flex items-center justify-center font-black" data-preview-rounded aria-hidden="true"
                                :style="`background-color: rgba(${rgb}, 0.15); color: ${color}`">⚡</div>
                        </div>
                    </div>
                </div>
            </div>
        </x-admin.card>

        <form action="{{ route('admin.theme.update') }}" method="POST" class="space-y-8" data-unsaved-warning>
            @csrf

            <!-- 1. Accent colour -->
            <x-admin.card title="1. نظام الألوان والسمة الرئيسية (Accent Color)" description="اختر إحدى اللوحات المعتمدة مسبقاً أو حدد لوناً حراً مخصصاً لموقعك">
                <fieldset>
                    <legend class="sr-only">لون الموقع</legend>
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                        @foreach($presets as $key => $preset)
                            <label class="relative cursor-pointer group">
                                <input type="radio" name="theme_preset" value="{{ $key }}" class="peer sr-only" x-model="preset"
                                    @checked(old('theme_preset', $current['theme_preset']) === $key)>
                                <div class="{{ $radioCard }} flex flex-col justify-between">
                                    <div>
                                        <div class="flex items-center justify-between mb-3">
                                            <div class="w-7 h-7 rounded-full shadow-md" style="background-color: {{ $preset['500'] }};"></div>
                                            <span class="w-5 h-5 rounded-full border-2 border-slate-700 flex items-center justify-center" aria-hidden="true">
                                                <span class="w-2.5 h-2.5 rounded-full bg-amber-400 hidden group-has-[:checked]:block"></span>
                                            </span>
                                        </div>
                                        <h4 class="text-sm font-bold text-white mb-1">{{ $preset['name'] }}</h4>
                                        <p class="text-xs text-slate-400 leading-relaxed">{{ $preset['description'] }}</p>
                                    </div>
                                    <div class="mt-4 pt-3 border-t border-slate-800/80 space-y-2">
                                        <div class="flex items-center justify-between text-xs font-mono text-slate-400">
                                            <span dir="ltr">{{ $preset['500'] }}</span>
                                            <span class="flex gap-1" aria-hidden="true">
                                                <span class="w-2.5 h-2.5 rounded-full" style="background-color: {{ $preset['400'] }};"></span>
                                                <span class="w-2.5 h-2.5 rounded-full" style="background-color: {{ $preset['500'] }};"></span>
                                                <span class="w-2.5 h-2.5 rounded-full" style="background-color: {{ $preset['600'] }};"></span>
                                            </span>
                                        </div>
                                        <div class="h-1.5 rounded-full w-full" aria-hidden="true"
                                            style="background: linear-gradient(90deg, {{ $preset['700'] }}, {{ $preset['500'] }}, {{ $preset['300'] }});"></div>
                                    </div>
                                </div>
                            </label>
                        @endforeach

                        <!-- Custom colour -->
                        <label class="relative cursor-pointer group">
                            <input type="radio" name="theme_preset" value="custom" class="peer sr-only" x-model="preset"
                                @checked(old('theme_preset', $current['theme_preset']) === 'custom')>
                            <div class="{{ $radioCard }} flex flex-col justify-between">
                                <div>
                                    <div class="flex items-center justify-between mb-3">
                                        <div class="w-7 h-7 rounded-full shadow-md" :style="`background-color: ${customColor}`"></div>
                                        <span class="w-5 h-5 rounded-full border-2 border-slate-700 flex items-center justify-center" aria-hidden="true">
                                            <span class="w-2.5 h-2.5 rounded-full bg-amber-400 hidden group-has-[:checked]:block"></span>
                                        </span>
                                    </div>
                                    <h4 class="text-sm font-bold text-white mb-1">تخصيص لون حر (Custom)</h4>
                                    <p class="text-xs text-slate-400 leading-relaxed">اختر أي لون دقيق يناسب هويتك البصرية من خلال منتقي الألوان.</p>
                                </div>

                                <div class="mt-4 pt-3 border-t border-slate-800/80 flex items-center gap-2">
                                    <input type="color" :value="customColor" x-on:input="setCustomColor($event.target.value)"
                                        aria-label="منتقي اللون المخصص" class="w-8 h-8 rounded-lg cursor-pointer bg-transparent border-0 p-0">
                                    <input type="text" name="theme_custom_color" dir="ltr" maxlength="7" aria-label="كود اللون المخصص (HEX)"
                                        value="{{ old('theme_custom_color', $current['theme_custom_color']) }}"
                                        x-on:input="setCustomColor($event.target.value)" :value="customColor"
                                        class="w-full bg-slate-900 border border-slate-700 rounded-lg px-2 py-1 text-xs text-white font-mono uppercase text-center focus:outline-none focus:border-amber-400">
                                </div>
                            </div>
                        </label>
                    </div>
                </fieldset>
                @error('theme_custom_color')
                    <p class="text-xs font-bold text-red-400">{{ $message }}</p>
                @enderror
            </x-admin.card>

            <!-- 2. Mode -->
            <x-admin.card title="2. نمط العرض (الوضع الليلي والنهاري)" description="حدد النمط الافتراضي الذي يظهر للزوار وتحكم في إمكانية تبديل الوضع">
                <fieldset>
                    <legend class="sr-only">نمط العرض الافتراضي</legend>
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                        @foreach($modeOptions as $value => [$emoji, $title, $text])
                            <label class="relative cursor-pointer group">
                                <input type="radio" name="theme_mode" value="{{ $value }}" class="peer sr-only theme-mode-radio" x-model="mode"
                                    @checked(old('theme_mode', $current['theme_mode']) === $value)>
                                <div class="{{ $radioCard }} p-5 flex flex-col items-center text-center gap-3">
                                    <span class="text-3xl" aria-hidden="true">{{ $emoji }}</span>
                                    <div>
                                        <span class="text-sm font-black text-white block">{{ $title }}</span>
                                        <span class="text-xs text-slate-400 mt-1 block">{{ $text }}</span>
                                    </div>
                                </div>
                            </label>
                        @endforeach
                    </div>
                </fieldset>

                <x-modern-switch name="theme_visitor_toggle" :checked="(bool) old('theme_visitor_toggle', $current['theme_visitor_toggle'])"
                    label="إتاحة زر تبديل الوضع (نهاري / ليلي) للزوار"
                    subtitle="إظهار أيقونة الشمس/القمر في شريط التنقل العلوي لتمكين العميل من اختيار الوضع المفضل لديه."
                    activeBadge="مفعل" inactiveBadge="معطل" />
            </x-admin.card>

            <!-- 3. Fonts -->
            <x-admin.card title="3. نوع الخط العربي (Arabic Typography)" description="اختر الخط العربي المناسب لهوية المركز من أشهر خطوط قوقل الحديثة">
                <fieldset>
                    <legend class="sr-only">خط الموقع</legend>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        @foreach($fonts as $fontKey => $font)
                            <label class="relative cursor-pointer group">
                                <input type="radio" name="theme_font" value="{{ $fontKey }}" class="peer sr-only theme-font-radio" x-model="font"
                                    @checked(old('theme_font', $current['theme_font']) === $fontKey)>
                                <div class="{{ $radioCard }} p-5 space-y-3">
                                    <div class="flex items-center justify-between">
                                        <span class="text-sm font-black text-white" style="font-family: '{{ $fontKey }}', sans-serif;">{{ $font['name'] }}</span>
                                        <span class="w-5 h-5 rounded-full border-2 border-slate-700 flex items-center justify-center" aria-hidden="true">
                                            <span class="w-2.5 h-2.5 rounded-full bg-amber-400 hidden group-has-[:checked]:block"></span>
                                        </span>
                                    </div>
                                    <p class="text-xs text-slate-400 leading-relaxed">{{ $font['description'] }}</p>
                                    <div class="p-3 rounded-xl bg-slate-900 border border-slate-800 text-xs text-amber-300/90 leading-relaxed"
                                        style="font-family: '{{ $fontKey }}', sans-serif;">{{ $font['sample'] }}</div>
                                </div>
                            </label>
                        @endforeach
                    </div>
                </fieldset>
            </x-admin.card>

            <!-- 4. Radius -->
            <x-admin.card title="4. نمط حواف البطاقات والأزرار (Corner Radius)" description="تحديد مدى انحناء الزوايا للأزرار وحاويات الخدمات والنماذج">
                <fieldset>
                    <legend class="sr-only">نمط الحواف</legend>
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                        @foreach($radiusOptions as $value => [$title, $size, $cardRadius, $sampleRadius, $sampleText])
                            <label class="relative cursor-pointer group">
                                <input type="radio" name="theme_radius" value="{{ $value }}" class="peer sr-only theme-radius-radio" x-model="radius"
                                    @checked(old('theme_radius', $current['theme_radius']) === $value)>
                                <div class="h-full p-4 {{ $cardRadius }} bg-slate-950 border-2 border-slate-800 peer-checked:border-amber-400 peer-checked:bg-slate-900 group-hover:border-slate-700 transition-colors text-center space-y-2">
                                    <span class="text-xs font-bold text-white block">{{ $title }}</span>
                                    <span class="text-xs text-slate-400 font-mono block" dir="ltr">Radius: {{ $size }}</span>
                                    <div class="w-full h-8 {{ $sampleRadius }} bg-slate-800 border border-slate-700 flex items-center justify-center text-xs text-slate-400">{{ $sampleText }}</div>
                                </div>
                            </label>
                        @endforeach
                    </div>
                </fieldset>
            </x-admin.card>

            <!-- 5. Display options -->
            <x-admin.card title="5. خيارات العرض والعناصر التفاعلية" description="تمكين أو تعطيل المكونات الجمالية وأزرار الطوارئ في الموقع">
                <div class="space-y-4">
                    <x-modern-switch name="show_emergency_ticker" :checked="(bool) $current['show_emergency_ticker']"
                        label="إظهار شريط الطوارئ المتحرك 24/7 أعلى الموقع"
                        subtitle="شريط لافت بأعلى الشاشة يوضح خدمة الطوارئ السريعة مع رقم الاتصال المباشر."
                        activeBadge="مفعل" inactiveBadge="معطل" />

                    <x-modern-switch name="show_header_contact_buttons" :checked="(bool) $current['show_header_contact_buttons']"
                        label="إظهار أزرار الاتصال السريع في هيدر الموقع (WhatsApp & Phone)"
                        subtitle="إظهار أو إخفاء أزرار الواتساب والاتصال الهاتفي المباشر في شريط التنقل العلوي."
                        activeBadge="مفعل" inactiveBadge="معطل" />

                    <x-modern-switch name="show_floating_buttons" :checked="(bool) $current['show_floating_buttons']"
                        label="إظهار أزرار الاتصال السريع العائمة أسفل الشاشة (WhatsApp & Phone)"
                        subtitle="أزرار ثابتة أسفل الشاشة تتيح للعميل محادثة واتساب فورية أو الاتصال برقم الطوارئ بنقرة واحدة."
                        activeBadge="مفعل" inactiveBadge="معطل" />

                    <x-modern-switch name="show_home_articles" :checked="(bool) $current['show_home_articles']"
                        label="إظهار قسم المدونة وأحدث المقالات في الصفحة الرئيسية"
                        subtitle="عرض أحدث 3 مقالات ونصائح لتعزيز محركات البحث والثقة."
                        activeBadge="مفعل" inactiveBadge="معطل" />

                    <fieldset class="p-4 sm:p-5 rounded-2xl bg-slate-950 border border-slate-800 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                        <div class="space-y-1">
                            <legend class="text-xs sm:text-sm font-bold text-white">نمط شريط التنقل (الهيدر)</legend>
                            <span class="text-xs text-slate-400 block">هل يلتصق الهيدر بأعلى الشاشة عند التمرير لأسفل (Sticky) أم يبقى في أعلى الصفحة فقط؟</span>
                        </div>
                        <div class="header-style-segmented inline-flex p-1 bg-slate-900 border border-slate-800 rounded-xl shrink-0 gap-1.5 self-start sm:self-auto">
                            @foreach(['sticky' => 'ثابت (Sticky)', 'static' => 'عادي (Static)'] as $value => $label)
                                <label class="cursor-pointer relative">
                                    <input type="radio" name="header_style" value="{{ $value }}" class="sr-only" @checked($current['header_style'] === $value)>
                                    <span class="px-3.5 py-1.5 rounded-lg text-xs font-bold text-slate-400 flex items-center gap-1.5 transition-all">{{ $label }}</span>
                                </label>
                            @endforeach
                        </div>
                    </fieldset>
                </div>
            </x-admin.card>

            <div class="flex flex-col-reverse sm:flex-row items-center justify-between gap-4 pt-4">
                <a href="{{ route('home') }}" target="_blank" rel="noopener"
                    class="text-xs font-bold text-slate-400 hover:text-white transition-colors inline-flex items-center gap-1.5">
                    <x-admin.icon name="external" class="w-3.5 h-3.5" />
                    معاينة الموقع الخارجي في تبويب جديد
                </a>
                <x-admin.button icon="check" loading-text="جاري التطبيق..." class="w-full sm:w-auto">حفظ وتطبيق المظهر الآن</x-admin.button>
            </div>
        </form>

    </div>

@endsection
