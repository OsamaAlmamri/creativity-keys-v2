<?php

namespace Tests\Feature;

use App\Models\Service;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminValidationTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::factory()->create(['role' => 'admin', 'is_active' => true]);
    }

    public function test_service_repeater_items_are_validated_individually(): void
    {
        $service = Service::factory()->create();

        $this->actingAs($this->admin)->put(route('admin.services.update', $service), [
            'title' => 'خدمة',
            'short_description' => 'وصف',
            'sub_features' => [5 => ['title' => 'بطاقة', 'icon' => 'not-an-icon']],
            'faqs' => [2 => ['question' => str_repeat('س', 300), 'answer' => 'جواب']],
        ])->assertSessionHasErrors(['sub_features.5.icon', 'faqs.2.question']);
    }

    public function test_gallery_item_needs_a_file_or_url_when_created(): void
    {
        $this->actingAs($this->admin)->post(route('admin.gallery.store'), [
            'title' => 'صورة',
            'category' => 'مفاتيح سيارات',
        ])->assertSessionHasErrors(['image_file' => 'يرجى إما رفع ملف صورة أو تزويد رابط صورة مباشر.']);
    }

    public function test_validation_messages_are_arabic(): void
    {
        $this->actingAs($this->admin)->post(route('admin.service-categories.store'), ['name' => ''])
            ->assertSessionHasErrors(['name' => 'حقل اسم صنف الخدمة مطلوب.']);
    }
}
