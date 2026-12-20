@extends('admin.panel')

@section('title', $record->exists ? 'Edit service' : 'Add service')

@section('content')
    @include('admin.records.form-header', ['list' => 'services', 'listTitle' => 'Services', 'heading' => $record->exists ? 'Edit '.$record->title : 'Add service'])

    <form method="POST" action="{{ $record->exists ? route('admin.services.update', $record) : route('admin.services.store') }}" enctype="multipart/form-data" novalidate>
        @csrf
        @if ($record->exists)
            @method('PUT')
        @endif

        <div class="admin-card mb-4" style="max-width: 860px">
            <h2 class="h5 mb-3">Service</h2>
            <div class="row g-3 mb-1">
                <div class="col-md-7">@include('admin.records.field', ['field' => 'title', 'label' => 'Service name', 'value' => $record->title, 'required' => true, 'max' => 120, 'help' => 'Also a choice in the quotation form.', 'class' => ''])</div>
                <div class="col-md-5">@include('admin.records.field', ['field' => 'tag', 'label' => 'Tag on the photo', 'value' => $record->tag, 'max' => 60, 'class' => ''])</div>
            </div>
            <div class="mt-3">@include('admin.records.field', ['field' => 'description', 'label' => 'Description', 'type' => 'textarea', 'value' => $record->description, 'required' => true, 'rows' => 4])</div>
            @include('admin.records.field', ['field' => 'points', 'label' => 'Key points', 'type' => 'textarea', 'value' => implode("\n", $record->points ?? []), 'rows' => 3, 'help' => 'One per line, up to 6.'])
            <div class="row g-3">
                <div class="col-md-6">@include('admin.records.field', ['field' => 'vehicles', 'label' => 'Typical vehicles', 'value' => $record->vehicles, 'max' => 120, 'class' => ''])</div>
                <div class="col-md-6">@include('admin.records.field', ['field' => 'cta_label', 'label' => 'Link text', 'value' => $record->cta_label, 'max' => 60, 'help' => 'For example: Request a quote.', 'class' => ''])</div>
            </div>
            <div class="mt-4">@include('admin.records.field', ['field' => 'link', 'label' => 'Link address', 'value' => $record->link, 'help' => 'Leave empty to open the quotation form with this service chosen. Or enter #section, /page or a full https:// address.'])</div>
        </div>

        <div class="admin-card mb-4" style="max-width: 860px">
            <h2 class="h5 mb-3">Photo</h2>
            <div class="d-flex flex-wrap align-items-start gap-3 mb-3">
                @if (\App\Models\StoredImage::exists($record->image_path))
                    <img src="{{ asset($record->image_path) }}" alt="Current photo" class="border rounded" style="width: 180px; height: 120px; object-fit: cover">
                @endif
                <div class="flex-grow-1">
                    <label class="form-label fw-semibold" for="image">{{ $record->exists ? 'Replace photo' : 'Photo' }}@unless ($record->exists) <span class="text-danger">*</span>@endunless</label>
                    <input class="form-control @error('image') is-invalid @enderror" id="image" name="image" type="file" accept="image/png,image/jpeg,image/webp" aria-describedby="image-help">
                    @error('image')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    <div class="form-text" id="image-help">PNG, JPG or WebP, up to 2 MB. A landscape photo about 1600 × 1000 works best.@if ($record->exists) Leave empty to keep the current photo.@endif</div>
                </div>
            </div>
            @include('admin.records.field', ['field' => 'image_alt', 'label' => 'Photo description for screen readers and search engines', 'value' => $record->image_alt, 'class' => 'mb-0'])
        </div>

        <div class="admin-card mb-4" style="max-width: 860px">
            <h2 class="h5 mb-1">SEO</h2>
            <p class="text-secondary small">Used in the search engine data for this service. Empty fields use the service name and description.</p>
            @include('admin.records.field', ['field' => 'slug', 'label' => 'Slug', 'value' => $record->slug, 'max' => 80, 'help' => 'Letters, numbers and dashes. The service\'s link on the page is /#slug. Leave empty to make one from the name.'])
            @include('admin.records.field', ['field' => 'seo_title', 'label' => 'SEO title', 'value' => $record->seo_title, 'max' => 120])
            @include('admin.records.field', ['field' => 'seo_description', 'label' => 'SEO description', 'type' => 'textarea', 'value' => $record->seo_description, 'max' => 300, 'rows' => 2])
            @include('admin.records.field', ['field' => 'seo_keywords', 'label' => 'SEO keywords, separated by commas', 'value' => $record->seo_keywords, 'max' => 300, 'class' => 'mb-0'])
        </div>

        <div class="admin-card" style="max-width: 860px">
            @include('admin.records.order-and-visibility')
        </div>

        @include('admin.records.save-bar', ['list' => 'services'])
    </form>
@endsection
