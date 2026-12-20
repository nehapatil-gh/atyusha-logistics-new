@extends('admin.layout')

@section('body')
    <div class="admin-shell">
        <aside class="admin-sidebar">
            <a class="admin-brand" href="{{ route('admin.dashboard') }}">
                <img src="{{ asset(\App\Models\SiteContent::text('general.logo_image')) }}" alt="">
                <span>@content('general.site_name')<small>Content admin</small></span>
            </a>

            <nav aria-label="Admin">
                <ul class="admin-nav">
                    <li><a href="{{ route('admin.dashboard') }}" @if (request()->routeIs('admin.dashboard')) aria-current="page" @endif>Dashboard</a></li>
                    <li class="admin-nav__label" aria-hidden="true">Website lists</li>
                    @foreach (['services' => 'Services', 'clients' => 'Clients', 'contacts' => 'Phones & emails', 'offices' => 'Offices'] as $list => $listTitle)
                        <li><a href="{{ route('admin.'.$list.'.index') }}" @if (request()->routeIs('admin.'.$list.'.*')) aria-current="page" @endif>{{ $listTitle }}</a></li>
                    @endforeach
                    <li class="admin-nav__label" aria-hidden="true">Website content</li>
                    @foreach (config('site-content') as $name => $navSection)
                        <li><a href="{{ route('admin.content.edit', $name) }}" @if (request()->route('section') === $name) aria-current="page" @endif>{{ $navSection['title'] }}</a></li>
                    @endforeach
                    <li class="admin-nav__label" aria-hidden="true">Account</li>
                    <li><a href="{{ route('admin.users.index') }}" @if (request()->routeIs('admin.users.*')) aria-current="page" @endif>Admin users</a></li>
                    <li><a href="{{ route('admin.settings.edit') }}" @if (request()->routeIs('admin.settings.*')) aria-current="page" @endif>Settings</a></li>
                </ul>
            </nav>

            <div class="admin-sidebar__footer">
                <a class="btn btn-outline-light btn-sm" href="{{ route('home') }}" target="_blank" rel="noopener">View website</a>
                <form method="POST" action="{{ route('admin.logout') }}">
                    @csrf
                    <button class="btn btn-link btn-sm link-light text-decoration-none w-100" type="submit">Sign out {{ auth()->user()->email }}</button>
                </form>
            </div>
        </aside>

        <main class="admin-main">
            @if (session('status'))
                <div class="alert alert-success" role="status">{{ session('status') }}</div>
            @endif

            @if ($errors->any())
                <div class="alert alert-danger" role="alert">
                    <p class="fw-semibold mb-1">Nothing was saved. Please correct the following:</p>
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')
        </main>
    </div>
@endsection
