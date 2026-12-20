@props(['tone' => 'dark'])

@php
    $logoImage = \App\Models\SiteContent::text('general.logo_image');
    [$logoWidth, $logoHeight] = \App\Models\StoredImage::dimensions($logoImage) ?? [200, 183];
@endphp

<span {{ $attributes->merge(['class' => 'brand-logo brand-logo--'.$tone]) }}>
    <img class="brand-logo__mark" src="{{ asset($logoImage) }}" alt="" width="{{ $logoWidth }}" height="{{ $logoHeight }}" decoding="async">
    <span class="brand-logo__text">
        <span class="brand-logo__name">@content('general.logo_name')</span>
        <span class="brand-logo__sub">@content('general.logo_tagline')</span>
    </span>
</span>
