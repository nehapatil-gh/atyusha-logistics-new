@php
    $services = \App\Models\Service::forWebsite();
    $serviceCount = str_pad((string) $services->count(), 2, '0', STR_PAD_LEFT);
@endphp

<section class="svc-showcase section" id="services" aria-labelledby="services-title">
    <div class="container">
        <div class="svc-rail-head">
            <div class="service-scope__heading" data-reveal>
                <p class="eyebrow">@content('services.eyebrow')</p>
                <h2 class="section-heading" id="services-title">@content('services.title') <span class="heading-accent">@content('services.title_accent')</span></h2>
                <p class="section-intro">@content('services.intro')</p>
            </div>
            <div class="slider-controls">
                <button class="slider-button" type="button" data-slider-prev aria-controls="services-track" aria-label="Previous service">
                    <svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M19 12H5m6-6-6 6 6 6" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" /></svg>
                </button>
                <button class="slider-button" type="button" data-slider-next aria-controls="services-track" aria-label="Next service">
                    <svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M5 12h14m-6-6 6 6-6 6" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" /></svg>
                </button>
            </div>
        </div>

        @if ($services->isNotEmpty())
        <div class="svc-showcase__slider" data-slider data-reveal>
            <ol class="svc-index__list svc-showcase__tabs" aria-label="Choose a service">
                @foreach ($services as $service)
                    <li><a href="#{{ $service->slug }}" data-slider-tab><span>{{ str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>{{ $service->title }}</a></li>
                @endforeach
            </ol>

            <ul class="slider-track" id="services-track" data-slider-track tabindex="0" aria-label="Transport services">
                @foreach ($services as $service)
                    @php
                        $serviceNumber = str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT);
                        $smallImage = $service->smallImagePath();
                        $hasImage = \App\Models\StoredImage::exists($service->image_path);
                    @endphp
                    <li class="svc-slide" id="{{ $service->slug }}">
                        <article class="svc-slide__inner" aria-labelledby="{{ $service->slug }}-title">
                            <figure class="svc-slide__media media-zoom">
                                @if ($hasImage)
                                    <img
                                        src="{{ asset($service->image_path) }}"
                                        @if ($smallImage) srcset="{{ asset($smallImage) }} 960w, {{ asset($service->image_path) }} {{ $service->image_width }}w" sizes="(max-width: 991px) 90vw, 680px" @endif
                                        alt="{{ $service->image_alt ?: $service->title }}"
                                        @if ($service->image_width && $service->image_height) width="{{ $service->image_width }}" height="{{ $service->image_height }}" @endif
                                        loading="lazy"
                                        decoding="async"
                                        draggable="false"
                                        style="object-position: {{ $service->image_position }}"
                                    >
                                @endif
                                @if ($service->tag)
                                    <span class="svc-feature__tag">{{ $service->tag }}</span>
                                @endif
                                <span class="svc-slide__num" aria-hidden="true">{{ $serviceNumber }}</span>
                            </figure>
                            <div class="svc-slide__body">
                                <p class="svc-feature__type">Service {{ $serviceNumber }} / {{ $serviceCount }}</p>
                                <h3 id="{{ $service->slug }}-title">{{ $service->title }}</h3>
                                <p class="svc-feature__text">{{ $service->description }}</p>
                                @if (filled($service->points))
                                    <ul class="svc-feature__points">
                                        @foreach ($service->points as $point)
                                            <li>{{ $point }}</li>
                                        @endforeach
                                    </ul>
                                @endif
                                @if ($service->vehicles)
                                    <dl class="svc-feature__meta">
                                        <dt>@content('services.vehicles_label')</dt>
                                        <dd>{{ $service->vehicles }}</dd>
                                    </dl>
                                @endif
                                @if ($service->link)
                                    <a class="arrow-link" href="{{ $service->link }}" @if (str_starts_with($service->link, 'http')) target="_blank" rel="noopener noreferrer" @endif>
                                @else
                                    <a class="arrow-link" href="#contact" data-select-service="{{ $service->title }}">
                                @endif
                                    {{ $service->cta_label ?: 'Request a quote' }}<span class="visually-hidden">: {{ $service->title }}</span>
                                    <span class="arrow-link__line" aria-hidden="true"></span>
                                </a>
                            </div>
                        </article>
                    </li>
                @endforeach
            </ul>

            <div class="slider-footer">
                <div class="slider-progress" data-slider-progress aria-hidden="true"></div>
            </div>
        </div>
        @endif
    </div>
</section>
