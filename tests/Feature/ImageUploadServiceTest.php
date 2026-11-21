<?php

namespace Tests\Feature;

use App\Services\ImageUploadService;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ImageUploadServiceTest extends TestCase
{
    private ImageUploadService $images;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('public');
        $this->images = new ImageUploadService;
    }

    public function test_large_jpeg_is_resized_and_converted_to_webp(): void
    {
        $url = $this->images->store(UploadedFile::fake()->image('photo.jpg', 3000, 2000), 'gallery');

        $this->assertStringStartsWith('/storage/gallery/', $url);
        $this->assertStringEndsWith('.webp', $url);

        $path = $this->images->pathFromUrl($url);
        Storage::disk('public')->assertExists($path);

        [$width] = getimagesizefromstring(Storage::disk('public')->get($path));
        $this->assertSame(1600, $width);
    }

    public function test_small_images_are_not_upscaled(): void
    {
        $url = $this->images->store(UploadedFile::fake()->image('small.png', 300, 200), 'branding');

        [$width] = getimagesizefromstring(Storage::disk('public')->get($this->images->pathFromUrl($url)));
        $this->assertSame(300, $width);
    }

    public function test_non_convertible_files_are_stored_as_is(): void
    {
        $url = $this->images->store(UploadedFile::fake()->create('favicon.ico', 4, 'image/x-icon'), 'branding');

        $this->assertStringEndsWith('.ico', $url);
        Storage::disk('public')->assertExists($this->images->pathFromUrl($url));
    }

    public function test_replace_deletes_the_previous_upload(): void
    {
        $old = $this->images->store(UploadedFile::fake()->image('old.jpg'), 'articles');
        $new = $this->images->replace($old, UploadedFile::fake()->image('new.jpg'), 'articles');

        Storage::disk('public')->assertMissing($this->images->pathFromUrl($old));
        Storage::disk('public')->assertExists($this->images->pathFromUrl($new));
    }

    public function test_only_files_on_the_public_disk_are_deleted(): void
    {
        $this->assertNull($this->images->pathFromUrl('/images/logo.png'));
        $this->assertNull($this->images->pathFromUrl('https://images.unsplash.com/photo.jpg'));
        $this->assertNull($this->images->pathFromUrl('/storage/../.env'));
        $this->assertNull($this->images->pathFromUrl(null));
        $this->assertSame('gallery/a.webp', $this->images->pathFromUrl('http://example.com/storage/gallery/a.webp'));
    }
}
