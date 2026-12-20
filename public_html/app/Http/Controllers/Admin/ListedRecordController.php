<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Concerns\HasDisplayOrder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\View\View;

/**
 * Shared admin pages for website lists an admin can add to, edit, hide, delete and reorder.
 * Each list's records use HasDisplayOrder; its views live in resources/views/admin/{name}.
 *
 * @template TRecord of Model
 */
abstract class ListedRecordController extends Controller
{
    /**
     * A position after every other record: a new record without a position goes last.
     */
    private const LAST_POSITION = 9999;

    /**
     * The model class of the list.
     *
     * @return class-string<TRecord>
     */
    abstract protected function model(): string;

    /**
     * The route and view name of the list, such as "services".
     */
    abstract protected function name(): string;

    /**
     * The title and description of the list page.
     *
     * @return array{title: string, description: string}
     */
    abstract protected function page(): array;

    /**
     * How a record is named in messages, such as "Service “Full Truck Load”".
     *
     * @param  TRecord  $record
     */
    abstract protected function describe(Model $record): string;

    /**
     * Validation rules for the record's own fields.
     *
     * @param  TRecord  $record
     * @return array<string, list<mixed>>
     */
    abstract protected function rules(Request $request, Model $record): array;

    /**
     * Copy the validated input onto the record.
     *
     * @param  TRecord  $record
     * @param  array<string, mixed>  $validated
     */
    abstract protected function fill(Model $record, array $validated, Request $request): void;

    /**
     * The groups shown on the list page, each with its own order.
     *
     * @return list<array{title: string, records: Collection<int, TRecord>, createUrl: string, createLabel: string}>
     */
    protected function groups(): array
    {
        return [[
            'title' => $this->page()['title'],
            'records' => $this->model()::query()->ordered()->get(),
            'createUrl' => route('admin.'.$this->name().'.create'),
            'createLabel' => 'Add new',
        ]];
    }

    /**
     * A new, unsaved record for the create form.
     *
     * @return TRecord
     */
    protected function newRecord(Request $request): Model
    {
        return new ($this->model());
    }

    /**
     * Clean up anything the record owns, such as uploaded images, before it is deleted.
     *
     * @param  TRecord  $record
     */
    protected function deleting(Model $record): void {}

    public function index(): View
    {
        return view('admin.records.index', [
            'name' => $this->name(),
            'page' => $this->page(),
            'groups' => $this->groups(),
        ]);
    }

    public function create(Request $request): View
    {
        $record = $this->newRecord($request);
        $record->is_visible = true;

        return view('admin.'.$this->name().'.form', [
            'record' => $record,
            'position' => $record->displayOrderSiblings()->count() + 1,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $record = $this->newRecord($request);
        $validated = $request->validate($this->rules($request, $record) + $this->orderRules());

        $this->fill($record, $validated, $request);
        $record->is_visible = $request->boolean('is_visible');
        $record->sort_order = self::LAST_POSITION;
        $record->save();
        $record->moveToPosition((int) ($validated['position'] ?? self::LAST_POSITION));

        return redirect()->route('admin.'.$this->name().'.index')
            ->with('status', $this->describe($record).' added. The website now shows the change.');
    }

    public function edit(string $record): View
    {
        $record = $this->find($record);

        return view('admin.'.$this->name().'.form', [
            'record' => $record,
            'position' => $this->positionOf($record),
        ]);
    }

    public function update(Request $request, string $record): RedirectResponse
    {
        $record = $this->find($record);
        $validated = $request->validate($this->rules($request, $record) + $this->orderRules());

        $this->fill($record, $validated, $request);
        $record->is_visible = $request->boolean('is_visible');
        $record->save();

        if (isset($validated['position']) && (int) $validated['position'] !== $this->positionOf($record)) {
            $record->moveToPosition((int) $validated['position']);
        }

        return redirect()->route('admin.'.$this->name().'.index')
            ->with('status', $this->describe($record).' saved. The website now shows the change.');
    }

    /**
     * Show or hide a record on the website. A hidden record stays here to show again later.
     */
    public function visibility(string $record): RedirectResponse
    {
        $record = $this->find($record);
        $record->is_visible = ! $record->is_visible;
        $record->save();

        return redirect()->route('admin.'.$this->name().'.index')
            ->with('status', $this->describe($record).($record->is_visible ? ' is shown on the website again.' : ' is hidden from the website. It stays here so you can show it again.'));
    }

    /**
     * Save the order of a list from its position numbers. A record given a
     * new number goes before the record that already had that number.
     */
    public function reorder(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'positions' => ['required', 'array'],
            'positions.*' => ['required', 'integer', 'min:1', 'max:9999'],
        ], [], ['positions.*' => 'position']);

        $positions = $validated['positions'];
        $first = $this->model()::query()->whereKey(array_keys($positions))->first();
        abort_if($first === null, 404);

        $siblings = $first->displayOrderSiblings()->ordered()->pluck('id')->values();
        $order = $siblings->map(fn (int|string $id, int $index): array => [
            'id' => (int) $id,
            'position' => (int) ($positions[$id] ?? $index + 1),
            'moved' => isset($positions[$id]) && (int) $positions[$id] !== $index + 1,
            'index' => $index,
        ])->sortBy([['position', 'asc'], ['moved', 'desc'], ['index', 'asc']]);

        $this->model()::saveDisplayOrder($order->pluck('id')->all());

        return redirect()->route('admin.'.$this->name().'.index')
            ->with('status', 'Order saved. The website now shows the new order.');
    }

    public function destroy(string $record): RedirectResponse
    {
        $record = $this->find($record);
        $description = $this->describe($record);
        $siblings = $record->displayOrderSiblings();

        $this->deleting($record);
        $record->delete();
        $this->model()::saveDisplayOrder($siblings->ordered()->pluck('id')->all());

        return redirect()->route('admin.'.$this->name().'.index')
            ->with('status', $description.' deleted.');
    }

    /**
     * @return TRecord
     */
    protected function find(string $id): Model
    {
        return $this->model()::query()->findOrFail($id);
    }

    /**
     * @param  TRecord  $record
     */
    protected function positionOf(Model $record): int
    {
        return $record->displayOrderSiblings()->ordered()->pluck('id')->search($record->getKey()) + 1;
    }

    /**
     * @return array<string, list<string>>
     */
    private function orderRules(): array
    {
        return [
            'position' => ['nullable', 'integer', 'min:1', 'max:9999'],
            'is_visible' => ['nullable', 'boolean'],
        ];
    }

    /**
     * Validation rules for an uploaded image.
     *
     * @return list<string>
     */
    protected function imageRules(bool $required): array
    {
        return [$required ? 'required' : 'nullable', 'image', 'mimes:png,jpg,jpeg,webp', 'max:2048'];
    }
}
