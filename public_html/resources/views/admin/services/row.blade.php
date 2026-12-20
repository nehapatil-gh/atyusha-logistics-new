<div class="d-flex align-items-center gap-3">
    @if (\App\Models\StoredImage::exists($record->image_path))
        <img src="{{ asset($record->image_path) }}" alt="" width="72" height="48" class="rounded flex-shrink-0" style="object-fit: cover">
    @endif
    <div>
        <div class="fw-semibold">{{ $record->title }}</div>
        <div class="small text-secondary">{{ $record->tag }} · #{{ $record->slug }}</div>
    </div>
</div>
