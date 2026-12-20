@extends('admin.panel')

@section('title', $record->exists ? 'Edit client' : 'Add client')

@section('content')
    @include('admin.records.form-header', ['list' => 'clients', 'listTitle' => 'Clients', 'heading' => $record->exists ? 'Edit '.$record->name : 'Add client'])

    <form method="POST" action="{{ $record->exists ? route('admin.clients.update', $record) : route('admin.clients.store') }}" enctype="multipart/form-data" novalidate>
        @csrf
        @if ($record->exists)
            @method('PUT')
        @endif

        <div class="admin-card" style="max-width: 860px">
            @include('admin.records.field', ['field' => 'name', 'label' => 'Client name', 'value' => $record->name, 'required' => true, 'max' => 120, 'help' => 'Shown in place of a logo, and read out by screen readers.'])

            <div class="d-flex flex-wrap align-items-start gap-3 mb-4">
                @if ($record->hasLogo())
                    <img src="{{ asset($record->logo_path) }}" alt="Current logo" class="border rounded p-2 bg-light" style="max-width: 180px; max-height: 90px; object-fit: contain">
                @endif
                <div class="flex-grow-1">
                    <label class="form-label fw-semibold" for="logo">{{ $record->hasLogo() ? 'Replace logo' : 'Logo' }}</label>
                    <input class="form-control @error('logo') is-invalid @enderror" id="logo" name="logo" type="file" accept="image/png,image/jpeg,image/webp" aria-describedby="logo-help">
                    @error('logo')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    <div class="form-text" id="logo-help">PNG, JPG or WebP, up to 2 MB. A transparent PNG looks best.</div>
                    @if ($record->logo_path)
                        <div class="form-check mt-2">
                            <input class="form-check-input" id="remove_logo" name="remove_logo" type="checkbox" value="1">
                            <label class="form-check-label" for="remove_logo">Remove the logo and show the name instead</label>
                        </div>
                    @endif
                </div>
            </div>

            <div class="form-check mb-4">
                <input class="form-check-input" id="is_large" name="is_large" type="checkbox" value="1" @checked(old('is_large', $record->is_large))>
                <label class="form-check-label" for="is_large">Show this logo larger (for small or detailed logos)</label>
            </div>

            @include('admin.records.order-and-visibility')
        </div>

        @include('admin.records.save-bar', ['list' => 'clients'])
    </form>
@endsection
