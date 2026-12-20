<?php

namespace App\Models;

use Database\Factories\SiteContentFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\QueryException;
use InvalidArgumentException;

/**
 * Website text an admin has changed. Fields and their default text are defined
 * in config/site-content.php; a field without a saved value shows its default.
 */
#[Fillable(['key', 'value'])]
class SiteContent extends Model
{
    /** @use HasFactory<SiteContentFactory> */
    use HasFactory;

    private const SAVED_VALUES_BINDING = 'site-content.saved-values';

    /**
     * The text to show for a field, such as "hero.title". An image whose upload
     * no longer exists shows the default image instead of a broken one.
     */
    public static function text(string $key): string
    {
        $field = static::field($key);
        $savedValue = static::savedValues()[$key] ?? null;

        if (($field['type'] ?? 'text') === 'image' && filled($savedValue) && ! StoredImage::exists($savedValue)) {
            $savedValue = null;
        }

        return filled($savedValue) ? $savedValue : (string) $field['default'];
    }

    /**
     * The definition of a field: its label, type and default text.
     *
     * @return array{label: string, type?: string, default: string}
     *
     * @throws InvalidArgumentException When the key is not defined in config/site-content.php.
     */
    public static function field(string $key): array
    {
        [$section, $name] = array_pad(explode('.', $key, 2), 2, '');
        $field = config('site-content.'.$section.'.fields.'.$name);

        if (! is_array($field)) {
            throw new InvalidArgumentException("Website content [{$key}] is not defined in config/site-content.php.");
        }

        return $field;
    }

    /**
     * Every saved value keyed by field, read once per request. When the table
     * does not exist yet (before migrations run) the website shows its defaults.
     *
     * @return array<string, string>
     */
    public static function savedValues(): array
    {
        if (! app()->bound(self::SAVED_VALUES_BINDING)) {
            try {
                $values = static::query()->pluck('value', 'key')->all();
            } catch (QueryException) {
                $values = [];
            }

            app()->instance(self::SAVED_VALUES_BINDING, $values);
        }

        return app(self::SAVED_VALUES_BINDING);
    }

    /**
     * Forget the values read for this request, so changes saved since show up.
     */
    public static function forgetSavedValues(): void
    {
        app()->forgetInstance(self::SAVED_VALUES_BINDING);
    }

    /**
     * Split a figure such as "₹3 Cr" into the parts the count-up animation uses.
     *
     * @return array{prefix: string, number: string, suffix: string}|null Null when the figure has no number to count to.
     */
    public static function counterParts(string $figure): ?array
    {
        if (! preg_match('/^(\D*?)(\d+)(\D*)$/u', $figure, $matches)) {
            return null;
        }

        return ['prefix' => $matches[1], 'number' => $matches[2], 'suffix' => $matches[3]];
    }
}
