@php
    $isHome = request()->routeIs('home');
    $sectionUrl = fn (string $section): string => ($isHome ? '' : route('home')).'#'.$section;
@endphp

<header class="site-header">
    <div class="container site-header__inner">
        <a class="brand" href="{{ $sectionUrl('home') }}" aria-label="@content('general.site_name') home">
            <x-brand-logo class="site-logo" />
        </a>

        <button class="nav-toggle" type="button" aria-label="Open menu" aria-expanded="false" aria-controls="primary-navigation" data-nav-toggle>
            <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
                <path d="M4 7h16M4 12h16M4 17h16" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" />
            </svg>
        </button>

        <nav class="primary-navigation" id="primary-navigation" aria-label="Main navigation" data-primary-navigation data-scrollspy="page">
            <ul class="primary-navigation__links">
                <li><a href="{{ $sectionUrl('home') }}"@if ($isHome) aria-current="page"@endif>@content('navigation.home')</a></li>
                <li><a href="{{ $sectionUrl('about') }}">@content('navigation.about')</a></li>
                <li><a href="{{ $sectionUrl('services') }}">@content('navigation.services')</a></li>
                <li><a href="{{ $sectionUrl('fleet') }}">@content('navigation.fleet')</a></li>
                <li><a href="{{ $sectionUrl('operations') }}">@content('navigation.operations')</a></li>
                <li><a href="{{ $sectionUrl('clients') }}">@content('navigation.clients')</a></li>
                <li><a href="{{ $sectionUrl('contact') }}">@content('navigation.contact')</a></li>
            </ul>
        </nav>

        <a class="site-header__cta" href="{{ $sectionUrl('contact') }}">@content('navigation.cta') <span aria-hidden="true">↗</span></a>
    </div>
</header>
