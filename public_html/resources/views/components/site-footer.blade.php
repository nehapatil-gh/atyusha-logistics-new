<footer class="site-footer site-footer--standard">
    <div class="container">
        <div class="site-footer__main">
            <div class="site-footer__brand-column">
                <a class="site-footer__brand-link" href="{{ route('home') }}#home" aria-label="@content('general.site_name') home">
                    <x-brand-logo tone="light" class="site-footer__logo" />
                </a>
                <ul class="site-footer__socials" aria-label="Social media">
                    <li>
                        <a href="@content('contact.instagram_url')" target="_blank" rel="noopener noreferrer" aria-label="Instagram">
                            <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                <rect x="4" y="4" width="16" height="16" rx="4" stroke="currentColor" stroke-width="1.7" />
                                <circle cx="12" cy="12" r="3.5" stroke="currentColor" stroke-width="1.7" />
                                <circle cx="17.5" cy="6.8" r="1" fill="currentColor" />
                            </svg>
                        </a>
                    </li>
                    <li>
                        <a href="https://wa.me/919850352058" target="_blank" rel="noopener noreferrer" aria-label="WhatsApp">
                            <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                <path d="M20 11.6a8 8 0 0 1-11.8 7L4 20l1.3-4A8 8 0 1 1 20 11.6Z" stroke="currentColor" stroke-width="1.6" stroke-linejoin="round" />
                                <path d="M9 8.5c.3-.5.6-.5.9-.5.2 0 .4 0 .5.4l.7 1.7c.1.2.1.4-.1.6l-.6.7c.7 1.3 1.7 2.2 3 2.8l.6-.7c.2-.2.4-.2.6-.1l1.7.8c.3.1.4.3.3.6-.1.6-.6 1.1-1.2 1.3-.7.2-1.6 0-2.6-.4-1.5-.7-3-2-4-3.5-.7-1.1-1-2-.7-2.8.2-.4.5-.7.9-.9Z" fill="currentColor" />
                            </svg>
                        </a>
                    </li>
                    <li>
                        <a href="@content('contact.facebook_url')" target="_blank" rel="noopener noreferrer" aria-label="Facebook">
                            <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                <circle cx="12" cy="12" r="8" stroke="currentColor" stroke-width="1.7" />
                                <path d="M13.2 20v-6.8h2.1l.3-2.4h-2.4V9.5c0-.7.2-1.1 1.1-1.1h1.3V6.3a17 17 0 0 0-1.9-.1c-1.9 0-3.1 1.1-3.1 3.2v1.4H8.5v2.4h2.1V20" fill="currentColor" />
                            </svg>
                        </a>
                    </li>
                </ul>
            </div>

            <div class="site-footer__menu-column">
                <h2 class="site-footer__label">@content('footer.menu_heading')</h2>
                <nav aria-label="@content('footer.menu_heading')">
                    <ul class="site-footer__menu">
                        <li><a href="{{ route('home') }}#home">@content('navigation.home')</a></li>
                        <li><a href="{{ route('home') }}#about">@content('navigation.about')</a></li>
                        <li><a href="{{ route('home') }}#services">@content('navigation.services')</a></li>
                        <li><a href="{{ route('home') }}#fleet">@content('navigation.fleet')</a></li>
                        <li><a href="{{ route('home') }}#operations">@content('navigation.operations')</a></li>
                        <li><a href="{{ route('home') }}#clients">@content('navigation.clients')</a></li>
                        <li><a href="{{ route('home') }}#contact">@content('navigation.contact')</a></li>
                    </ul>
                </nav>
            </div>

            <div class="site-footer__contact-column">
                <div class="site-footer__contact">
                    <h2 class="site-footer__label">@content('footer.contacts_heading')</h2>
                    <div class="site-footer__contact-item">
                        <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
                            <path d="M19 10.1c0 5-7 10.2-7 10.2S5 15.1 5 10.1a7 7 0 1 1 14 0Z" stroke="currentColor" stroke-width="1.6" />
                            <circle cx="12" cy="10" r="2.2" stroke="currentColor" stroke-width="1.6" />
                        </svg>
                        <span>@content('contact.address')</span>
                    </div>
                    @foreach (['contact.phone_1', 'contact.phone_2', 'contact.phone_3'] as $phoneKey)
                        @php($phone = \App\Models\SiteContent::text($phoneKey))
                        <a href="tel:{{ preg_replace('/[^\d+]/', '', $phone) }}">
                            <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                <path d="M7.2 3.8 4.5 5.2c-.8.4-1.1 1.4-.8 2.2 2.1 5.6 6.5 10 12.1 12.1.8.3 1.8 0 2.2-.8l1.4-2.7-4.1-2-1.6 2c-2.6-1.2-4.7-3.3-5.9-5.9l2-1.6-2-4.1Z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                            <span>{{ $phone }}</span>
                        </a>
                    @endforeach
                    <a href="mailto:@content('contact.email')">
                        <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
                            <path d="M3.5 6.5h17v11h-17zM4 7l8 6 8-6" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                        <span>@content('contact.email')</span>
                    </a>
                </div>
            </div>
        </div>

        <div class="site-footer__bottom">
            <p class="site-footer__copyright">&copy; @content('footer.copyright_year') <strong class="site-footer__company">@content('general.site_name')</strong>. @content('footer.copyright_text')</p>
            <p class="site-footer__credit">@content('footer.credit_text') <span class="site-footer__credit-name">@content('footer.credit_name')</span></p>
        </div>
    </div>
</footer>
