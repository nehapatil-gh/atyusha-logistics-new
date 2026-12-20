<footer class="site-footer site-footer--standard">
    <div class="container">
        <div class="site-footer__main">
            <div class="site-footer__brand-column">
                <a class="site-footer__brand-link" href="{{ route('home') }}#home" aria-label="@content('general.site_name') home">
                    <x-brand-logo tone="light" class="site-footer__logo" />
                </a>
                <x-social-links class="site-footer__socials" :whatsapp="true" />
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
                    @foreach (\App\Models\Office::forWebsite() as $office)
                        <div class="site-footer__contact-item">
                            <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                <path d="M19 10.1c0 5-7 10.2-7 10.2S5 15.1 5 10.1a7 7 0 1 1 14 0Z" stroke="currentColor" stroke-width="1.6" />
                                <circle cx="12" cy="10" r="2.2" stroke="currentColor" stroke-width="1.6" />
                            </svg>
                            <span>{{ $office->address }}</span>
                        </div>
                    @endforeach
                    @foreach (\App\Models\ContactChannel::forWebsite('phone') as $phone)
                        <a href="{{ $phone->href() }}">
                            <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                <path d="M7.2 3.8 4.5 5.2c-.8.4-1.1 1.4-.8 2.2 2.1 5.6 6.5 10 12.1 12.1.8.3 1.8 0 2.2-.8l1.4-2.7-4.1-2-1.6 2c-2.6-1.2-4.7-3.3-5.9-5.9l2-1.6-2-4.1Z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                            <span>{{ $phone->value }}</span>
                        </a>
                    @endforeach
                    @foreach (\App\Models\ContactChannel::forWebsite('email') as $email)
                        <a href="{{ $email->href() }}">
                            <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                <path d="M3.5 6.5h17v11h-17zM4 7l8 6 8-6" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                            <span>{{ $email->value }}</span>
                        </a>
                    @endforeach
                </div>
            </div>
        </div>

        <div class="site-footer__bottom">
            <p class="site-footer__copyright">&copy; @content('footer.copyright_year') <strong class="site-footer__company">@content('general.site_name')</strong>. @content('footer.copyright_text')</p>
            <p class="site-footer__credit">@content('footer.credit_text') <span class="site-footer__credit-name">@content('footer.credit_name')</span></p>
        </div>
    </div>
</footer>
