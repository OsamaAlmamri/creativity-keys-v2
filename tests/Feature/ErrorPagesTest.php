<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ErrorPagesTest extends TestCase
{
    use RefreshDatabase;

    public function test_missing_pages_get_a_branded_arabic_404(): void
    {
        $this->get('/no-such-page-here')
            ->assertNotFound()
            ->assertSee('dir="rtl"', false)
            ->assertSee('لم نجد هذه الصفحة')
            ->assertSee('href="'.url('/services').'"', false)
            ->assertSee('tel:+966', false)
            ->assertSee('<meta name="robots" content="noindex">', false);
    }

    public function test_too_many_contact_requests_get_an_arabic_429(): void
    {
        for ($i = 0; $i < 6; $i++) {
            $response = $this->post(route('contact.store'), ['website' => 'bot']);
        }

        $response->assertStatus(429)->assertSee('طلبات كثيرة خلال وقت قصير');
    }

    public function test_server_error_page_renders_in_arabic(): void
    {
        $html = view('errors.500')->render();

        $this->assertStringContainsString('حدث خطأ غير متوقع', $html);
        $this->assertStringContainsString('lang="ar"', $html);
    }
}
