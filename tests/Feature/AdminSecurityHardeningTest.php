<?php

namespace Tests\Feature;

use App\Http\Controllers\Admin\AuthController;
use App\Models\ContactMessage;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminSecurityHardeningTest extends TestCase
{
    use RefreshDatabase;

    public function test_legacy_public_maintenance_routes_are_gone(): void
    {
        $this->get('/migrate')->assertNotFound();
        $this->get('/artisan/about')->assertNotFound();
        $this->get('/artisan/config:show')->assertNotFound();
    }

    public function test_guests_and_managers_cannot_access_system_maintenance(): void
    {
        $this->get(route('admin.system.index'))->assertRedirect(route('admin.login'));
        $this->post(route('admin.system.run', 'optimize-clear'))->assertRedirect(route('admin.login'));

        $manager = User::factory()->create(['role' => 'manager', 'is_active' => true]);

        $this->actingAs($manager)->get(route('admin.system.index'))->assertForbidden();
        $this->actingAs($manager)->post(route('admin.system.run', 'optimize-clear'))->assertForbidden();
    }

    public function test_admin_can_run_only_allow_listed_commands(): void
    {
        $admin = User::factory()->create(['role' => 'admin', 'is_active' => true]);

        $this->actingAs($admin)->get(route('admin.system.index'))
            ->assertOk()
            ->assertSee('مسح الذاكرة المؤقتة');

        Artisan::shouldReceive('call')->once()->with('optimize:clear', []);
        Artisan::shouldReceive('output')->once()->andReturn('Cleared.');

        $this->actingAs($admin)->post(route('admin.system.run', 'optimize-clear'))
            ->assertRedirect(route('admin.system.index'))
            ->assertSessionHas('command_output', 'Cleared.');
    }

    public function test_unknown_or_dangerous_commands_are_rejected(): void
    {
        $admin = User::factory()->create(['role' => 'admin', 'is_active' => true]);

        foreach (['migrate:rollback', 'db:seed', 'config:show', 'about'] as $command) {
            $this->actingAs($admin)->post(route('admin.system.run', $command))->assertNotFound();
        }
    }

    public function test_login_page_does_not_expose_credentials(): void
    {
        $this->get(route('admin.login'))
            ->assertOk()
            ->assertDontSee('password123')
            ->assertDontSee('admin@keyshop.com')
            ->assertDontSee('manager@keyshop.com');
    }

    public function test_login_is_locked_after_too_many_failed_attempts(): void
    {
        User::factory()->create([
            'email' => 'owner@example.com',
            'password' => Hash::make('correct-password'),
            'role' => 'admin',
            'is_active' => true,
        ]);

        for ($attempt = 0; $attempt < AuthController::MAX_LOGIN_ATTEMPTS; $attempt++) {
            $this->post(route('admin.login.submit'), [
                'email' => 'owner@example.com',
                'password' => 'wrong-password',
            ])->assertSessionHasErrors('email');
        }

        // Even the correct password is refused while locked out.
        $this->post(route('admin.login.submit'), [
            'email' => 'owner@example.com',
            'password' => 'correct-password',
        ])->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_contact_honeypot_silently_drops_spam(): void
    {
        $this->post(route('contact.store'), [
            'name' => 'Spam Bot',
            'phone' => '0500000000',
            'message' => 'Buy now',
            'website' => 'https://spam.example',
        ])->assertRedirect();

        $this->assertDatabaseCount('contact_messages', 0);
    }

    public function test_contact_json_response_does_not_echo_saved_record(): void
    {
        $this->postJson(route('contact.store'), [
            'name' => 'عميل',
            'phone' => '0500000000',
            'message' => 'أحتاج نسخ مفتاح',
        ])->assertOk()
            ->assertJsonMissingPath('data')
            ->assertJsonPath('success', true);

        $this->assertSame(1, ContactMessage::count());
    }

    public function test_contact_form_is_rate_limited(): void
    {
        $payload = ['name' => 'عميل', 'phone' => '0500000000', 'message' => 'طلب'];

        for ($i = 0; $i < 5; $i++) {
            $this->post(route('contact.store'), $payload)->assertRedirect();
        }

        $this->post(route('contact.store'), $payload)->assertTooManyRequests();
    }

    public function test_svg_favicon_upload_is_rejected(): void
    {
        Storage::fake('public');
        $admin = User::factory()->create(['role' => 'admin', 'is_active' => true]);

        $svg = UploadedFile::fake()->createWithContent(
            'evil.svg',
            '<svg xmlns="http://www.w3.org/2000/svg"><script>alert(1)</script></svg>'
        );

        $this->actingAs($admin)->post(route('admin.settings.update-tab', ['tab' => 'branding']), [
            'site_name' => 'مفتاح الإبداع',
            'city_name' => 'جدة',
            'site_favicon_file' => $svg,
        ])->assertSessionHasErrors('site_favicon_file');
    }

    public function test_unvalidated_settings_catch_all_route_is_removed(): void
    {
        $admin = User::factory()->create(['role' => 'admin', 'is_active' => true]);

        $this->actingAs($admin)->post('/admin/settings', ['theme_primary' => 'x'])
            ->assertStatus(405);
    }
}
