@php($inputId = $id ?? $field)
<div class="{{ $class ?? 'mb-4' }}">
    <label class="form-label fw-semibold" for="{{ $inputId }}">{{ $label }}@if ($required ?? false) <span class="text-danger">*</span>@endif</label>
    @if (($type ?? 'text') === 'textarea')
        <textarea class="form-control @error($field) is-invalid @enderror" id="{{ $inputId }}" name="{{ $field }}" rows="{{ $rows ?? 3 }}" maxlength="{{ $max ?? 2000 }}" @isset($help) aria-describedby="{{ $inputId }}-help" @endisset @if ($required ?? false) required @endif>{{ old($field, $value) }}</textarea>
    @else
        <input class="form-control @error($field) is-invalid @enderror" id="{{ $inputId }}" name="{{ $field }}" type="{{ $type ?? 'text' }}" value="{{ old($field, $value) }}" maxlength="{{ $max ?? 255 }}" @isset($help) aria-describedby="{{ $inputId }}-help" @endisset @if ($required ?? false) required @endif>
    @endif
    @error($field)<div class="invalid-feedback">{{ $message }}</div>@enderror
    @isset($help)
        <div class="form-text" id="{{ $inputId }}-help">{{ $help }}</div>
    @endisset
</div>
