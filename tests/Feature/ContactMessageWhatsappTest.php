<?php

namespace Tests\Feature;

use App\Models\ContactMessage;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class ContactMessageWhatsappTest extends TestCase
{
    use RefreshDatabase;

    /**
     * @return array<string, array{string, string}>
     */
    public static function phoneNumbers(): array
    {
        return [
            'local with zero' => ['0551234567', '966551234567'],
            'local without zero' => ['551234567', '966551234567'],
            'international plus' => ['+966 55 123 4567', '966551234567'],
            'international 00' => ['00966551234567', '966551234567'],
            'already international' => ['966551234567', '966551234567'],
        ];
    }

    #[DataProvider('phoneNumbers')]
    public function test_whatsapp_url_normalises_saudi_numbers(string $phone, string $expected): void
    {
        $message = ContactMessage::factory()->make(['phone' => $phone, 'name' => 'أحمد']);

        $this->assertStringStartsWith("https://wa.me/{$expected}?text=", $message->whatsappUrl());
    }

    public function test_whatsapp_url_includes_encoded_greeting(): void
    {
        $message = ContactMessage::factory()->make(['phone' => '0551234567', 'name' => 'أحمد']);

        $this->assertStringEndsWith('?text='.rawurlencode('مرحباً'), $message->whatsappUrl('مرحباً'));
        $this->assertStringContainsString(rawurlencode('أحمد'), $message->whatsappUrl());
    }
}
