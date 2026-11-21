<?php

namespace Tests\Feature;

use App\Models\Setting;
use App\Support\SiteInfo;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class SiteInfoTest extends TestCase
{
    use RefreshDatabase;

    /**
     * @return array<string, array{string, string}>
     */
    public static function numbers(): array
    {
        return [
            'local' => ['0551234567', '966551234567'],
            'spaced local' => ['055 123 4567', '966551234567'],
            'plus prefix' => ['+966551234567', '966551234567'],
            'double zero prefix' => ['00966551234567', '966551234567'],
            'nine digits' => ['551234567', '966551234567'],
            'already international' => ['966551234567', '966551234567'],
        ];
    }

    #[DataProvider('numbers')]
    public function test_numbers_are_normalised_to_international_digits(string $input, string $expected): void
    {
        $this->assertSame($expected, SiteInfo::internationalDigits($input));
    }

    public function test_links_use_the_configured_numbers(): void
    {
        Setting::set('emergency_phone', '0551234567');
        Setting::set('whatsapp', '+966 50 000 0000');

        $site = new SiteInfo;

        $this->assertSame('tel:+966551234567', $site->telUrl());
        $this->assertSame('+966551234567', $site->phoneE164());
        $this->assertSame('https://wa.me/966500000000?text=%D9%85%D8%B1%D8%AD%D8%A8%D8%A7', $site->whatsappUrl('مرحبا'));
    }

    public function test_blank_settings_fall_back_to_one_default(): void
    {
        Setting::set('emergency_phone', '');
        Setting::set('whatsapp', '');
        Setting::set('arrival_time', '');

        $site = new SiteInfo;

        $this->assertSame(SiteInfo::DEFAULT_PHONE, $site->phone());
        $this->assertSame('https://wa.me/966568191921', $site->whatsappUrl());
        $this->assertSame(SiteInfo::DEFAULT_ARRIVAL_TIME, $site->arrivalTime());
    }

    public function test_cached_settings_refresh_after_any_write(): void
    {
        Setting::set('site_name', 'قديم');
        $this->assertSame('قديم', Setting::allCached()['site_name']);

        Setting::where('key', 'site_name')->first()->update(['value' => 'جديد']);

        $this->assertSame('جديد', Setting::allCached()['site_name']);
        $this->assertSame('جديد', Setting::get('site_name'));
    }
}
