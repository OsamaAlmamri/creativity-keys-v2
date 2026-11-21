<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class Setting extends Model
{
    protected $fillable = [
        'key',
        'value',
        'group',
        'label',
        'type',
    ];

    protected static function booted(): void
    {
        // Any write (not only Setting::set) invalidates both the per-key and the all-settings cache.
        $forget = function (Setting $setting): void {
            Cache::forget(static::cacheKey($setting->key));
            Cache::forget(self::ALL_CACHE_KEY);
        };

        static::saved($forget);
        static::deleted($forget);
    }

    public static function get(string $key, mixed $default = null): mixed
    {
        // نخزّن حالة وجود المفتاح مع قيمته، ولا نخزّن القيمة الافتراضية أبداً؛
        // وإلا فإن أول قيمة افتراضية تُطلب تُثبَّت للأبد لكل المستدعين اللاحقين.
        $cached = Cache::rememberForever(static::cacheKey($key), function () use ($key) {
            $setting = static::where('key', $key)->first();

            return ['exists' => $setting !== null, 'value' => $setting?->value];
        });

        return $cached['exists'] ? $cached['value'] : $default;
    }

    public static function cacheKey(string $key): string
    {
        return "setting:v2:{$key}";
    }

    public const ALL_CACHE_KEY = 'setting:v2:__all';

    /**
     * Every setting as key => value, cached until a setting changes.
     *
     * @return array<string, mixed>
     */
    public static function allCached(): array
    {
        return Cache::rememberForever(self::ALL_CACHE_KEY, fn () => static::pluck('value', 'key')->all());
    }

    public static function set(string $key, mixed $value, string $group = 'general', ?string $label = null, string $type = 'text'): self
    {
        Cache::forget(static::cacheKey($key));
        Cache::forget(self::ALL_CACHE_KEY);

        $setting = static::where('key', $key)->first();
        $old = $setting?->value;

        if ((string) $old !== (string) $value) {
            ActivityLog::record('settings.updated', null, $label ?? $setting?->label ?? $key, [
                $key => ['old' => $old, 'new' => is_scalar($value) || $value === null ? $value : json_encode($value)],
            ]);
        }

        if ($setting) {
            $setting->update(['value' => $value]);

            return $setting;
        }

        return static::create([
            'key' => $key,
            'value' => $value,
            'group' => $group,
            'label' => $label ?? $key,
            'type' => $type,
        ]);
    }

    /**
     * Valid addresses from the notify_email setting (comma or newline separated).
     *
     * @return list<string>
     */
    public static function notificationEmails(): array
    {
        return collect(preg_split('/[\s,;]+/', (string) static::get('notify_email', '')))
            ->filter(fn (string $email) => filter_var($email, FILTER_VALIDATE_EMAIL))
            ->unique()
            ->values()
            ->all();
    }

    /**
     * Get the dynamic directions link for Google Maps.
     */
    public static function getDirectionsUrl(): string
    {
        $directUrl = static::get('map_directions_url');
        if (! empty($directUrl)) {
            return $directUrl;
        }

        $lat = trim((string) static::get('map_latitude'));
        $lng = trim((string) static::get('map_longitude'));
        if (! empty($lat) && ! empty($lng)) {
            return "https://www.google.com/maps/dir/?api=1&destination={$lat},{$lng}";
        }

        $embed = (string) static::get('google_map_embed');
        if (! empty($embed) && preg_match('/!2d([0-9\.\-]+)!3d([0-9\.\-]+)/', $embed, $matches)) {
            $extractedLng = $matches[1];
            $extractedLat = $matches[2];

            return "https://www.google.com/maps/dir/?api=1&destination={$extractedLat},{$extractedLng}";
        }

        $address = (string) static::get('address');
        if (! empty($address)) {
            return 'https://www.google.com/maps/search/?api=1&query='.urlencode($address);
        }

        $city = (string) static::get('city_name', 'جدة');

        return 'https://www.google.com/maps/search/?api=1&query='.urlencode($city.' مفاتيح');
    }

    /**
     * Get the embedded map iframe source.
     */
    public static function getMapEmbedUrl(): string
    {
        $embed = (string) static::get('google_map_embed');
        if (! empty($embed)) {
            return $embed;
        }

        $lat = trim((string) static::get('map_latitude'));
        $lng = trim((string) static::get('map_longitude'));
        if (! empty($lat) && ! empty($lng)) {
            return "https://maps.google.com/maps?q={$lat},{$lng}&hl=ar&z=15&output=embed";
        }

        $city = (string) static::get('city_name', 'جدة');

        return 'https://maps.google.com/maps?q='.urlencode($city).'&hl=ar&z=14&output=embed';
    }
}
