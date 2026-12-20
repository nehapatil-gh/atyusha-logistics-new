<?php

namespace App\Models;

use Database\Factories\StoredImageFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\UploadedFile;

/**
 * An image uploaded in the admin panel, kept in the database so it survives
 * deploys. Its path, "media/{id}", is used like any other image path with asset().
 */
#[Fillable(['original_name', 'mime_type', 'size', 'width', 'height', 'contents'])]
#[Hidden(['contents'])]
class StoredImage extends Model
{
    /** @use HasFactory<StoredImageFactory> */
    use HasFactory;

    private const PATH_PATTERN = '#^media/(\d+)$#';

    /**
     * Store a validated image upload.
     */
    public static function fromUpload(UploadedFile $upload): self
    {
        [$width, $height] = getimagesize($upload->getRealPath()) ?: [0, 0];

        return static::query()->create([
            'original_name' => mb_substr($upload->getClientOriginalName(), 0, 255),
            'mime_type' => $upload->getMimeType(),
            'size' => $upload->getSize(),
            'width' => $width,
            'height' => $height,
            'contents' => base64_encode((string) file_get_contents($upload->getRealPath())),
        ]);
    }

    /**
     * The path to use with asset().
     */
    public function path(): string
    {
        return 'media/'.$this->getKey();
    }

    /**
     * The stored image a path points to, if it is one.
     */
    public static function forPath(?string $path): ?self
    {
        if ($path === null || ! preg_match(self::PATH_PATTERN, $path, $matches)) {
            return null;
        }

        return static::query()->select(['id', 'mime_type', 'width', 'height'])->find((int) $matches[1]);
    }

    /**
     * Delete the stored image a path points to, when an upload is replaced or removed.
     */
    public static function deleteForPath(?string $path): void
    {
        if ($path !== null && preg_match(self::PATH_PATTERN, $path, $matches)) {
            static::query()->whereKey((int) $matches[1])->delete();
        }
    }

    /**
     * Whether a path points to an image that exists: a stored upload or a file in the public folder.
     */
    public static function exists(?string $path): bool
    {
        if (blank($path)) {
            return false;
        }

        if (preg_match(self::PATH_PATTERN, $path)) {
            return static::forPath($path) !== null;
        }

        return is_file(public_path($path));
    }

    /**
     * The width and height of the image at a path, if it can be read.
     *
     * @return array{0: int, 1: int}|null
     */
    public static function dimensions(?string $path): ?array
    {
        if (blank($path)) {
            return null;
        }

        if (preg_match(self::PATH_PATTERN, $path)) {
            $image = static::forPath($path);

            return $image && $image->width > 0 ? [$image->width, $image->height] : null;
        }

        $size = is_file(public_path($path)) ? @getimagesize(public_path($path)) : false;

        return $size ? [$size[0], $size[1]] : null;
    }
}
