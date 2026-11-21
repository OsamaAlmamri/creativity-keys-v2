<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Intervention\Image\Drivers\Gd\Driver as GdDriver;
use Intervention\Image\Drivers\Imagick\Driver as ImagickDriver;
use Intervention\Image\ImageManager;
use Throwable;

/**
 * Stores admin image uploads on the public disk.
 *
 * JPEG/PNG/WebP uploads are scaled down and re-encoded as WebP to keep pages
 * light on shared hosting; other formats (ICO, GIF, SVG) are stored untouched.
 * URLs are site-relative (/storage/...) so they keep working if the domain or
 * APP_URL changes.
 */
class ImageUploadService
{
    public const DISK = 'public';

    public const URL_PREFIX = '/storage/';

    private const CONVERTIBLE_MIME_TYPES = ['image/jpeg', 'image/png', 'image/webp'];

    /**
     * Store an uploaded image and return its public URL.
     */
    public function store(UploadedFile $file, string $directory, int $maxWidth = 1600, bool $convert = true): string
    {
        $path = $convert && in_array($file->getMimeType(), self::CONVERTIBLE_MIME_TYPES, true)
            ? $this->storeOptimised($file, $directory, $maxWidth)
            : null;

        $path ??= $file->store($directory, self::DISK);

        return self::URL_PREFIX.$path;
    }

    /**
     * Store a new upload and delete the previous file if it was one of ours.
     */
    public function replace(?string $oldUrl, UploadedFile $file, string $directory, int $maxWidth = 1600, bool $convert = true): string
    {
        $newUrl = $this->store($file, $directory, $maxWidth, $convert);
        $this->delete($oldUrl);

        return $newUrl;
    }

    /**
     * Delete a previously uploaded file. External URLs and files outside the
     * public disk (e.g. bundled /images/...) are never touched.
     */
    public function delete(?string $url): void
    {
        $path = $this->pathFromUrl($url);

        if ($path !== null) {
            Storage::disk(self::DISK)->delete($path);
        }
    }

    /**
     * Map a stored URL (relative or absolute) back to its path on the public disk.
     */
    public function pathFromUrl(?string $url): ?string
    {
        if (blank($url)) {
            return null;
        }

        $urlPath = rawurldecode((string) parse_url($url, PHP_URL_PATH));

        if (! str_starts_with($urlPath, self::URL_PREFIX)) {
            return null;
        }

        $path = substr($urlPath, strlen(self::URL_PREFIX));

        if ($path === '' || str_contains($path, '..')) {
            return null;
        }

        return $path;
    }

    private function storeOptimised(UploadedFile $file, string $directory, int $maxWidth): ?string
    {
        $driver = match (true) {
            extension_loaded('gd') && function_exists('imagewebp') => new GdDriver,
            extension_loaded('imagick') => new ImagickDriver,
            default => null,
        };

        if ($driver === null) {
            return null;
        }

        try {
            $image = (new ImageManager($driver))->read($file->getRealPath());
            $image->scaleDown(width: $maxWidth);

            $path = trim($directory, '/').'/'.Str::random(40).'.webp';
            Storage::disk(self::DISK)->put($path, (string) $image->toWebp(quality: 82));

            return $path;
        } catch (Throwable $exception) {
            // Fall back to storing the original file rather than failing the upload.
            report($exception);

            return null;
        }
    }
}
