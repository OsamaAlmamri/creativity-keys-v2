<?php

namespace Tests\Feature;

use App\Models\ContactMessage;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AdminAuthAndDashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_to_login(): void
    {
        $response = $this->get(route('admin.dashboard'));
        $response->assertRedirect(route('admin.login'));
    }

    public function test_admin_can_login_with_correct_credentials(): void
    {
        $user = User::factory()->create([
            'email' => 'admin@keyshop.com',
            'password' => Hash::make('password123'),
            'role' => 'admin',
            'is_active' => true,
        ]);

        $response = $this->post(route('admin.login.submit'), [
            'email' => 'admin@keyshop.com',
            'password' => 'password123',
        ]);

        $response->assertRedirect(route('admin.dashboard'));
        $this->assertAuthenticatedAs($user);
    }

    public function test_inactive_user_cannot_login(): void
    {
        User::factory()->create([
            'email' => 'inactive@keyshop.com',
            'password' => Hash::make('password123'),
            'role' => 'manager',
            'is_active' => false,
        ]);

        $response = $this->post(route('admin.login.submit'), [
            'email' => 'inactive@keyshop.com',
            'password' => 'password123',
        ]);

        $response->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_admin_can_access_dashboard_and_users_management(): void
    {
        $admin = User::factory()->create([
            'role' => 'admin',
            'is_active' => true,
        ]);

        $response = $this->actingAs($admin)->get(route('admin.dashboard'));
        $response->assertStatus(200);
        $response->assertSee('نظرة عامة');

        $usersResponse = $this->actingAs($admin)->get(route('admin.users.index'));
        $usersResponse->assertStatus(200);
        $usersResponse->assertSee('إدارة المستخدمين وصلاحيات لوحة التحكم');
    }

    public function test_manager_cannot_access_users_management(): void
    {
        $manager = User::factory()->create([
            'role' => 'manager',
            'is_active' => true,
        ]);

        $response = $this->actingAs($manager)->get(route('admin.users.index'));
        $response->assertStatus(403);
    }

    public function test_admin_layout_has_well_formed_header_sidebar_and_breadcrumbs(): void
    {
        $admin = User::factory()->create([
            'role' => 'admin',
            'is_active' => true,
        ]);

        $response = $this->actingAs($admin)->get(route('admin.dashboard'));
        $response->assertStatus(200);

        // Sidebar & drawer
        $response->assertSee('id="admin-sidebar"', false);
        $response->assertSee('id="mobile-sidebar"', false);

        // Header and breadcrumb structure
        $response->assertSee('admin-header', false);
        $response->assertSee('admin-breadcrumb', false);
        $response->assertSee('$store.sidebar.toggle()', false);
        $response->assertSee('aria-controls="mobile-sidebar admin-sidebar"', false);
        $response->assertSee('aria-current="page"', false);
        $response->assertDontSee('طوارئ 24/7 نشط', false);

        // The shell is built on design tokens (light mode via admin.css), and the
        // public header light-mode rules no longer reach the admin header.
        $response->assertSee('bg-surface/80', false);
        $response->assertSee('html.theme-light header:not(.admin-header) nav a', false);
        $response->assertSee('admin-aside', false);

        // Global confirmation dialog and toast stack are included
        $response->assertSee('x-data="confirmDialog"', false);
        $response->assertSee('role="alertdialog"', false);
        $response->assertSee('$store.toasts.items', false);
    }

    public function test_top_bar_shows_unread_requests_and_account_menu(): void
    {
        $admin = User::factory()->create(['role' => 'admin', 'is_active' => true, 'email' => 'owner@example.com']);
        ContactMessage::factory()->create(['name' => 'عميل ينتظر الرد', 'is_read' => false, 'is_emergency' => true]);

        $this->actingAs($admin)->get(route('admin.messages.index'))
            ->assertOk()
            ->assertSee('الطلبات غير المقروءة (1)')
            ->assertSee('عميل ينتظر الرد')
            ->assertSee('owner@example.com')
            ->assertSee(route('admin.profile.edit'), false)
            ->assertSee('إضافة سريعة');
    }
}
