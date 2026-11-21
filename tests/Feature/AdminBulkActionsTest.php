<?php

namespace Tests\Feature;

use App\Models\Article;
use App\Models\ContactMessage;
use App\Models\GalleryItem;
use App\Models\Review;
use App\Models\User;
use App\Services\ImageUploadService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminBulkActionsTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::factory()->create(['role' => 'admin', 'is_active' => true]);
    }

    public function test_messages_can_be_marked_read_in_bulk_and_unread_count_refreshes(): void
    {
        $messages = ContactMessage::factory()->count(3)->create(['is_read' => false]);
        $this->assertSame(3, ContactMessage::unreadCount());

        $this->actingAs($this->admin)
            ->from(route('admin.messages.index'))
            ->post(route('admin.bulk', 'messages'), ['action' => 'mark-read', 'ids' => $messages->take(2)->pluck('id')->all()])
            ->assertRedirect(route('admin.messages.index'))
            ->assertSessionHas('success', 'تم تحديد 2 رسالة كمقروءة.');

        $this->assertSame(1, ContactMessage::unreadCount());
    }

    public function test_reviews_articles_and_gallery_bulk_actions(): void
    {
        $reviews = Review::factory()->count(2)->create(['is_approved' => false]);
        $article = Article::factory()->create(['is_published' => false, 'published_at' => null]);
        $hidden = GalleryItem::factory()->create(['is_active' => true]);

        $this->actingAs($this->admin)->post(route('admin.bulk', 'reviews'), ['action' => 'approve', 'ids' => $reviews->pluck('id')->all()]);
        $this->actingAs($this->admin)->post(route('admin.bulk', 'articles'), ['action' => 'publish', 'ids' => [$article->id]]);
        $this->actingAs($this->admin)->post(route('admin.bulk', 'gallery'), ['action' => 'hide', 'ids' => [$hidden->id]]);

        $this->assertSame(2, Review::where('is_approved', true)->count());
        $this->assertTrue($article->fresh()->is_published);
        $this->assertNotNull($article->fresh()->published_at);
        $this->assertFalse($hidden->fresh()->is_active);
    }

    public function test_bulk_delete_removes_records_and_uploaded_files(): void
    {
        Storage::fake('public');
        $url = (new ImageUploadService)->store(UploadedFile::fake()->image('a.jpg'), 'gallery');
        $items = GalleryItem::factory()->count(2)->create(['image_url' => $url]);

        $this->actingAs($this->admin)->post(route('admin.bulk', 'gallery'), ['action' => 'delete', 'ids' => $items->pluck('id')->all()]);

        $this->assertDatabaseCount('gallery_items', 0);
        Storage::disk('public')->assertMissing((new ImageUploadService)->pathFromUrl($url));
    }

    public function test_unknown_resources_and_actions_are_rejected(): void
    {
        $review = Review::factory()->create();

        $this->actingAs($this->admin)->post('/admin/bulk/users', ['action' => 'delete', 'ids' => [$this->admin->id]])->assertNotFound();

        $this->actingAs($this->admin)->post(route('admin.bulk', 'reviews'), ['action' => 'publish', 'ids' => [$review->id]])
            ->assertSessionHasErrors('action');

        $this->actingAs($this->admin)->post(route('admin.bulk', 'reviews'), ['action' => 'delete', 'ids' => []])
            ->assertSessionHasErrors('ids');

        $this->assertModelExists($review);
        $this->assertModelExists($this->admin);
    }
}
