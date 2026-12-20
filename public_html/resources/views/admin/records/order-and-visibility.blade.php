<div class="row g-3">
    <div class="col-sm-5 col-md-4">
        <label class="form-label fw-semibold" for="position">Display order</label>
        <input class="form-control @error('position') is-invalid @enderror" id="position" name="position" type="number" min="1" max="9999" value="{{ old('position', $position) }}" aria-describedby="position-help">
        @error('position')<div class="invalid-feedback">{{ $message }}</div>@enderror
        <div class="form-text" id="position-help">1 is shown first. The others move along to make room.</div>
    </div>
    <div class="col-sm-7 col-md-8 d-flex align-items-center">
        <div class="form-check form-switch mt-sm-3">
            <input type="hidden" name="is_visible" value="0">
            <input class="form-check-input" id="is_visible" name="is_visible" type="checkbox" role="switch" value="1" @checked(old('is_visible', $record->is_visible))>
            <label class="form-check-label" for="is_visible">Show on the website</label>
        </div>
    </div>
</div>
