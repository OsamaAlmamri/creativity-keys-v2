<?php

namespace Tests\Feature;

use App\Models\ServiceCategory;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Pages that combine an inline "add" form with an "edit" modal validate the
 * edit form into the `edit` error bag, so old input and errors stay with the
 * form that was submitted.
 */
class AdminFormStateTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::factory()->create(['role' => 'admin', 'is_active' => true]);
    }

    public function test_failed_category_edit_reopens_modal_without_leaking_into_add_form(): void
    {
        $category = ServiceCategory::factory()->create(['name' => 'صنف أصلي']);

        $page = $this->actingAs($this->admin)
            ->from(route('admin.service-categories.index'))
            ->followingRedirects()
            ->put(route('admin.service-categories.update', $category), [
                '_bag' => 'edit',
                '_edit_id' => $category->id,
                'name' => '',
                'description' => 'وصف تم إدخاله في نافذة التعديل',
            ]);

        $page->assertOk()
            // The edit modal opens on load, pointing at the right category.
            ->assertSee('openOnLoad: true', false)
            ->assertSee(route('admin.service-categories.update', $category), false)
            // Its field shows the error from the edit bag...
            ->assertSee('id="edit-field-name-error"', false)
            ->assertSee('اسم صنف الخدمة مطلوب')
            // ...while the add form neither shows that error nor reuses the edit input.
            ->assertDontSee('id="field-name-error"', false);

        // The add form's description input (no bag prefix) must not carry the edit input...
        $html = $page->getContent();
        $addDescription = substr($html, strpos($html, 'id="field-description"'));
        $this->assertStringNotContainsString('وصف تم إدخاله', strstr($addDescription, '>', true));

        // ...while the edit modal's input keeps it.
        $editDescription = substr($html, strpos($html, 'id="edit-field-description"'));
        $this->assertStringContainsString('وصف تم إدخاله في نافذة التعديل', strstr($editDescription, '>', true));
    }

    public function test_failed_user_creation_reopens_create_modal(): void
    {
        $page = $this->actingAs($this->admin)
            ->from(route('admin.users.index'))
            ->followingRedirects()
            ->post(route('admin.users.store'), [
                '_bag' => 'create',
                'name' => 'مشرف جديد',
                'email' => $this->admin->email, // duplicate
                'role' => 'manager',
                'password' => 'password123',
                'password_confirmation' => 'password123',
            ]);

        $page->assertOk()
            ->assertSee("name: 'create-user', openOnLoad: true", false)
            ->assertSee('id="create-field-email-error"', false)
            ->assertSee('هذا البريد الإلكتروني مسجل مسبقاً لمستخدم آخر');
    }

    public function test_admin_can_save_own_account_from_edit_modal(): void
    {
        // The modal disables role/active for your own account and posts a hidden role=admin instead.
        $this->actingAs($this->admin)->put(route('admin.users.update', $this->admin), [
            '_bag' => 'edit',
            '_edit_id' => $this->admin->id,
            'name' => 'اسم جديد للمدير',
            'email' => $this->admin->email,
            'role' => 'admin',
        ])->assertSessionHasNoErrors()->assertRedirect(route('admin.users.index'));

        $this->admin->refresh();
        $this->assertSame('اسم جديد للمدير', $this->admin->name);
        $this->assertTrue($this->admin->is_active);
        $this->assertSame('admin', $this->admin->role);
    }

    public function test_user_creation_requires_matching_password_confirmation(): void
    {
        $this->actingAs($this->admin)->post(route('admin.users.store'), [
            '_bag' => 'create',
            'name' => 'مشرف',
            'email' => 'new-manager@example.com',
            'role' => 'manager',
            'password' => 'password123',
            'password_confirmation' => 'different123',
        ])->assertSessionHasErrorsIn('create', 'password');

        $this->assertDatabaseMissing('users', ['email' => 'new-manager@example.com']);
    }
}
