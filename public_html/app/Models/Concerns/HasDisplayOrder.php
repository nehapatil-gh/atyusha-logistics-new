<?php

namespace App\Models\Concerns;

use Illuminate\Database\Eloquent\Builder;

/**
 * Records an admin can reorder and hide. Position 1 is shown first; the
 * website shows only visible records.
 */
trait HasDisplayOrder
{
    /**
     * @param  Builder<static>  $query
     */
    public function scopeOrdered(Builder $query): void
    {
        $query->orderBy('sort_order')->orderBy('id');
    }

    /**
     * @param  Builder<static>  $query
     */
    public function scopeVisible(Builder $query): void
    {
        $query->where('is_visible', true);
    }

    /**
     * The records this record is ordered among.
     *
     * @return Builder<static>
     */
    public function displayOrderSiblings(): Builder
    {
        return static::query();
    }

    /**
     * Put this record at a position (1 is first) and renumber the others in its list.
     */
    public function moveToPosition(int $position): void
    {
        $ids = $this->displayOrderSiblings()->ordered()->whereKeyNot($this->getKey())->pluck('id')->all();
        $position = max(1, min($position, count($ids) + 1));

        array_splice($ids, $position - 1, 0, [$this->getKey()]);

        static::saveDisplayOrder($ids);
        $this->sort_order = $position;
    }

    /**
     * Number the records 1, 2, 3… in the order given.
     *
     * @param  list<int|string>  $ids
     */
    public static function saveDisplayOrder(array $ids): void
    {
        foreach (array_values($ids) as $index => $id) {
            static::query()->whereKey($id)->update(['sort_order' => $index + 1]);
        }
    }
}
