<?php

namespace Tests\Feature;

use App\Models\Article;
use App\Models\GalleryItem;
use App\Models\Setting;
use App\Models\User;
use App\Services\ImageUploadService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

/**
 * Uploaded images are optimised on upload and removed from disk when they
 * are replaced or their record is deleted.
 */
class AdminImageLifecycleTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    private ImageUploadService $images;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('public');
        $this->admin = User::factory()->create(['role' => 'admin', 'is_active' => true]);
        $this->images = new ImageUploadService;
    }

    public function test_gallery_upload_is_converted_and_old_file_removed_on_replace_and_delete(): void
    {
        $this->actingAs($this->admin)->post(route('admin.gallery.store'), [
            'title' => 'صورة',
            'category' => 'مفاتيح سيارات',
            'image_file' => UploadedFile::fake()->image('first.jpg', 2400, 1600),
        ])->assertSessionHasNoErrors();

        $item = GalleryItem::firstOrFail();
        $firstPath = $this->images->pathFromUrl($item->image_url);
        $this->assertStringEndsWith('.webp', $firstPath);
        Storage::disk('public')->assertExists($firstPath);

        $this->actingAs($this->admin)->put(route('admin.gallery.update', $item), [
            '_bag' => 'edit',
            'title' => 'صورة',
            'category' => 'مفاتيح سيارات',
            'image_url' => $item->image_url,
            'image_file' => UploadedFile::fake()->image('second.jpg'),
        ])->assertSessionHasNoErrors();

        Storage::disk('public')->assertMissing($firstPath);
        $secondPath = $this->images->pathFromUrl($item->fresh()->image_url);
        Storage::disk('public')->assertExists($secondPath);

        $this->actingAs($this->admin)->delete(route('admin.gallery.destroy', $item));
        Storage::disk('public')->assertMissing($secondPath);
    }

    public function test_deleting_article_removes_its_uploaded_cover(): void
    {
        $url = $this->images->store(UploadedFile::fake()->image('cover.jpg'), 'articles');
        $article = Article::factory()->create(['image_url' => $url]);

        $this->actingAs($this->admin)->delete(route('admin.articles.destroy', $article));

        Storage::disk('public')->assertMissing($this->images->pathFromUrl($url));
    }

    public function test_bundled_images_are_never_deleted(): void
    {
        $item = GalleryItem::factory()->create(['image_url' => '/images/store/shop.webp']);

        $this->actingAs($this->admin)->delete(route('admin.gallery.destroy', $item))->assertRedirect();

        $this->assertModelMissing($item);
    }

    public function test_removing_logo_setting_deletes_uploaded_file(): void
    {
        $url = $this->images->store(UploadedFile::fake()->image('logo.png', 400, 120), 'branding');
        Setting::set('site_logo', $url);

        $this->actingAs($this->admin)->post(route('admin.settings.update-tab', ['tab' => 'branding']), [
            'site_name' => 'مفتاح الإبداع',
            'city_name' => 'جدة',
            'remove_site_logo' => '1',
        ])->assertSessionHasNoErrors();

        $this->assertSame('', Setting::get('site_logo'));
        Storage::disk('public')->assertMissing($this->images->pathFromUrl($url));
    }
}
