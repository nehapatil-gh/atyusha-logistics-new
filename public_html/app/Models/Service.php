<?php

namespace App\Models;

use App\Models\Concerns\HasDisplayOrder;
use Database\Factories\ServiceFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\QueryException;
use Illuminate\Support\Collection;

/**
 * A transport service shown in the services slider and offered in the quotation form.
 */
#[Fillable(['title', 'slug', 'tag', 'description', 'points', 'vehicles', 'cta_label', 'link', 'image_path', 'image_alt', 'image_width', 'image_height', 'image_position', 'seo_title', 'seo_description', 'seo_keywords', 'sort_order', 'is_visible'])]
class Service extends Model
{
    /** @use HasFactory<ServiceFactory> */
    use HasDisplayOrder, HasFactory;

    /**
     * The services the website shows, in order. Empty before the migration has run.
     *
     * @return Collection<int, Service>
     */
    public static function forWebsite(): Collection
    {
        try {
            return static::query()->visible()->ordered()->get();
        } catch (QueryException) {
            return new Collection;
        }
    }

    /**
     * The smaller copy of a bundled photo used on phones, when there is one.
     */
    public function smallImagePath(): ?string
    {
        if ($this->image_path === null || ! str_ends_with($this->image_path, '.webp')) {
            return null;
        }

        $smallImage = substr($this->image_path, 0, -5).'-960.webp';

        return is_file(public_path($smallImage)) ? $smallImage : null;
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'points' => 'array',
            'is_visible' => 'boolean',
            'sort_order' => 'integer',
            'image_width' => 'integer',
            'image_height' => 'integer',
        ];
    }
}
