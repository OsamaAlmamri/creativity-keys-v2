<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use RuntimeException;
use Tests\TestCase;

class InitialAdminUserMigrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_creates_an_active_admin_on_an_empty_database(): void
    {
        config(['app.admin_seed_password' => 'secret-pass', 'app.admin_seed_email' => 'owner@example.com']);

        $this->migration()->up();

        $admin = User::sole();
        $this->assertSame('owner@example.com', $admin->email);
        $this->assertTrue($admin->isAdmin());
        $this->assertTrue($admin->is_active);
        $this->assertTrue(Hash::check('secret-pass', $admin->password));
    }

    public function test_it_leaves_existing_users_alone(): void
    {
        config(['app.admin_seed_password' => 'secret-pass']);
        $existing = User::factory()->create(['role' => 'manager']);

        $this->migration()->up();

        $this->assertSame([$existing->id], User::pluck('id')->all());
    }

    public function test_it_skips_without_a_password_outside_production(): void
    {
        $this->migration()->up();

        $this->assertSame(0, User::count());
    }

    public function test_it_fails_without_a_password_in_production(): void
    {
        $this->app->detectEnvironment(fn () => 'production');

        $this->expectException(RuntimeException::class);

        $this->migration()->up();
    }

    private function migration(): Migration
    {
        return require database_path('migrations/2026_11_27_002046_create_initial_admin_user.php');
    }
}
