@extends('admin.panel')

@php($isEmail = $record->type === 'email')
@php($kind = $isEmail ? 'email address' : 'phone number')

@section('title', ($record->exists ? 'Edit ' : 'Add ').$kind)

@section('content')
    @include('admin.records.form-header', ['list' => 'contacts', 'listTitle' => 'Phones & emails', 'heading' => $record->exists ? 'Edit '.$record->value : 'Add '.$kind, 'intro' => 'Shown as its own entry in the Contact section and the footer.'])

    <form method="POST" action="{{ $record->exists ? route('admin.contacts.update', $record) : route('admin.contacts.store') }}" novalidate>
        @csrf
        @if ($record->exists)
            @method('PUT')
        @else
            <input type="hidden" name="type" value="{{ $record->type }}">
        @endif

        <div class="admin-card" style="max-width: 860px">
            @include('admin.records.field', ['field' => 'value', 'label' => ucfirst($kind), 'type' => $isEmail ? 'email' : 'tel', 'value' => $record->value, 'required' => true, 'help' => $isEmail ? 'For example: info@example.com' : 'For example: +91 98503 52058'])
            @include('admin.records.field', ['field' => 'label', 'label' => 'Heading (optional)', 'value' => $record->label, 'max' => 60, 'help' => 'For example: Sales or Operations. Without one, the heading is "'.\App\Models\SiteContent::text($isEmail ? 'contact.email_heading' : 'contact.phone_heading').'".'])
            @include('admin.records.order-and-visibility')
        </div>

        @include('admin.records.save-bar', ['list' => 'contacts'])
    </form>
@endsection
