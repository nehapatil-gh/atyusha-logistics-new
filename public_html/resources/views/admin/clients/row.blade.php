<div class="d-flex align-items-center gap-3">
    @if ($record->hasLogo())
        <img src="{{ asset($record->logo_path) }}" alt="" width="80" height="40" class="flex-shrink-0" style="object-fit: contain">
    @else
        <span class="badge text-bg-light border fw-normal">No logo: name shown</span>
    @endif
    <span class="fw-semibold">{{ $record->name }}</span>
</div>
