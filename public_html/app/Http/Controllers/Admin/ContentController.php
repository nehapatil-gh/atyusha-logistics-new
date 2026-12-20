<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Client;
use App\Models\ContactChannel;
use App\Models\Office;
use App\Models\Service;
use App\Models\SiteContent;
use App\Models\StoredImage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\View\View;

class ContentController extends Controller
{
    public function index(): View
    {
        $savedValues = SiteContent::savedValues();

        $sections = collect(config('site-content'))->map(fn (array $section, string $name): array => [
            'title' => $section['title'],
            'description' => $section['description'],
            'fieldCount' => count($section['fields']),
            'changedCount' => collect($section['fields'])->keys()->filter(fn (string $field): bool => filled($savedValues[$name.'.'.$field] ?? null))->count(),
        ]);

        $lists = [
            'services' => ['title' => 'Services', 'description' => 'Add, edit, hide and reorder the services slider.', 'count' => Service::query()->count(), 'hidden' => Service::query()->where('is_visible', false)->count()],
            'clients' => ['title' => 'Clients', 'description' => 'Client names and logos in the partner carousel.', 'count' => Client::query()->count(), 'hidden' => Client::query()->where('is_visible', false)->count()],
            'contacts' => ['title' => 'Phones & emails', 'description' => 'Phone numbers and email addresses in the Contact section and footer.', 'count' => ContactChannel::query()->count(), 'hidden' => ContactChannel::query()->where('is_visible', false)->count()],
            'offices' => ['title' => 'Offices', 'description' => 'Office names, addresses and contact details.', 'count' => Office::query()->count(), 'hidden' => Office::query()->where('is_visible', false)->count()],
        ];

        return view('admin.dashboard', ['sections' => $sections, 'lists' => $lists]);
    }

    public function edit(string $section): View
    {
        return view('admin.content', [
            'sectionName' => $section,
            'section' => $this->section($section),
        ]);
    }

    /**
     * Save a section. A field left blank, or set back to its default text, shows the default again.
     */
    public function update(Request $request, string $section): RedirectResponse
    {
        $fields = $this->section($section)['fields'];

        $request->validate(
            collect($fields)->mapWithKeys(fn (array $field, string $name): array => [
                'content.'.$name => $this->rules($field['type'] ?? 'text'),
            ])->all(),
            [],
            collect($fields)->mapWithKeys(fn (array $field, string $name): array => ['content.'.$name => $field['label']])->all(),
        );

        foreach ($fields as $name => $field) {
            $key = $section.'.'.$name;
            $value = ($field['type'] ?? 'text') === 'image'
                ? $this->imageValue($request, $name, $key)
                : $request->input('content.'.$name);

            if (blank($value) || $value === $field['default']) {
                SiteContent::query()->where('key', $key)->delete();
            } else {
                SiteContent::query()->updateOrCreate(['key' => $key], ['value' => $value]);
            }
        }

        SiteContent::forgetSavedValues();

        return redirect()
            ->route('admin.content.edit', $section)
            ->with('status', 'Changes saved. The website now shows the updated content.');
    }

    /**
     * The definition of a section from config/site-content.php, or a 404 page.
     *
     * @return array{title: string, description: string, fields: array<string, array{label: string, type?: string, default: string}>}
     */
    private function section(string $section): array
    {
        $definition = config('site-content.'.$section);

        abort_unless(is_array($definition) && isset($definition['fields']), 404);

        return $definition;
    }

    /**
     * Validation rules for a field type.
     *
     * @return list<string>
     */
    private function rules(string $type): array
    {
        return match ($type) {
            'textarea' => ['nullable', 'string', 'max:5000'],
            'email' => ['nullable', 'string', 'email:rfc', 'max:254'],
            'url' => ['nullable', 'string', 'url:http,https', 'max:255'],
            'image' => ['nullable', 'image', 'mimes:png,jpg,jpeg,webp', 'max:2048'],
            default => ['nullable', 'string', 'max:255'],
        };
    }

    /**
     * The image path to store: a new upload, nothing when reset to the default, or the current image.
     * Uploads are kept in the database so they survive deploys; a replaced upload is deleted.
     */
    private function imageValue(Request $request, string $name, string $key): ?string
    {
        $currentValue = SiteContent::savedValues()[$key] ?? null;
        $upload = $request->file('content.'.$name);

        if ($upload instanceof UploadedFile) {
            StoredImage::deleteForPath($currentValue);

            return StoredImage::fromUpload($upload)->path();
        }

        if ($request->boolean('reset.'.$name)) {
            StoredImage::deleteForPath($currentValue);

            return null;
        }

        return $currentValue;
    }
}
