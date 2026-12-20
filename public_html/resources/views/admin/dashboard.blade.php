@extends('admin.panel')

@section('title', 'Dashboard')

@section('content')
    <header class="mb-4">
        <h1 class="h3 mb-1">Website lists</h1>
        <p class="text-secondary mb-0">Items you can add, hide, delete and reorder.</p>
    </header>

    <div class="row g-3 mb-5">
        @foreach ($lists as $list => $summary)
            <div class="col-12 col-md-6 col-xl-3">
                <a class="admin-card d-flex flex-column h-100 text-reset text-decoration-none" href="{{ route('admin.'.$list.'.index') }}">
                    <h3 class="h5 mb-1">{{ $summary['title'] }}</h3>
                    <p class="text-secondary small flex-grow-1">{{ $summary['description'] }}</p>
                    <p class="small mb-0">
                        {{ $summary['count'] }} {{ $summary['count'] === 1 ? 'item' : 'items' }}
                        @if ($summary['hidden'] > 0)
                            <span class="badge text-bg-secondary ms-1">{{ $summary['hidden'] }} hidden</span>
                        @endif
                    </p>
                </a>
            </div>
        @endforeach
    </div>

    <header class="mb-4">
        <h2 class="h3 mb-1">Website content</h2>
        <p class="text-secondary mb-0">Choose a section to edit its text. Anything you clear goes back to the original wording, so the website never shows an empty space.</p>
    </header>

    <div class="row g-3">
        @foreach ($sections as $name => $section)
            <div class="col-12 col-md-6 col-xl-4">
                <a class="admin-card d-flex flex-column h-100 text-reset text-decoration-none" href="{{ route('admin.content.edit', $name) }}">
                    <h3 class="h5 mb-1">{{ $section['title'] }}</h3>
                    <p class="text-secondary small flex-grow-1">{{ $section['description'] }}</p>
                    <p class="small mb-0">
                        {{ $section['fieldCount'] }} fields
                        @if ($section['changedCount'] > 0)
                            <span class="badge text-bg-warning ms-1">{{ $section['changedCount'] }} edited</span>
                        @endif
                    </p>
                </a>
            </div>
        @endforeach
    </div>
@endsection
