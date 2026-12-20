@props(['whatsapp' => false])

@php
    $socialProfiles = collect([
        'Instagram' => \App\Models\SiteContent::text('contact.instagram_url'),
        'Facebook' => \App\Models\SiteContent::text('contact.facebook_url'),
    ])->filter(fn (string $url): bool => filled($url));
@endphp

@if ($socialProfiles->isNotEmpty() || $whatsapp)
    <ul {{ $attributes }} aria-label="Social media">
        @if ($socialProfiles->has('Instagram'))
            <li>
                <a href="{{ $socialProfiles['Instagram'] }}" target="_blank" rel="noopener noreferrer" aria-label="Instagram">
                    <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
                        <rect x="2.75" y="2.75" width="18.5" height="18.5" rx="5.25" stroke="currentColor" stroke-width="2" />
                        <circle cx="12" cy="12" r="4.35" stroke="currentColor" stroke-width="2" />
                        <circle cx="17.45" cy="6.55" r="1.3" fill="currentColor" />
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
                    <svg viewBox="0 0 24 24" aria-hidden="true">
                        <path fill="currentColor" d="M9.101 23.691v-7.98H6.627v-3.667h2.474v-1.58c0-4.085 1.848-5.978 5.858-5.978.401 0 .955.042 1.468.103a8.68 8.68 0 0 1 1.141.195v3.325a8.623 8.623 0 0 0-.653-.036 26.805 26.805 0 0 0-.733-.009c-.707 0-1.259.096-1.675.309a1.686 1.686 0 0 0-.679.622c-.258.42-.374.995-.374 1.752v1.297h3.919l-.386 2.103-.287 1.564h-3.246v8.245C19.396 23.238 24 18.179 24 12.044c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.628 3.874 10.35 9.101 11.647Z" />
                    </svg>
                </a>
            </li>
        @endif
    </ul>
@endif
