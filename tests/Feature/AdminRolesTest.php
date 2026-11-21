<?php

namespace Tests\Feature;

use App\Models\Article;
use App\Models\ContactMessage;
use App\Models\GalleryItem;
use App\Models\Review;
use App\Models\Service;
use App\Models\ServiceCategory;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminRolesTest extends TestCase
{
    use RefreshDatabase;

    private User $manager;

    protected function setUp(): void
    {
        parent::setUp();

        $this->manager = User::factory()->create(['role' => 'manager', 'is_active' => true]);
    }

    public function test_managers_cannot_open_or_change_settings_theme_users_or_system(): void
    {
        $this->actingAs($this->manager);

        $this->get(route('admin.settings.index'))->assertForbidden();
        $this->post(route('admin.settings.update-tab', ['tab' => 'contact']), ['emergency_phone' => '0500000000'])->assertForbidden();
        $this->get(route('admin.theme.index'))->assertForbidden();
        $this->post(route('admin.theme.reset'))->assertForbidden();
        $this->get(route('admin.users.index'))->assertForbidden();
        $this->get(route('admin.system.index'))->assertForbidden();
    }

    public function test_managers_cannot_delete_content(): void
    {
        $this->actingAs($this->manager);

        $records = [
            'admin.services.destroy' => Service::factory()->create(),
            'admin.service-categories.destroy' => ServiceCategory::factory()->create(),
            'admin.articles.destroy' => Article::factory()->create(),
            'admin.gallery.destroy' => GalleryItem::factory()->create(),
            'admin.reviews.destroy' => Review::factory()->create(),
            'admin.messages.destroy' => ContactMessage::factory()->create(),
        ];

        foreach ($records as $route => $record) {
            $this->delete(route($route, $record))->assertForbidden();
            $this->assertModelExists($record);
        }

        $review = Review::factory()->create();
        $this->post(route('admin.bulk', 'reviews'), ['action' => 'delete', 'ids' => [$review->id]])->assertForbidden();
        $this->assertModelExists($review);
    }

    public function test_managers_can_still_manage_content_and_messages(): void
    {
        $this->actingAs($this->manager);
        $review = Review::factory()->create(['is_approved' => false]);
        $message = ContactMessage::factory()->create(['is_read' => false]);

        Service::factory()->create();
        $this->get(route('admin.services.index'))->assertOk()->assertDontSee('data-confirm-title="تأكيد حذف الخدمة الفنية"', false);
        $this->get(route('admin.dashboard'))->assertOk()->assertDontSee(route('admin.settings.index'), false);

        $this->post(route('admin.service-categories.store'), ['name' => 'صنف من المشرف'])->assertSessionHasNoErrors();
        $this->post(route('admin.bulk', 'reviews'), ['action' => 'approve', 'ids' => [$review->id]])->assertRedirect();
        $this->patch(route('admin.messages.read', $message))->assertRedirect();

        $this->assertDatabaseHas('service_categories', ['name' => 'صنف من المشرف']);
        $this->assertTrue($review->fresh()->is_approved);
        $this->assertTrue($message->fresh()->is_read);
    }

    public function test_admins_keep_full_access(): void
    {
        $admin = User::factory()->create(['role' => 'admin', 'is_active' => true]);
        $service = Service::factory()->create();

        $this->actingAs($admin)->get(route('admin.settings.index'))->assertOk();
        $this->actingAs($admin)->get(route('admin.services.index'))->assertSee('data-confirm-title="تأكيد حذف الخدمة الفنية"', false);
        $this->actingAs($admin)->delete(route('admin.services.destroy', $service))->assertRedirect();
        $this->assertModelMissing($service);
    }
}
