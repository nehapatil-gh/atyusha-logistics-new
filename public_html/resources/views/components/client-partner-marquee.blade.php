@props(['direction' => 'left-to-right', 'variant' => null])

@php
    $partners = [
        ['name' => 'Britannia Industries Ltd.', 'logo' => 'britannia.png', 'width' => 1000, 'height' => 333],
        ['name' => 'ITC Ltd.', 'logo' => 'itc.webp', 'width' => 97, 'height' => 110],
        ['name' => 'Whirlpool of India', 'logo' => 'whirlpool.svg', 'width' => 1680, 'height' => 560],
        ['name' => 'LG Electronics', 'logo' => 'lg.svg', 'width' => 225, 'height' => 99],
        ['name' => 'Minds Corp. Ltd.', 'logo' => null, 'width' => null, 'height' => null],
        ['name' => 'Atharva Metal Pvt. Ltd.', 'logo' => 'atharva.webp', 'width' => 250, 'height' => 160, 'large' => true],
        ['name' => 'UNO Minda', 'logo' => 'uno-minda.webp', 'width' => 349, 'height' => 160],
        ['name' => 'Vakratund Transport', 'logo' => 'vakratund-transport.webp', 'width' => 166, 'height' => 200, 'large' => true],
        ['name' => 'Morde', 'logo' => 'morde.webp', 'width' => 547, 'height' => 140],
    ];
@endphp

<div class="client-partner-marquee{{ $variant === 'homepage' ? ' client-partner-marquee--homepage' : '' }}{{ $direction === 'right-to-left' ? ' client-partner-marquee--right-to-left' : '' }}" role="region" aria-label="Our Trusted Partners"@if ($variant === 'homepage') data-reveal @endif>
    <div class="client-partner-marquee__viewport">
        <div class="client-partner-marquee__track">
            @foreach ($variant === 'homepage' ? [false, true, true, true] : [false, true] as $isDuplicate)
                <ul class="client-partner-marquee__group" @if ($isDuplicate) aria-hidden="true" @else aria-label="Partner logos" @endif>
                    @foreach ($partners as $partner)
                        <li class="client-partner-marquee__item">
                            @if ($partner['logo'])
                                <img
                                    class="client-partner-marquee__logo{{ $partner['width'] / $partner['height'] < 1.2 ? ' client-partner-marquee__logo--square' : '' }}{{ ($partner['large'] ?? false) ? ' client-partner-marquee__logo--large' : '' }}"
                                    src="{{ asset('images/clients/' . $partner['logo']) }}"
                                    alt="{{ $isDuplicate ? '' : $partner['name'] }}"
                                    width="{{ $partner['width'] }}"
                                    height="{{ $partner['height'] }}"
                                    loading="eager"
                                    decoding="async"
                                >
                            @else
                                <span class="client-partner-marquee__name">{{ $partner['name'] }}</span>
                            @endif
                        </li>
                    @endforeach
                </ul>
            @endforeach
        </div>
    </div>
</div>