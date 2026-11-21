<?php

namespace Tests\Feature;

use App\Models\ContactMessage;
use App\Models\GalleryItem;
use App\Models\Review;
use App\Models\Service;
use App\Models\ServiceCategory;
use App\Models\ServiceFaq;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminBugFixesTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::factory()->create(['role' => 'admin', 'is_active' => true]);
    }

    /**
     * @return array<string, mixed>
     */
    private function servicePayload(array $overrides = []): array
    {
        return array_merge([
            'title' => 'نسخ مفاتيح السيارات',
            'short_description' => 'نسخ وبرمجة مفاتيح جميع السيارات',
            'is_active' => 1,
            'repeaters_submitted' => 1,
        ], $overrides);
    }

    public function test_services_show_route_is_not_registered(): void
    {
        $service = Service::factory()->create();

        $this->actingAs($this->admin)
            ->get('/admin/services/'.$service->id)
            ->assertMethodNotAllowed();
    }

    public function test_admin_can_clear_optional_service_fields(): void
    {
        $service = Service::factory()->create([
            'badge' => 'الأكثر طلباً',
            'meta_title' => 'عنوان قديم',
            'pricing_note' => 'ملاحظة قديمة',
        ]);

        $this->actingAs($this->admin)->put(route('admin.services.update', $service), $this->servicePayload([
            'badge' => '',
            'meta_title' => '',
            'pricing_note' => '',
        ]))->assertRedirect(route('admin.services.index'));

        $service->refresh();
        $this->assertNull($service->badge);
        $this->assertNull($service->meta_title);
        $this->assertNull($service->pricing_note);
    }

    public function test_fields_missing_from_the_request_are_preserved(): void
    {
        $service = Service::factory()->create(['full_description' => 'وصف تفصيلي يجب ألا يُحذف']);

        $this->actingAs($this->admin)->put(route('admin.services.update', $service), $this->servicePayload());

        $this->assertSame('وصف تفصيلي يجب ألا يُحذف', $service->fresh()->full_description);
    }

    public function test_removing_all_repeater_rows_clears_them(): void
    {
        $service = Service::factory()->create();
        ServiceFaq::create(['service_id' => $service->id, 'question' => 'سؤال؟', 'answer' => 'جواب', 'sort_order' => 1]);

        $this->actingAs($this->admin)->put(route('admin.services.update', $service), $this->servicePayload());

        $this->assertCount(0, $service->fresh()->faqs);
    }

    public function test_repeater_rows_are_saved_in_submitted_order(): void
    {
        $service = Service::factory()->create();

        // Dragging rows in the form reorders the inputs, so keys arrive out of numeric order.
        $this->actingAs($this->admin)->put(route('admin.services.update', $service), $this->servicePayload([
            'faqs' => [
                7 => ['question' => 'السؤال الثاني أصلاً؟', 'answer' => 'ب'],
                3 => ['question' => 'السؤال الأول أصلاً؟', 'answer' => 'أ'],
            ],
        ]));

        $this->assertSame(
            ['السؤال الثاني أصلاً؟', 'السؤال الأول أصلاً؟'],
            $service->fresh()->faqs()->orderBy('sort_order')->pluck('question')->all()
        );
    }

    public function test_repeaters_are_kept_when_form_marker_is_absent(): void
    {
        $service = Service::factory()->create();
        ServiceFaq::create(['service_id' => $service->id, 'question' => 'سؤال؟', 'answer' => 'جواب', 'sort_order' => 1]);

        $payload = $this->servicePayload();
        unset($payload['repeaters_submitted']);

        $this->actingAs($this->admin)->put(route('admin.services.update', $service), $payload);

        $this->assertCount(1, $service->fresh()->faqs);
    }

    public function test_inactive_category_is_listed_and_kept_when_editing_a_service(): void
    {
        $category = ServiceCategory::factory()->create(['name' => 'صنف موقوف مؤقتاً', 'is_active' => false]);
        $service = Service::factory()->create(['category_id' => $category->id]);

        $this->actingAs($this->admin)
            ->get(route('admin.services.edit', $service))
            ->assertOk()
            ->assertSee('صنف موقوف مؤقتاً');

        $this->actingAs($this->admin)->put(route('admin.services.update', $service), $this->servicePayload([
            'category_id' => $category->id,
        ]));

        $this->assertSame($category->id, $service->fresh()->category_id);
    }

    public function test_reviews_delete_label_uses_client_name(): void
    {
        Review::factory()->create(['client_name' => 'أبو فهد العتيبي']);

        $this->actingAs($this->admin)
            ->get(route('admin.reviews.index'))
            ->assertOk()
            ->assertSee('تقييم: أبو فهد العتيبي', false);
    }

    public function test_gallery_item_with_site_relative_image_can_be_edited(): void
    {
        $item = GalleryItem::factory()->create(['image_url' => '/images/store/shop-front.webp']);

        $this->actingAs($this->admin)->put(route('admin.gallery.update', $item), [
            '_bag' => 'edit',
            'title' => 'عنوان معدل',
            'category' => 'مفاتيح سيارات',
            'image_url' => '/images/store/shop-front.webp',
            'is_active' => 1,
        ])->assertSessionHasNoErrors();

        $this->assertSame('عنوان معدل', $item->fresh()->title);
    }

    public function test_unsafe_image_urls_are_rejected(): void
    {
        $item = GalleryItem::factory()->create();

        foreach (['javascript:alert(1)', '//evil.example/x.png', 'images/no-leading-slash.png'] as $url) {
            $this->actingAs($this->admin)->put(route('admin.gallery.update', $item), [
                '_bag' => 'edit',
                'title' => 'عنوان',
                'category' => 'مفاتيح سيارات',
                'image_url' => $url,
            ])->assertSessionHasErrorsIn('edit', 'image_url');
        }
    }

    public function test_new_review_respects_unchecked_approval_box(): void
    {
        $payload = ['client_name' => 'عميل', 'rating' => 2, 'comment' => 'تجربة متوسطة'];

        $this->actingAs($this->admin)->post(route('admin.reviews.store'), $payload)->assertSessionHasNoErrors();
        $this->actingAs($this->admin)->post(route('admin.reviews.store'), array_merge($payload, ['client_name' => 'عميل معتمد', 'is_approved' => 1]));

        $this->assertFalse(Review::where('client_name', 'عميل')->value('is_approved'));
        $this->assertTrue(Review::where('client_name', 'عميل معتمد')->value('is_approved'));
    }

    public function test_marking_a_message_unread_from_its_page_sticks(): void
    {
        $message = ContactMessage::factory()->create(['is_read' => false]);

        // Opening the message marks it read.
        $this->actingAs($this->admin)->get(route('admin.messages.show', $message))->assertOk();
        $this->assertTrue($message->fresh()->is_read);

        // Marking it unread from that page must not bounce back to the page (which would re-mark it read).
        $this->actingAs($this->admin)
            ->from(route('admin.messages.show', $message))
            ->patch(route('admin.messages.read', $message))
            ->assertRedirect(route('admin.messages.index'));

        $this->assertFalse($message->fresh()->is_read);
    }

    public function test_stats_settings_form_keeps_google_reviews_subtitle(): void
    {
        Setting::set('google_reviews_subtitle', 'بناءً على 200 تقييم');

        // The stats tab must render the field, otherwise saving the tab blanks the setting.
        $this->actingAs($this->admin)
            ->get(route('admin.settings.index', ['tab' => 'stats']))
            ->assertSee('name="google_reviews_subtitle"', false)
            ->assertSee('value="بناءً على 200 تقييم"', false);
    }

    public function test_setting_default_value_is_not_cached(): void
    {
        $this->assertSame('أولى', Setting::get('missing_key', 'أولى'));
        $this->assertSame('ثانية', Setting::get('missing_key', 'ثانية'));

        Setting::set('missing_key', 'محفوظة');

        $this->assertSame('محفوظة', Setting::get('missing_key', 'ثانية'));
    }

    public function test_dashboard_counts_only_active_services(): void
    {
        Service::factory()->count(2)->create(['is_active' => true]);
        Service::factory()->create(['is_active' => false]);

        $this->actingAs($this->admin)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertViewHas('stats', fn (array $stats) => $stats['services_count'] === 2);
    }
}
