<?php

namespace App\Models;

use App\Models\Concerns\HasDisplayOrder;
use Database\Factories\OfficeFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\QueryException;
use Illuminate\Support\Collection;

/**
 * An office shown with its address, phone number and email in the Contact section and the footer.
 */
#[Fillable(['name', 'address', 'phone', 'email', 'sort_order', 'is_visible'])]
class Office extends Model
{
    /** @use HasFactory<OfficeFactory> */
    use HasDisplayOrder, HasFactory;

    /**
     * The offices the website shows, in order. Empty before the migration has run.
     *
     * @return Collection<int, Office>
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
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'is_visible' => 'boolean',
            'sort_order' => 'integer',
        ];
    }
}
