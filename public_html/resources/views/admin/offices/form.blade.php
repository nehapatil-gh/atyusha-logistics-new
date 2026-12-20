@extends('admin.panel')

@section('title', $record->exists ? 'Edit office' : 'Add office')

@section('content')
    @include('admin.records.form-header', ['list' => 'offices', 'listTitle' => 'Offices', 'heading' => $record->exists ? 'Edit '.$record->name : 'Add office', 'intro' => 'Each office shows as its own column in the Contact section.'])

    <form method="POST" action="{{ $record->exists ? route('admin.offices.update', $record) : route('admin.offices.store') }}" novalidate>
        @csrf
        @if ($record->exists)
            @method('PUT')
        @endif

        <div class="admin-card" style="max-width: 860px">
            @include('admin.records.field', ['field' => 'name', 'label' => 'Office name', 'value' => $record->name, 'required' => true, 'max' => 120, 'help' => 'For example: Head office or Mumbai branch.'])
            @include('admin.records.field', ['field' => 'address', 'label' => 'Address', 'type' => 'textarea', 'value' => $record->address, 'required' => true, 'max' => 500])
            <div class="row g-3 mb-4">
                <div class="col-md-6">@include('admin.records.field', ['field' => 'phone', 'label' => 'Phone number (optional)', 'type' => 'tel', 'value' => $record->phone, 'max' => 25, 'class' => ''])</div>
                <div class="col-md-6">@include('admin.records.field', ['field' => 'email', 'label' => 'Email (optional)', 'type' => 'email', 'value' => $record->email, 'max' => 254, 'class' => ''])</div>
            </div>
            @include('admin.records.order-and-visibility')
        </div>

        @include('admin.records.save-bar', ['list' => 'offices'])
    </form>
@endsection
