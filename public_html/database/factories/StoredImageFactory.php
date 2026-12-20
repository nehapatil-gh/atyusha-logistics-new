<?php

namespace Database\Factories;

use App\Models\StoredImage;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<StoredImage>
 */
class StoredImageFactory extends Factory
{
    /**
     * Define the model's default state: a 1×1 transparent PNG.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $png = 'iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mNkYAAAAAYAAjCB0C8AAAAASUVORK5CYII=';

        return [
            'original_name' => 'pixel.png',
            'mime_type' => 'image/png',
            'size' => strlen(base64_decode($png)),
            'width' => 1,
            'height' => 1,
            'contents' => $png,
        ];
    }
}
