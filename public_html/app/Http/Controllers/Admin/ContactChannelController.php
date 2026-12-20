<?php

namespace App\Http\Controllers\Admin;

use App\Models\ContactChannel;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

/**
 * @extends ListedRecordController<ContactChannel>
 */
class ContactChannelController extends ListedRecordController
{
    public const PHONE_PATTERN = '/^\+?[\d\s().-]{6,25}$/';

    protected function model(): string
    {
        return ContactChannel::class;
    }

    protected function name(): string
    {
        return 'contacts';
    }

    protected function page(): array
    {
        return [
            'title' => 'Phones & emails',
            'description' => 'Each phone number and email address shows as its own entry in the Contact section and the footer.',
        ];
    }

    protected function groups(): array
    {
        return [
            [
                'title' => 'Phone numbers',
                'records' => ContactChannel::query()->where('type', 'phone')->ordered()->get(),
                'createUrl' => route('admin.contacts.create', ['type' => 'phone']),
                'createLabel' => 'Add phone number',
            ],
            [
                'title' => 'Email addresses',
                'records' => ContactChannel::query()->where('type', 'email')->ordered()->get(),
                'createUrl' => route('admin.contacts.create', ['type' => 'email']),
                'createLabel' => 'Add email address',
            ],
        ];
    }

    protected function newRecord(Request $request): Model
    {
        return new ContactChannel(['type' => $request->input('type') === 'email' ? 'email' : 'phone']);
    }

    protected function describe(Model $record): string
    {
        return ($record->type === 'email' ? 'Email address ' : 'Phone number ').$record->value;
    }

    protected function rules(Request $request, Model $record): array
    {
        $type = $record->exists ? $record->type : $request->input('type');

        return [
            'type' => [Rule::requiredIf(! $record->exists), Rule::in(array_keys(ContactChannel::TYPES))],
            'label' => ['nullable', 'string', 'max:60'],
            'value' => $type === 'email'
                ? ['required', 'string', 'email:rfc', 'max:254']
                : ['required', 'string', 'regex:'.self::PHONE_PATTERN],
        ];
    }

    protected function fill(Model $record, array $validated, Request $request): void
    {
        if (! $record->exists) {
            $record->type = $validated['type'];
        }

        $record->label = $validated['label'] ?? null;
        $record->value = trim($validated['value']);
    }
}
