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
}
