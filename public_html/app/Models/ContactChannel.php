<?php

namespace App\Models;

use App\Models\Concerns\HasDisplayOrder;
use Database\Factories\ContactChannelFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\QueryException;
use Illuminate\Support\Collection;

/**
 * A phone number or email address shown in the Contact section and the footer.
 */
#[Fillable(['type', 'label', 'value', 'sort_order', 'is_visible'])]
class ContactChannel extends Model
{
    /** @use HasFactory<ContactChannelFactory> */
    use HasDisplayOrder, HasFactory;

    public const TYPES = ['phone' => 'Phone number', 'email' => 'Email address'];

    /**
     * The visible phone numbers or email addresses, in order. Empty before the migration has run.
     *
     * @return Collection<int, ContactChannel>
     */
    public static function forWebsite(string $type): Collection
    {
        try {
            return static::query()->where('type', $type)->visible()->ordered()->get();
        } catch (QueryException) {
            return new Collection;
        }
    }

    /**
     * Phone numbers and email addresses are ordered separately.
     *
     * @return Builder<static>
     */
    public function displayOrderSiblings(): Builder
    {
        return static::query()->where('type', $this->type);
    }

    /**
     * The tel: or mailto: link for this number or address.
     */
    public function href(): string
    {
        return $this->type === 'phone'
            ? 'tel:'.preg_replace('/[^\d+]/', '', $this->value)
            : 'mailto:'.$this->value;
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
