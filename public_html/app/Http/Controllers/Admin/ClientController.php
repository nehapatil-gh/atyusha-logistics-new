<?php

namespace App\Http\Controllers\Admin;

use App\Models\Client;
use App\Models\StoredImage;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;

/**
 * @extends ListedRecordController<Client>
 */
class ClientController extends ListedRecordController
{
    protected function model(): string
    {
        return Client::class;
    }

    protected function name(): string
    {
        return 'clients';
    }

    protected function page(): array
    {
        return [
            'title' => 'Clients',
            'description' => 'The partner logos that scroll across the Clients section. A client without a logo shows its name.',
        ];
    }

    protected function describe(Model $record): string
    {
        return 'Client “'.$record->name.'”';
    }

    protected function rules(Request $request, Model $record): array
    {
        return [
            'name' => ['required', 'string', 'max:120'],
            'logo' => $this->imageRules(false),
            'remove_logo' => ['nullable', 'boolean'],
            'is_large' => ['nullable', 'boolean'],
        ];
    }

    protected function fill(Model $record, array $validated, Request $request): void
    {
        $record->name = $validated['name'];
        $record->is_large = $request->boolean('is_large');
        $upload = $request->file('logo');

        if ($upload instanceof UploadedFile) {
            StoredImage::deleteForPath($record->logo_path);
            $logo = StoredImage::fromUpload($upload);
            $record->fill(['logo_path' => $logo->path(), 'logo_width' => $logo->width, 'logo_height' => $logo->height]);
        } elseif ($request->boolean('remove_logo')) {
            StoredImage::deleteForPath($record->logo_path);
            $record->fill(['logo_path' => null, 'logo_width' => null, 'logo_height' => null]);
        }
    }

    protected function deleting(Model $record): void
    {
        StoredImage::deleteForPath($record->logo_path);
    }
}
