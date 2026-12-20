<div class="fw-semibold">{{ $record->name }}</div>
<div class="small text-secondary">{{ $record->address }}</div>
@if ($record->phone || $record->email)
    <div class="small text-secondary">{{ collect([$record->phone, $record->email])->filter()->implode(' · ') }}</div>
@endif
