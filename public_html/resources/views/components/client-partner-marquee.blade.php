@props(['direction' => 'left-to-right', 'variant' => null])

@php
    $partners = \App\Models\Client::forWebsite();
@endphp

@if ($partners->isNotEmpty())
<div class="client-partner-marquee{{ $variant === 'homepage' ? ' client-partner-marquee--homepage' : '' }}{{ $direction === 'right-to-left' ? ' client-partner-marquee--right-to-left' : '' }}" role="region" aria-label="Our Trusted Partners"@if ($variant === 'homepage') data-reveal @endif>
    <div class="client-partner-marquee__viewport">
        <div class="client-partner-marquee__track">
            @foreach ($variant === 'homepage' ? [false, true, true, true] : [false, true] as $isDuplicate)
                <ul class="client-partner-marquee__group" @if ($isDuplicate) aria-hidden="true" @else aria-label="Partner logos" @endif>
                    @foreach ($partners as $partner)
                        <li class="client-partner-marquee__item">
                            @if ($partner->hasLogo())
                                <img
                                    class="client-partner-marquee__logo{{ $partner->logo_width / $partner->logo_height < 1.2 ? ' client-partner-marquee__logo--square' : '' }}{{ $partner->is_large ? ' client-partner-marquee__logo--large' : '' }}"
                                    src="{{ asset($partner->logo_path) }}"
                                    alt="{{ $isDuplicate ? '' : $partner->name }}"
                                    width="{{ $partner->logo_width }}"
                                    height="{{ $partner->logo_height }}"
                                    loading="eager"
                                    decoding="async"
                                >
                            @else
                                <span class="client-partner-marquee__name">{{ $partner->name }}</span>
                            @endif
                        </li>
                    @endforeach
                </ul>
            @endforeach
        </div>
    </div>
</div>
@endif
