@props(['whatsapp' => false])

@php
    $socialProfiles = collect([
        'Instagram' => \App\Models\SiteContent::text('contact.instagram_url'),
        'Facebook' => \App\Models\SiteContent::text('contact.facebook_url'),
    ])->filter(fn (string $url): bool => filled(trim((string) parse_url($url, PHP_URL_PATH), '/')));
@endphp

@if ($socialProfiles->isNotEmpty() || $whatsapp)
    <ul {{ $attributes }} aria-label="Social media">
        @if ($socialProfiles->has('Instagram'))
            <li>
                <a href="{{ $socialProfiles['Instagram'] }}" target="_blank" rel="noopener noreferrer" aria-label="Instagram">
                    <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
                        <rect x="4" y="4" width="16" height="16" rx="4" stroke="currentColor" stroke-width="1.7" />
                        <circle cx="12" cy="12" r="3.5" stroke="currentColor" stroke-width="1.7" />
                        <circle cx="17.5" cy="6.8" r="1" fill="currentColor" />
                    </svg>
                </a>
            </li>
        @endif
        @if ($whatsapp)
            <li>
                <a href="https://wa.me/{{ config('services.whatsapp.number') }}" target="_blank" rel="noopener noreferrer" aria-label="WhatsApp">
                    <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
                        <path d="M20 11.6a8 8 0 0 1-11.8 7L4 20l1.3-4A8 8 0 1 1 20 11.6Z" stroke="currentColor" stroke-width="1.6" stroke-linejoin="round" />
                        <path d="M9 8.5c.3-.5.6-.5.9-.5.2 0 .4 0 .5.4l.7 1.7c.1.2.1.4-.1.6l-.6.7c.7 1.3 1.7 2.2 3 2.8l.6-.7c.2-.2.4-.2.6-.1l1.7.8c.3.1.4.3.3.6-.1.6-.6 1.1-1.2 1.3-.7.2-1.6 0-2.6-.4-1.5-.7-3-2-4-3.5-.7-1.1-1-2-.7-2.8.2-.4.5-.7.9-.9Z" fill="currentColor" />
                    </svg>
                </a>
            </li>
        @endif
        @if ($socialProfiles->has('Facebook'))
            <li>
                <a href="{{ $socialProfiles['Facebook'] }}" target="_blank" rel="noopener noreferrer" aria-label="Facebook">
                    <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
                        <circle cx="12" cy="12" r="8" stroke="currentColor" stroke-width="1.7" />
                        <path d="M13.2 20v-6.8h2.1l.3-2.4h-2.4V9.5c0-.7.2-1.1 1.1-1.1h1.3V6.3a17 17 0 0 0-1.9-.1c-1.9 0-3.1 1.1-3.1 3.2v1.4H8.5v2.4h2.1V20" fill="currentColor" />
                    </svg>
                </a>
            </li>
        @endif
    </ul>
@endif
