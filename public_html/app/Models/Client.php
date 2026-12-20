<?php

namespace App\Models;

use App\Models\Concerns\HasDisplayOrder;
use Database\Factories\ClientFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\QueryException;
use Illuminate\Support\Collection;

/**
 * A client shown in the partner logo carousel, as its logo or, without one, its name.
 */
#[Fillable(['name', 'logo_path', 'logo_width', 'logo_height', 'is_large', 'sort_order', 'is_visible'])]
class Client extends Model
{
    /** @use HasFactory<ClientFactory> */
    use HasDisplayOrder, HasFactory;

    /**
     * Whether the logo exists, checked once per request.
     */
    private ?bool $logoExists = null;

    /**
     * The clients the website shows, in order. Empty before the migration has run.
     *
     * @return Collection<int, Client>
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
     * Whether the logo can be shown; without one the client's name is shown instead.
     */
    public function hasLogo(): bool
    {
        $this->logoExists ??= StoredImage::exists($this->logo_path);

        return $this->logo_width > 0 && $this->logo_height > 0 && $this->logoExists;
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'is_large' => 'boolean',
            'is_visible' => 'boolean',
            'sort_order' => 'integer',
            'logo_width' => 'integer',
            'logo_height' => 'integer',
        ];
    }
}
