@extends('layouts.app')

@section('canonical_url', route('home'))

@php
    $heroVideo = 'videos/hero-truck.mp4';
    $heroPoster = 'images/atyusha-branded/hero-truck-poster.webp';
@endphp

@push('structured_data')
    @php
        $organizationSchema = [
            '@context' => 'https://schema.org',
            '@type' => 'LocalBusiness',
            '@id' => url('/').'#organization',
            'name' => \App\Models\SiteContent::text('general.site_name'),
            'url' => url('/'),
            'logo' => asset('images/atyusha-logo.jpg'),
            'image' => asset($heroPoster),
            'description' => 'Road freight and transportation company in Ranjangaon Ganpati, Pune, coordinating full truck load, part truck load, primary and secondary transportation and last-mile delivery for manufacturing, FMCG, industrial and corporate businesses.',
            'foundingDate' => '2015',
            'email' => \App\Models\ContactChannel::forWebsite('email')->first()?->value,
            'telephone' => \App\Models\ContactChannel::forWebsite('phone')->first()?->value,
            'address' => [
                '@type' => 'PostalAddress',
                'streetAddress' => 'Office No. 39, Mahaganapati Vyapar Sankul',
                'addressLocality' => 'Ranjangaon Ganpati, Pune',
                'addressRegion' => 'Maharashtra',
                'postalCode' => '412209',
                'addressCountry' => 'IN',
            ],
            'hasOfferCatalog' => [
                '@type' => 'OfferCatalog',
                'name' => 'Transport services',
                'itemListElement' => \App\Models\Service::forWebsite()->map(fn (\App\Models\Service $service): array => array_filter([
                    '@type' => 'Offer',
                    'itemOffered' => array_filter([
                        '@type' => 'Service',
                        'name' => $service->seo_title ?: $service->title,
                        'description' => $service->seo_description ?: $service->description,
                        'url' => route('home').'#'.$service->slug,
                        'image' => \App\Models\StoredImage::exists($service->image_path) ? asset($service->image_path) : null,
                        'keywords' => $service->seo_keywords,
                    ]),
                ]))->values()->all(),
            ],
            'areaServed' => [
                ['@type' => 'City', 'name' => 'Pune'],
                ['@type' => 'State', 'name' => 'Maharashtra'],
                ['@type' => 'Country', 'name' => 'India'],
            ],
        ];
        $organizationSchema = array_filter($organizationSchema, fn (mixed $value): bool => $value !== null);
    @endphp
    <script type="application/ld+json">{!! json_encode($organizationSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) !!}</script>
@endpush

@push('head')
    <link rel="preload" as="image" href="{{ asset($heroPoster) }}" fetchpriority="high">
@endpush

