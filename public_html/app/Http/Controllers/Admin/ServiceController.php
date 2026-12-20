<?php

namespace App\Http\Controllers\Admin;

use App\Models\Service;
use App\Models\StoredImage;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

/**
 * @extends ListedRecordController<Service>
 */
class ServiceController extends ListedRecordController
{
    protected function model(): string
    {
        return Service::class;
    }

    protected function name(): string
    {
        return 'services';
    }

    protected function page(): array
    {
        return [
            'title' => 'Services',
            'description' => 'The services slider on the website. Visible service names are also the choices in the quotation form.',
        ];
    }

    protected function describe(Model $record): string
    {
        return 'Service “'.$record->title.'”';
    }

    protected function rules(Request $request, Model $record): array
    {
        return [
            'title' => ['required', 'string', 'max:120', Rule::unique('services', 'title')->ignore($record)],
            'slug' => ['nullable', 'string', 'max:80', 'alpha_dash:ascii', Rule::unique('services', 'slug')->ignore($record)],
            'tag' => ['nullable', 'string', 'max:60'],
            'description' => ['required', 'string', 'max:2000'],
            'points' => ['nullable', 'string', 'max:2000'],
            'vehicles' => ['nullable', 'string', 'max:120'],
            'cta_label' => ['nullable', 'string', 'max:60'],
            'link' => ['nullable', 'string', 'max:255', 'regex:/^(#[A-Za-z][\w-]*|\/[^\s]*|https?:\/\/[^\s]+)$/'],
            'image' => $this->imageRules(! $record->exists),
            'image_alt' => ['nullable', 'string', 'max:255'],
            'seo_title' => ['nullable', 'string', 'max:120'],
            'seo_description' => ['nullable', 'string', 'max:300'],
            'seo_keywords' => ['nullable', 'string', 'max:300'],
        ];
    }

    protected function fill(Model $record, array $validated, Request $request): void
    {
        $record->fill([
            'title' => $validated['title'],
            'slug' => $this->uniqueSlug(filled($validated['slug'] ?? null) ? $validated['slug'] : Str::slug($validated['title']), $record),
            'tag' => $validated['tag'] ?? null,
            'description' => $validated['description'],
            'points' => array_slice(array_values(array_filter(array_map('trim', preg_split('/\R/', (string) ($validated['points'] ?? ''))))), 0, 6),
            'vehicles' => $validated['vehicles'] ?? null,
            'cta_label' => $validated['cta_label'] ?? null,
            'link' => $validated['link'] ?? null,
            'image_alt' => $validated['image_alt'] ?? null,
            'seo_title' => $validated['seo_title'] ?? null,
            'seo_description' => $validated['seo_description'] ?? null,
            'seo_keywords' => $validated['seo_keywords'] ?? null,
        ]);

        $upload = $request->file('image');

        if ($upload instanceof UploadedFile) {
            StoredImage::deleteForPath($record->image_path);
            $image = StoredImage::fromUpload($upload);
            $record->fill([
                'image_path' => $image->path(),
                'image_width' => $image->width,
                'image_height' => $image->height,
                'image_position' => '50% 50%',
            ]);
        }
    }

    protected function deleting(Model $record): void
    {
        StoredImage::deleteForPath($record->image_path);
    }

    /**
     * A slug no other service uses, so each service keeps its own link on the page.
     */
    private function uniqueSlug(string $slug, Service $service): string
    {
        $slug = $slug !== '' ? $slug : 'service';
        $candidate = $slug;

        for ($suffix = 2; Service::query()->where('slug', $candidate)->whereKeyNot($service->getKey())->exists(); $suffix++) {
            $candidate = $slug.'-'.$suffix;
        }

        return $candidate;
    }
}
