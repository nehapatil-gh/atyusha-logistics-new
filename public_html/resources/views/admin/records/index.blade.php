@extends('admin.panel')

@section('title', $page['title'])

@section('content')
    <header class="mb-4">
        <h1 class="h3 mb-1">{{ $page['title'] }}</h1>
        <p class="text-secondary mb-0">{{ $page['description'] }} Drag a row, or change its number and save, to reorder. Hidden items stay here so you can show them again.</p>
    </header>

    @foreach ($groups as $group)
        @php($groupId = $name.'-'.$loop->iteration)
        <section class="mb-5" aria-labelledby="{{ $groupId }}-title">
            <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
                <h2 class="h5 mb-0" id="{{ $groupId }}-title">{{ $group['title'] }} <span class="badge text-bg-light border fw-normal">{{ $group['records']->count() }}</span></h2>
                <a class="btn btn-admin" href="{{ $group['createUrl'] }}">{{ $group['createLabel'] }}</a>
            </div>

            @if ($group['records']->isEmpty())
                <div class="admin-card text-secondary">Nothing here yet. The website leaves this out until you add one.</div>
            @else
                <form method="POST" action="{{ route('admin.'.$name.'.reorder') }}" data-reorder-form>
                    @csrf
                    @method('PUT')

                    <div class="admin-card p-0">
                        <div class="table-responsive">
                            <table class="table align-middle mb-0">
                                <thead>
                                    <tr>
                                        <th scope="col" class="ps-4" style="width: 8.5rem">Order</th>
                                        <th scope="col">Details</th>
                                        <th scope="col">Website</th>
                                        <th scope="col" class="text-end pe-4">Actions</th>
                                    </tr>
                                </thead>
                                <tbody data-reorder-list>
                                    @foreach ($group['records'] as $record)
                                        <tr data-reorder-item draggable="true" @class(['table-light' => ! $record->is_visible])>
                                            <td class="ps-4">
                                                <div class="d-flex align-items-center gap-2">
                                                    <span class="admin-drag-handle" title="Drag to reorder" aria-hidden="true">⋮⋮</span>
                                                    <label class="visually-hidden" for="position-{{ $groupId }}-{{ $record->id }}">Position</label>
                                                    <input class="form-control form-control-sm" style="width: 4.5rem" id="position-{{ $groupId }}-{{ $record->id }}" name="positions[{{ $record->id }}]" type="number" min="1" max="9999" value="{{ $loop->iteration }}" required data-reorder-position>
                                                </div>
                                            </td>
                                            <td>@include('admin.'.$name.'.row', ['record' => $record])</td>
                                            <td>
                                                @if ($record->is_visible)
                                                    <span class="badge text-bg-success">Shown</span>
                                                @else
                                                    <span class="badge text-bg-secondary">Hidden</span>
                                                @endif
                                            </td>
                                            <td class="text-end pe-4 text-nowrap">
                                                <a class="btn btn-sm btn-outline-secondary" href="{{ route('admin.'.$name.'.edit', $record) }}">Edit</a>
                                                <button class="btn btn-sm btn-outline-secondary" type="submit" form="visibility-{{ $groupId }}-{{ $record->id }}">{{ $record->is_visible ? 'Hide' : 'Show' }}</button>
                                                <button class="btn btn-sm btn-outline-danger" type="submit" form="delete-{{ $groupId }}-{{ $record->id }}">Delete</button>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <div class="d-flex justify-content-end mt-2">
                        <button class="btn btn-outline-secondary btn-sm" type="submit">Save order</button>
                    </div>
                </form>

                @foreach ($group['records'] as $record)
                    <form id="visibility-{{ $groupId }}-{{ $record->id }}" method="POST" action="{{ route('admin.'.$name.'.visibility', $record) }}" hidden>
                        @csrf
                        @method('PATCH')
                    </form>
                    <form id="delete-{{ $groupId }}-{{ $record->id }}" method="POST" action="{{ route('admin.'.$name.'.destroy', $record) }}" data-confirm="Delete this item permanently? This cannot be undone. To remove it from the website but keep it, choose Hide instead." hidden>
                        @csrf
                        @method('DELETE')
                    </form>
                @endforeach
            @endif
        </section>
    @endforeach
@endsection
