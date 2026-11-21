<?php

namespace App\Support;

use App\Models\Setting;

/**
 * Business details shown across the public site (shared with every view as $site).
 *
 * One place for the phone/WhatsApp numbers and their fallbacks, so links built
 * on different pages always agree and always use a dialable international form.
 */
class SiteInfo
{
    public const DEFAULT_PHONE = '0568191921';

    public const DEFAULT_ARRIVAL_TIME = '15 - 25 دقيقة';

    public const DEFAULT_WORKING_HOURS = 'يومياً من 9:00 صباحاً حتى 11:00 مساءً | خدمة طوارئ متنقلة على مدار 24 ساعة';

    public function name(): string
    {
        return $this->setting('site_name', 'مفتاح الإبداع');
    }

    public function city(): string
    {
        return $this->setting('city_name', 'جدة');
    }

    public function arrivalTime(): string
    {
        return $this->setting('arrival_time', self::DEFAULT_ARRIVAL_TIME);
    }

    public function workingHours(): string
    {
        return $this->setting('working_hours', self::DEFAULT_WORKING_HOURS);
    }

    /** The number visitors should call, as entered in settings (local format). */
    public function phone(): string
    {
        return $this->setting('emergency_phone', $this->setting('phone', self::DEFAULT_PHONE));
    }

    /** The main shop line (falls back to the emergency number). */
    public function mainPhone(): string
    {
        return $this->setting('phone', $this->phone());
    }

    public function telUrl(?string $number = null): string
    {
        return 'tel:+'.self::internationalDigits($number ?? $this->phone());
    }

    /** E.164 form for structured data, e.g. +966568191921. */
    public function phoneE164(): string
    {
        return '+'.self::internationalDigits($this->phone());
    }

    public function whatsappUrl(?string $text = null): string
    {
        $digits = self::internationalDigits($this->setting('whatsapp', $this->phone()));

        return 'https://wa.me/'.$digits.($text !== null && $text !== '' ? '?text='.rawurlencode($text) : '');
    }

    /**
     * Digits in international form, assuming Saudi numbers:
     * "055 123 4567", "+966551234567", "00966551234567" and "551234567" all become 966551234567.
     */
    public static function internationalDigits(string $number): string
    {
        $digits = preg_replace('/^00/', '', preg_replace('/\D/', '', $number));

        if (str_starts_with($digits, '0')) {
            return '966'.substr($digits, 1);
        }

        if (strlen($digits) === 9 && str_starts_with($digits, '5')) {
            return '966'.$digits;
        }

        return $digits;
    }

    private function setting(string $key, string $default): string
    {
        $value = trim((string) Setting::get($key, ''));

        return $value !== '' ? $value : $default;
    }
}
