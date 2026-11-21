<?php

namespace Tests\Feature;

use App\Models\ActivityLog;
use App\Models\ContactMessage;
use App\Models\Service;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class ActivityLogTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::factory()->create(['role' => 'admin', 'is_active' => true, 'password' => Hash::make('secret-pass')]);
    }

    public function test_create_update_and_delete_are_logged_with_the_user_and_changed_fields(): void
    {
        $this->actingAs($this->admin);

        $this->post(route('admin.services.store'), ['title' => 'خدمة مسجلة', 'short_description' => 'وصف']);
        $service = Service::where('title', 'خدمة مسجلة')->firstOrFail();

        $this->put(route('admin.services.update', $service), ['title' => 'خدمة معدلة', 'short_description' => 'وصف', 'is_active' => 1]);
        $this->delete(route('admin.services.destroy', $service));

        $logs = ActivityLog::where('subject_type', 'service')->where('subject_id', $service->id)->orderBy('id')->get();

        $this->assertSame(['created', 'updated', 'deleted'], $logs->pluck('action')->all());
        $this->assertTrue($logs->every(fn ($log) => $log->user_id === $this->admin->id));
        $this->assertSame(['old' => 'خدمة مسجلة', 'new' => 'خدمة معدلة'], $logs[1]->changes['title']);
        $this->assertArrayNotHasKey('updated_at', $logs[1]->changes);
    }

    public function test_password_changes_are_logged_without_values(): void
    {
        $user = User::factory()->create();
        $this->actingAs($this->admin);

        $user->update(['password' => Hash::make('another-secret')]);

        $log = ActivityLog::where('subject_type', 'user')->where('action', 'updated')->latest('id')->firstOrFail();
        $this->assertSame(['old' => null, 'new' => 'تم تغيير كلمة المرور'], $log->changes['password']);
        $this->assertStringNotContainsString('$2y$', json_encode($log->changes));
    }

    public function test_setting_changes_are_logged_only_when_the_value_changes(): void
    {
        $this->actingAs($this->admin);
        Setting::set('phone', '0500000000');
        Setting::set('phone', '0500000000');
        Setting::set('phone', '0511111111');

        $logs = ActivityLog::where('action', 'settings.updated')->get();
        $this->assertCount(2, $logs);
        $this->assertSame(['old' => '0500000000', 'new' => '0511111111'], $logs->last()->changes['phone']);
    }

    public function test_logins_logouts_and_failed_attempts_are_logged(): void
    {
        $this->post(route('admin.login.submit'), ['email' => $this->admin->email, 'password' => 'wrong']);
        $this->post(route('admin.login.submit'), ['email' => $this->admin->email, 'password' => 'secret-pass']);
        $this->post(route('admin.logout'));

        $this->assertSame(
            ['auth.failed', 'auth.login', 'auth.logout'],
            ActivityLog::where('action', 'like', 'auth.%')->orderBy('id')->pluck('action')->all()
        );
        $this->assertSame($this->admin->email, ActivityLog::where('action', 'auth.failed')->value('subject_label'));
    }

    public function test_visitor_messages_are_not_logged_but_their_deletion_is(): void
    {
        $this->post(route('contact.store'), ['name' => 'زائر', 'phone' => '0500000000', 'message' => 'طلب']);
        $this->assertSame(0, ActivityLog::where('subject_type', 'contact_message')->count());

        $this->actingAs($this->admin)->delete(route('admin.messages.destroy', ContactMessage::firstOrFail()));
        $this->assertSame(['deleted'], ActivityLog::where('subject_type', 'contact_message')->pluck('action')->all());
    }

    public function test_old_entries_are_pruned(): void
    {
        ActivityLog::record('auth.login');
        ActivityLog::query()->update(['created_at' => now()->subDays(ActivityLog::RETENTION_DAYS + 1)]);
        ActivityLog::record('auth.logout');

        $this->artisan('model:prune', ['--model' => [ActivityLog::class]])->assertSuccessful();

        $this->assertSame(['auth.logout'], ActivityLog::pluck('action')->all());
    }

    public function test_admins_can_browse_and_filter_the_log_and_managers_cannot(): void
    {
        $this->actingAs($this->admin);
        $service = Service::factory()->create(['title' => 'خدمة للتدقيق']);
        $service->update(['title' => 'خدمة بعد التعديل']);

        $this->get(route('admin.activity.index', ['type' => 'service', 'action' => 'updated']))
            ->assertOk()
            ->assertSee('خدمة بعد التعديل')
            ->assertSee('خدمة للتدقيق') // old value in the diff
            ->assertSee('العنوان'); // Arabic field label

        $this->get(route('admin.activity.index', ['action' => 'deleted']))
            ->assertOk()
            ->assertDontSee('خدمة بعد التعديل');

        $manager = User::factory()->create(['role' => 'manager', 'is_active' => true]);
        $this->actingAs($manager)->get(route('admin.activity.index'))->assertForbidden();
    }

    public function test_pruning_is_scheduled_daily(): void
    {
        $this->artisan('schedule:list')->expectsOutputToContain('model:prune')->assertSuccessful();
    }
}
