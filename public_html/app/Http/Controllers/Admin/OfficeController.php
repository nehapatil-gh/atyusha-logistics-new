<?php

namespace App\Http\Controllers\Admin;

use App\Models\Office;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

/**
 * @extends ListedRecordController<Office>
 */
class OfficeController extends ListedRecordController
{
    protected function model(): string
    {
        return Office::class;
    }

    protected function name(): string
    {
        return 'offices';
    }

    protected function page(): array
    {
        return [
            'title' => 'Offices',
            'description' => 'Each office shows as its own column in the Contact section, with its address, phone number and email.',
        ];
    }

    protected function describe(Model $record): string
    {
        return 'Office “'.$record->name.'”';
    }

    protected function rules(Request $request, Model $record): array
    {
        return [
            'name' => ['required', 'string', 'max:120'],
            'address' => ['required', 'string', 'max:500'],
            'phone' => ['nullable', 'string', 'regex:'.ContactChannelController::PHONE_PATTERN],
            'email' => ['nullable', 'string', 'email:rfc', 'max:254'],
        ];
    }

    protected function fill(Model $record, array $validated, Request $request): void
    {
        $record->fill([
            'name' => $validated['name'],
            'address' => $validated['address'],
            'phone' => $validated['phone'] ?? null,
            'email' => $validated['email'] ?? null,
        ]);
    }
}