@section('content')
    <div class="home-page">
        <div class="scroll-progress" aria-hidden="true" data-scroll-progress></div>

        <section class="hero-video" id="home" aria-label="ATYUSHA LOGISTICS LLP fleet" data-hero-video>
            <video
                class="hero-video__media"
                autoplay
                muted
                playsinline
                preload="metadata"
                poster="{{ asset($heroPoster) }}"
                aria-label="ATYUSHA LOGISTICS LLP branded trucks lined up at a loading bay"
            >
                <source src="{{ asset($heroVideo) }}" type="video/mp4">
            </video>
            <div class="hero-video__shade" aria-hidden="true"></div>
            <a class="hero-video__next" href="#hero-intro" data-hero-video-next>
                <span class="hero-video__next-label">@content('hero.video_prompt')</span>
                <span class="hero-video__next-icon" aria-hidden="true">
                    <svg viewBox="0 0 20 20" fill="none"><path d="M10 3v13m-5-5 5 5 5-5" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" /></svg>
                </span>
            </a>
        </section>

        <section class="hero hero-cine" id="hero-intro" aria-labelledby="hero-title">
            <div class="hero-cine__glow" aria-hidden="true"></div>
            <div class="hero-cine__grain" aria-hidden="true"></div>
            <span class="hero__beam" aria-hidden="true"></span>
            <div class="container hero__inner">
                <div class="hero__copy">
                    <p class="eyebrow">@content('hero.eyebrow')</p>
                    <h1 id="hero-title">@content('hero.title') <span class="hero__accent">@content('hero.title_accent')</span></h1>
                    <p class="hero__description">@content('hero.description')</p>
                    <div class="hero__actions">
                        <a class="button button--accent" href="#contact">@content('hero.primary_button')</a>
                        <a class="button button--outline-light" href="#services">
                            @content('hero.secondary_button')
                            <svg viewBox="0 0 20 20" fill="none" aria-hidden="true"><path d="M10 4v11m-4-4 4 4 4-4" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" /></svg>
                        </a>
                    </div>
                    <div class="hero__location">
                        <svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M19 10.1c0 5-7 10.2-7 10.2S5 15.1 5 10.1a7 7 0 1 1 14 0Z" stroke="currentColor" stroke-width="1.6" /><circle cx="12" cy="10" r="2.2" stroke="currentColor" stroke-width="1.6" /></svg>
                        @content('hero.location')
                    </div>
                </div>
                <div class="hero__established" data-reveal>
                    <span class="hero__established-mark" aria-hidden="true">A</span>
                    <span><strong>@content('hero.established_title')</strong><small>@content('hero.established_text')</small></span>
                </div>
            </div>
        </section>

        <section class="operating-scale" id="operating-scale" aria-labelledby="scale-title">
            <div class="container">
                <div class="operating-scale__panel" data-reveal>
                    <div class="operating-scale__heading" data-reveal>
                        <p class="eyebrow">@content('scale.eyebrow')</p>
                        <h2 class="section-heading" id="scale-title">@content('scale.title')</h2>
                    </div>
                    <div class="operating-scale__cards">
                        @foreach ([1, 2, 3] as $stat)
                            <article class="scale-card" data-reveal>
                                <x-counter-figure class="scale-card__value" :figure="\App\Models\SiteContent::text('scale.stat_'.$stat.'_value')" />
                                <p>@content('scale.stat_'.$stat.'_label')</p>
                            </article>
                        @endforeach
                    </div>
                </div>
            </div>
        </section>

        @include('sections.about')

        @include('sections.services')

        @include('sections.fleet')

        <section class="operations-section" id="operations" aria-labelledby="growth-title">
            <div class="company-growth section">
            <div class="container company-growth__layout">
                <div class="company-growth__heading" data-reveal>
                    <p class="eyebrow">@content('operations.eyebrow')</p>
                    <h2 class="section-heading" id="growth-title">@content('operations.title') <span class="heading-accent">@content('operations.title_accent')</span></h2>
                    <p class="section-intro">@content('operations.intro')</p>
                    <a class="text-link" href="#about">@content('operations.link') <span aria-hidden="true">↗</span></a>
                    <figure class="ops-media" data-reveal="media">
                        <div class="ops-media__frame">
                            <img
                                src="{{ asset('images/atyusha-branded/atyusha-box-truck-yard.webp') }}"
                                srcset="{{ asset('images/atyusha-branded/atyusha-box-truck-yard-960.webp') }} 960w, {{ asset('images/atyusha-branded/atyusha-box-truck-yard.webp') }} 1448w"
                                sizes="(max-width: 991px) 92vw, 440px"
                                alt="ATYUSHA LOGISTICS LLP branded closed-body truck parked at the yard, ready for dispatch."
                                width="1448"
                                height="1086"
                                loading="lazy"
                                decoding="async"
                                data-parallax="0.05"
                            >
                        </div>
                        <figcaption class="ops-media__badge">@content('operations.media_badge')</figcaption>
                    </figure>
                </div>
                <div class="company-growth__principles">
                    <article class="growth-card" data-reveal>
                        <span class="growth-card__number">01</span>
                        <span class="growth-card__icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none"><path d="M12 3.5v16.8M5.5 7.2h13M5.5 7.2 2.8 12h5.4L5.5 7.2Zm13 0-2.7 4.8h5.4l-2.7-4.8ZM5 20.5h14" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" /></svg></span>
                        <h3>@content('operations.principle_1_title')</h3>
                        <p>@content('operations.principle_1_text')</p>
                    </article>
                    <article class="growth-card" data-reveal>
                        <span class="growth-card__number">02</span>
                        <span class="growth-card__icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none"><path d="m12 3.5 7 2.6v5.4c0 4.1-2.7 7.2-7 9-4.3-1.8-7-4.9-7-9V6.1l7-2.6Z" stroke="currentColor" stroke-width="1.6" stroke-linejoin="round" /><path d="m8.8 11.8 2.1 2.1 4.5-4.6" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" /></svg></span>
                        <h3>@content('operations.principle_2_title')</h3>
                        <p>@content('operations.principle_2_text')</p>
                    </article>
                    <article class="growth-card" data-reveal>
                        <span class="growth-card__number">03</span>
                        <span class="growth-card__icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none"><path d="M6.5 3.5h7l4 4v13h-11v-17Z" stroke="currentColor" stroke-width="1.6" stroke-linejoin="round" /><path d="M13.5 3.5v4h4M9 12h6M9 15.5h6m-6 3.5h3" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" /></svg></span>
                        <h3>@content('operations.principle_3_title')</h3>
                        <p>@content('operations.principle_3_text')</p>
                    </article>
                </div>
            </div>
            </div>

            @include('sections.workflow')
        </section>

        <div id="clients" class="clients-section">
        <section class="client-showcase section" aria-labelledby="clients-title">
            <div class="container">
                <div class="client-showcase__heading" data-reveal>
                    <div>
                        <p class="eyebrow">@content('clients.eyebrow')</p>
                        <h2 class="section-heading" id="clients-title">@content('clients.title') <span class="heading-accent">@content('clients.title_accent')</span></h2>
                        <p class="section-intro">@content('clients.intro')</p>
                    </div>
                    <a class="text-link" href="#contact">@content('clients.link') <span aria-hidden="true">↗</span></a>
                </div>
            </div>
            <x-client-partner-marquee direction="right-to-left" variant="homepage" />
        </section>

        <section class="sector-trust" id="sector-trust" aria-labelledby="sector-title">
            <div class="container">
                <div class="sector-trust__panel" data-reveal>
                    <x-route-lines class="sector-trust__routes" />
                    <div class="sector-trust__inner">
                        <p class="eyebrow">@content('clients.sector_eyebrow')</p>
                        <h2 id="sector-title">@content('clients.sector_title') <span class="sector-trust__emphasis">@content('clients.sector_emphasis')</span></h2>
                        <ul class="sector-trust__sectors" aria-label="Sectors served">
                            @foreach ([1, 2, 3, 4] as $sector)
                                <li>@content('clients.sector_'.$sector)</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>
        </section>

        </div>

        @include('sections.contact', ['services' => \App\Http\Controllers\ContactController::serviceOptions()])
    </div>
@endsection
