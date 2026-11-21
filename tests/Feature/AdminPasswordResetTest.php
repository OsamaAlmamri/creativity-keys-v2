<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class AdminPasswordResetTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_page_links_to_password_reset(): void
    {
        $this->get(route('admin.login'))->assertSee(route('admin.password.request'), false);
        $this->get(route('admin.password.request'))->assertOk()->assertSee('إرسال رابط الاستعادة');
    }

    public function test_full_reset_flow_for_an_active_user(): void
    {
        Notification::fake();
        $user = User::factory()->create(['is_active' => true, 'password' => Hash::make('old-password')]);

        $this->post(route('admin.password.email'), ['email' => $user->email])
            ->assertSessionHas('info', __('passwords.sent'));

        $token = null;
        Notification::assertSentTo($user, ResetPassword::class, function (ResetPassword $notification) use ($user, &$token) {
            $token = $notification->token;

            return str_contains($notification->toMail($user)->actionUrl, '/admin/reset-password/');
        });

        $this->get(route('admin.password.reset', ['token' => $token, 'email' => $user->email]))->assertOk();

        $this->post(route('admin.password.update'), [
            'token' => $token,
            'email' => $user->email,
            'password' => 'fresh-password-1',
            'password_confirmation' => 'fresh-password-1',
        ])->assertRedirect(route('admin.login'));

        $this->assertTrue(Hash::check('fresh-password-1', $user->fresh()->password));
    }

    public function test_unknown_and_inactive_emails_get_the_same_answer_and_no_mail(): void
    {
        Notification::fake();
        $inactive = User::factory()->create(['is_active' => false]);

        $this->post(route('admin.password.email'), ['email' => 'nobody@example.com'])->assertSessionHas('info', __('passwords.sent'));
        $this->post(route('admin.password.email'), ['email' => $inactive->email])->assertSessionHas('info', __('passwords.sent'));

        Notification::assertNothingSent();
    }

    public function test_invalid_token_is_rejected(): void
    {
        $user = User::factory()->create();

        $this->post(route('admin.password.update'), [
            'token' => 'invalid',
            'email' => $user->email,
            'password' => 'fresh-password-1',
            'password_confirmation' => 'fresh-password-1',
        ])->assertSessionHasErrors(['email' => __('passwords.token')]);
    }
}
