<?php

namespace Tests\Feature;

use App\Models\Article;
use App\Models\GalleryItem;
use App\Models\Review;
use App\Models\Service;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminInlineToggleTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::factory()->create(['role' => 'admin', 'is_active' => true]);
    }

    public function test_toggles_answer_json_for_inline_requests(): void
    {
        $service = Service::factory()->create(['is_active' => true]);
        $item = GalleryItem::factory()->create(['is_active' => false]);
        $article = Article::factory()->create(['is_published' => false, 'published_at' => null]);
        $review = Review::factory()->create(['is_approved' => true]);

        $this->actingAs($this->admin)->patchJson(route('admin.services.toggle', $service))
            ->assertOk()->assertJson(['active' => false]);
        $this->actingAs($this->admin)->patchJson(route('admin.gallery.toggle', $item))
            ->assertOk()->assertJson(['active' => true]);
        $this->actingAs($this->admin)->patchJson(route('admin.articles.toggle', $article))
            ->assertOk()->assertJson(['active' => true, 'message' => 'تم نشر المقال في الموقع للزوار.']);
        $this->actingAs($this->admin)->patchJson(route('admin.reviews.toggle', $review))
            ->assertOk()->assertJson(['active' => false]);

        $this->assertFalse($service->fresh()->is_active);
        $this->assertTrue($item->fresh()->is_active);
        $this->assertNotNull($article->fresh()->published_at);
        $this->assertFalse($review->fresh()->is_approved);
    }

    public function test_toggles_redirect_back_without_javascript(): void
    {
        $service = Service::factory()->create(['is_active' => false]);

        $this->actingAs($this->admin)
            ->from(route('admin.services.index'))
            ->patch(route('admin.services.toggle', $service))
            ->assertRedirect(route('admin.services.index'))
            ->assertSessionHas('success');
    }
}
