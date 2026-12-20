<div class="admin-save-bar" style="max-width: 860px">
    <span class="text-secondary small">Changes appear on the website as soon as you save.</span>
    <div class="d-flex flex-wrap gap-2">
        <a class="btn btn-outline-secondary" href="{{ route('admin.'.$list.'.index') }}">Cancel</a>
        <button class="btn btn-admin px-4" type="submit">{{ $record->exists ? 'Save changes' : 'Add' }}</button>
    </div>
</div>
