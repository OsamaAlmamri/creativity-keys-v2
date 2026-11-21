<?php

namespace Tests\Feature;

use App\Models\Article;
use App\Models\ContactMessage;
use App\Models\GalleryItem;
use App\Models\Review;
use App\Models\Service;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminListFiltersTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::factory()->create(['role' => 'admin', 'is_active' => true, 'name' => 'المدير']);
    }

    public function test_services_can_be_searched_and_filtered_by_status(): void
    {
        Service::factory()->create(['title' => 'فتح خزنة حديدية', 'is_active' => true]);
        Service::factory()->create(['title' => 'نسخ مفتاح سيارة', 'is_active' => false]);

        $this->actingAs($this->admin)->get(route('admin.services.index', ['q' => 'خزنة']))
            ->assertOk()->assertSee('فتح خزنة حديدية')->assertDontSee('نسخ مفتاح سيارة');

        $this->actingAs($this->admin)->get(route('admin.services.index', ['status' => 'inactive']))
            ->assertSee('نسخ مفتاح سيارة')->assertDontSee('فتح خزنة حديدية');
    }

    public function test_articles_search_keeps_status_filter(): void
    {
        Article::factory()->create(['title' => 'مقال منشور عن البصمة', 'is_published' => true]);
        Article::factory()->create(['title' => 'مسودة عن البصمة', 'is_published' => false]);

        $this->actingAs($this->admin)->get(route('admin.articles.index', ['q' => 'البصمة', 'status' => 'draft']))
            ->assertOk()->assertSee('مسودة عن البصمة')->assertDontSee('مقال منشور عن البصمة');
    }

    public function test_gallery_reviews_and_users_can_be_filtered(): void
    {
        GalleryItem::factory()->create(['title' => 'صورة ظاهرة', 'is_active' => true]);
        GalleryItem::factory()->create(['title' => 'صورة مخفية', 'is_active' => false]);
        Review::factory()->create(['client_name' => 'عميل معتمد', 'is_approved' => true]);
        Review::factory()->create(['client_name' => 'عميل بانتظار', 'is_approved' => false]);
        User::factory()->create(['name' => 'مشرف الفرع', 'role' => 'manager']);
        $otherAdmin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($this->admin)->get(route('admin.gallery.index', ['status' => 'hidden']))
            ->assertSee('صورة مخفية')->assertDontSee('صورة ظاهرة');

        $this->actingAs($this->admin)->get(route('admin.reviews.index', ['status' => 'pending']))
            ->assertSee('عميل بانتظار')->assertDontSee('عميل معتمد');

        $this->actingAs($this->admin)->get(route('admin.users.index', ['role' => 'manager']))
            ->assertSee('مشرف الفرع')->assertDontSee($otherAdmin->email);
    }

    public function test_messages_can_be_searched_by_phone_and_date_range(): void
    {
        // Read, so they don't also appear in the header's unread notifications.
        ContactMessage::factory()->create(['name' => 'عميل قديم', 'phone' => '0501111111', 'is_read' => true, 'created_at' => now()->subDays(10)]);
        ContactMessage::factory()->create(['name' => 'عميل جديد', 'phone' => '0502222222', 'is_read' => true, 'created_at' => now()]);

        $this->actingAs($this->admin)->get(route('admin.messages.index', ['q' => '0502222222']))
            ->assertSee('عميل جديد')->assertDontSee('عميل قديم');

        $this->actingAs($this->admin)->get(route('admin.messages.index', ['from' => now()->subDays(2)->toDateString()]))
            ->assertSee('عميل جديد')->assertDontSee('عميل قديم');

        // Invalid dates are ignored instead of failing.
        $this->actingAs($this->admin)->get(route('admin.messages.index', ['from' => 'not-a-date']))
            ->assertOk()->assertSee('عميل قديم');
    }
}
