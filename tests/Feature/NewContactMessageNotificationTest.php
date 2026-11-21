<?php

namespace Tests\Feature;

use App\Models\ContactMessage;
use App\Models\Setting;
use App\Models\User;
use App\Notifications\NewContactMessage;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Notifications\AnonymousNotifiable;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class NewContactMessageNotificationTest extends TestCase
{
    use RefreshDatabase;

    private function submit(bool $emergency = false): void
    {
        $this->post(route('contact.store'), [
            'name' => 'عميل',
            'phone' => '0551234567',
            'message' => 'مفتاحي ضاع',
            'is_emergency' => $emergency ? 1 : 0,
        ])->assertRedirect();
    }

    public function test_shop_is_emailed_about_new_messages(): void
    {
        Notification::fake();
        Setting::set('notify_email', 'owner@example.com, manager@example.com');

        $this->submit();

        Notification::assertSentOnDemand(NewContactMessage::class, function (NewContactMessage $notification, array $channels, AnonymousNotifiable $notifiable) {
            return $notifiable->routes['mail'] === ['owner@example.com', 'manager@example.com']
                && str_starts_with($notification->toMail($notifiable)->subject, 'طلب جديد من عميل');
        });
    }

    public function test_emergency_messages_get_a_distinct_subject(): void
    {
        Notification::fake();
        Setting::set('notify_email', 'owner@example.com');

        $this->submit(emergency: true);

        Notification::assertSentOnDemand(NewContactMessage::class, function (NewContactMessage $notification, array $channels, AnonymousNotifiable $notifiable) {
            $mail = $notification->toMail($notifiable);

            return str_starts_with($mail->subject, '🚨 طلب طوارئ عاجل') && str_contains($mail->actionUrl, '/admin/messages/');
        });
    }

    public function test_no_email_is_sent_without_a_configured_address(): void
    {
        Notification::fake();

        $this->submit();

        Notification::assertNothingSent();
        $this->assertSame(1, ContactMessage::count());
    }

    public function test_notify_email_setting_rejects_invalid_addresses(): void
    {
        $admin = User::factory()->create(['role' => 'admin', 'is_active' => true]);

        $this->actingAs($admin)->post(route('admin.settings.update-tab', ['tab' => 'contact']), [
            'emergency_phone' => '0551234567',
            'notify_email' => 'owner@example.com, not-an-email',
        ])->assertSessionHasErrors('notify_email');
    }
}
