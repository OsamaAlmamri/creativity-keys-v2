<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AdminProfileTest extends TestCase
{
    use RefreshDatabase;

    public function test_any_staff_member_can_update_their_own_details(): void
    {
        $manager = User::factory()->create(['role' => 'manager', 'is_active' => true]);

        $this->actingAs($manager)->get(route('admin.profile.edit'))->assertOk()->assertSee($manager->email);

        $this->actingAs($manager)->put(route('admin.profile.update'), [
            'name' => 'اسم جديد',
            'email' => 'new-email@example.com',
            'phone' => '0500000000',
            'role' => 'admin', // must be ignored
        ])->assertRedirect(route('admin.profile.edit'));

        $manager->refresh();
        $this->assertSame('اسم جديد', $manager->name);
        $this->assertSame('new-email@example.com', $manager->email);
        $this->assertSame('manager', $manager->role);
    }

    public function test_password_change_requires_the_current_password(): void
    {
        $user = User::factory()->create(['role' => 'manager', 'is_active' => true, 'password' => Hash::make('old-password')]);

        $this->actingAs($user)->put(route('admin.profile.password'), [
            'current_password' => 'wrong-password',
            'password' => 'brand-new-pass',
            'password_confirmation' => 'brand-new-pass',
        ])->assertSessionHasErrorsIn('password', 'current_password');

        $this->actingAs($user)->put(route('admin.profile.password'), [
            'current_password' => 'old-password',
            'password' => 'brand-new-pass',
            'password_confirmation' => 'brand-new-pass',
        ])->assertSessionHasNoErrors()->assertRedirect(route('admin.profile.edit'));

        $this->assertTrue(Hash::check('brand-new-pass', $user->fresh()->password));
    }

    public function test_email_must_stay_unique(): void
    {
        $other = User::factory()->create();
        $user = User::factory()->create(['role' => 'manager', 'is_active' => true]);

        $this->actingAs($user)->put(route('admin.profile.update'), ['name' => 'x', 'email' => $other->email])
            ->assertSessionHasErrorsIn('profile', 'email');
    }
}
