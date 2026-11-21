@props(['active' => false])

@php
    $s = fn (string $key, $default = null) => \App\Models\Setting::get($key, $default);
    $map = [
        'latitude' => (string) old('map_latitude', $s('map_latitude', '21.543333')),
        'longitude' => (string) old('map_longitude', $s('map_longitude', '39.172778')),
        'embed' => (string) old('google_map_embed', $s('google_map_embed')),
        'directions' => (string) old('map_directions_url', $s('map_directions_url')),
    ];
@endphp

<x-admin.settings.panel tab="location" :active="$active">
    <x-admin.card title="العنوان وموقع خريطة قوقل والاتجاهات" description="دعم الإحداثيات الدقيقة والرابط المباشر وتضمين الخريطة">
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
            <x-admin.form.input name="address" label="العنوان التفصيلي للمحل أو المعرض" :value="$s('address')"
                placeholder="مثال: جدة - طريق الملك عبد العزيز - حي الشاطئ" />
            <x-admin.form.input name="working_hours" label="ساعات الدوام والعمل" :value="$s('working_hours')"
                placeholder="خدمة الطوارئ: 24/7 | المعرض: 8 ص - 11 م" />
        </div>

        <div x-data="mapTools({{ \Illuminate\Support\Js::from($map) }})" class="space-y-6">
            <div class="p-5 rounded-2xl bg-slate-950 border border-blue-500/20 space-y-4">
                <h4 class="text-xs font-bold text-blue-300">إعدادات زر الملاحة والاتجاهات (Google Maps Directions)</h4>

                <x-admin.form.input type="url" name="map_directions_url" label="رابط الملاحة المباشر لخرائط Google (اختياري)" dir="ltr"
                    class="font-mono" x-model="directions" placeholder="https://maps.app.goo.gl/..."
                    hint="إذا تُرك فارغاً، يولّد النظام رابط ملاحة دقيقاً من خطوط الطول والعرض أدناه." />

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <x-admin.form.input name="map_latitude" label="خط العرض (Latitude)" dir="ltr" inputmode="decimal" class="font-mono"
                        x-model="latitude" placeholder="مثال: 21.543333" />
                    <x-admin.form.input name="map_longitude" label="خط الطول (Longitude)" dir="ltr" inputmode="decimal" class="font-mono"
                        x-model="longitude" placeholder="مثال: 39.172778" />
                </div>

                <div class="flex flex-wrap items-center gap-2 pt-2 border-t border-slate-800/80">
                    <x-admin.button type="button" size="sm" variant="secondary" icon="search" x-on:click="extractFromEmbed()">
                        استخراج الإحداثيات من رابط التضمين
                    </x-admin.button>
                    <x-admin.button type="button" size="sm" variant="secondary" icon="refresh" x-on:click="generateDirections()">
                        توليد رابط الاتجاهات من الإحداثيات
                    </x-admin.button>
                    <a x-show="previewUrl" :href="previewUrl" target="_blank" rel="noopener"
                        class="ms-auto inline-flex items-center gap-1.5 text-xs font-bold px-3 py-1.5 rounded-lg bg-emerald-500/10 hover:bg-emerald-500/20 text-emerald-400 border border-emerald-500/30 transition-colors">
                        <x-admin.icon name="external" class="w-3.5 h-3.5" />
                        معاينة فتح الخريطة والاتجاهات
                    </a>
                </div>
            </div>

            <x-admin.form.textarea name="google_map_embed" label="رابط تضمين خريطة قوقل (Google Maps Embed URL)" rows="3" dir="ltr"
                class="font-mono text-xs" x-model="embed"
                hint="انسخ رابط src من كود التضمين في قوقل ماب وضعه هنا، أو دعه فارغاً ليُعرض تلقائياً من الإحداثيات." />
        </div>
    </x-admin.card>

    <x-admin.settings.save-bar note="تحديث فوري لعنوان المعرض وموقع الخريطة ورابط الاتجاهات." label="حفظ بيانات العنوان والخريطة" />
</x-admin.settings.panel>
