<section class="contact-workspace contact-section" id="contact" aria-labelledby="contact-section-title">
    <div class="container contact-section__head" data-reveal>
        <p class="eyebrow">@content('contact.eyebrow')</p>
        <h2 id="contact-section-title">@content('contact.title') <span class="heading-accent">@content('contact.title_accent')</span></h2>
        <p>@content('contact.intro')</p>
    </div>
    <div class="container contact-workspace__grid">
        <div class="contact-information">
            <p class="eyebrow">@content('contact.info_eyebrow')</p>
            <h2>@content('contact.info_title')</h2>

            @php
                $contactPhones = \App\Models\ContactChannel::forWebsite('phone');
                $contactEmails = \App\Models\ContactChannel::forWebsite('email');
                $contactOffices = \App\Models\Office::forWebsite();
            @endphp

            <div class="contact-information__groups">
                @foreach ($contactPhones as $phone)
                    <section class="contact-detail" aria-labelledby="contact-phone-{{ $phone->id }}-heading">
                        <span class="contact-detail__icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none">
                                <path d="M7.2 3.8 4.5 5.2c-.8.4-1.1 1.4-.8 2.2 2.1 5.6 6.5 10 12.1 12.1.8.3 1.8 0 2.2-.8l1.4-2.7-4.1-2-1.6 2c-2.6-1.2-4.7-3.3-5.9-5.9l2-1.6-2-4.1Z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                        </span>
                        <div>
                            <h3 id="contact-phone-{{ $phone->id }}-heading">{{ $phone->label ?: \App\Models\SiteContent::text('contact.phone_heading') }}</h3>
                            <a href="{{ $phone->href() }}">{{ $phone->value }}</a>
                        </div>
                    </section>
                @endforeach

                @foreach ($contactEmails as $email)
                    <section class="contact-detail" aria-labelledby="contact-email-{{ $email->id }}-heading">
                        <span class="contact-detail__icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none">
                                <path d="M3.5 6.5h17v11h-17zM4 7l8 6 8-6" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                        </span>
                        <div>
                            <h3 id="contact-email-{{ $email->id }}-heading">{{ $email->label ?: \App\Models\SiteContent::text('contact.email_heading') }}</h3>
                            <a href="{{ $email->href() }}">{{ $email->value }}</a>
                        </div>
                    </section>
                @endforeach

                @foreach ($contactOffices as $office)
                    <section class="contact-detail" aria-labelledby="contact-office-{{ $office->id }}-heading">
                        <span class="contact-detail__icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none">
                                <path d="M19 10.1c0 5-7 10.2-7 10.2S5 15.1 5 10.1a7 7 0 1 1 14 0Z" stroke="currentColor" stroke-width="1.6" />
                                <circle cx="12" cy="10" r="2.2" stroke="currentColor" stroke-width="1.6" />
                            </svg>
                        </span>
                        <div>
                            <h3 id="contact-office-{{ $office->id }}-heading">{{ $office->name }}</h3>
                            <p>{{ $office->address }}</p>
                            @if ($office->phone || $office->email)
                                <ul>
                                    @if ($office->phone)
                                        <li><a href="tel:{{ preg_replace('/[^\d+]/', '', $office->phone) }}">{{ $office->phone }}</a></li>
                                    @endif
                                    @if ($office->email)
                                        <li><a href="mailto:{{ $office->email }}">{{ $office->email }}</a></li>
                                    @endif
                                </ul>
                            @endif
                        </div>
                    </section>
                @endforeach
            </div>

            <x-social-links class="contact-information__socials" :whatsapp="true" />
        </div>

        <section class="quotation-card" id="quote" aria-labelledby="quotation-title">
            <div class="quotation-card__heading">
                <p class="eyebrow">@content('quote.eyebrow')</p>
                <h2 id="quotation-title">@content('quote.title')</h2>
                <p>@content('quote.intro')</p>
            </div>

            @if (session('success'))
                <div class="form-alert form-alert--success" role="status">{{ session('success') }}</div>
            @endif

            @if (session('error'))
                <div class="form-alert form-alert--error" role="alert">{{ session('error') }}</div>
            @endif

            @if (session('warning'))
                <div class="form-alert form-alert--warning" role="alert">{{ session('warning') }}</div>
            @endif

            @if ($errors->any())
                <div class="form-alert form-alert--error" role="alert">
                    <p>@content('quote.errors_intro')</p>
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form class="quotation-form" action="{{ route('contact.submit') }}" method="POST" data-submit-once>
                @csrf
                <div class="quotation-form__grid">
                    <div class="form-field">
                        <div class="form-field__control">
                            <input id="contact-name" name="name" type="text" placeholder=" " value="{{ old('name') }}" autocomplete="name" aria-describedby="contact-name-feedback" data-live-validate required @error('name') aria-invalid="true" @enderror>
                            <label for="contact-name">@content('quote.name_label') <span>*</span></label>
                            <svg class="form-field__icon" viewBox="0 0 24 24" fill="none" aria-hidden="true"><circle cx="12" cy="8" r="3.4" stroke="currentColor" stroke-width="1.6" /><path d="M5.5 20c.5-3.4 2.8-5.3 6.5-5.3s6 1.9 6.5 5.3" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" /></svg>
                        </div>
                        @error('name')<p class="form-field__error">{{ $message }}</p>@enderror
                        <p class="form-field__feedback" id="contact-name-feedback" data-field-feedback aria-live="polite"></p>
                    </div>

                    <div class="form-field">
                        <div class="form-field__control">
                            <input id="contact-phone" name="phone" type="tel" placeholder=" " value="{{ old('phone') }}" autocomplete="tel" inputmode="tel" pattern="(?:(?:\+|00)91(?:\s|\.|-)?)?0?[6-9](?:(?:\s|\.|-)*\d){9}" maxlength="30" aria-describedby="contact-phone-feedback" data-live-validate required @error('phone') aria-invalid="true" @enderror>
                            <label for="contact-phone">@content('quote.phone_label') <span>*</span></label>
                            <svg class="form-field__icon" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="m7.2 3.8-2.7 1.4c-.8.4-1.1 1.4-.8 2.2 2.1 5.6 6.5 10 12.1 12.1.8.3 1.8 0 2.2-.8l1.4-2.7-4.1-2-1.6 2c-2.6-1.2-4.7-3.3-5.9-5.9l2-1.6-2-4.1Z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" /></svg>
                        </div>
                        @error('phone')<p class="form-field__error">{{ $message }}</p>@enderror
                        <p class="form-field__feedback" id="contact-phone-feedback" data-field-feedback aria-live="polite"></p>
                    </div>

                    <div class="form-field">
                        <div class="form-field__control">
                            <input id="contact-email" name="email" type="email" placeholder=" " value="{{ old('email') }}" autocomplete="email" aria-describedby="contact-email-feedback" data-live-validate @error('email') aria-invalid="true" @enderror>
                            <label for="contact-email">@content('quote.email_label')</label>
                            <svg class="form-field__icon" viewBox="0 0 24 24" fill="none" aria-hidden="true"><rect x="3.5" y="5.5" width="17" height="13" rx="2" stroke="currentColor" stroke-width="1.6" /><path d="m5 7 7 5.5L19 7" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" /></svg>
                        </div>
                        @error('email')<p class="form-field__error">{{ $message }}</p>@enderror
                        <p class="form-field__feedback" id="contact-email-feedback" data-field-feedback aria-live="polite"></p>
                    </div>

                    <div class="form-field">
                        <div class="form-field__control">
                            <input id="contact-company" name="company" type="text" placeholder=" " value="{{ old('company') }}" autocomplete="organization" aria-describedby="contact-company-feedback" data-live-validate @error('company') aria-invalid="true" @enderror>
                            <label for="contact-company">@content('quote.company_label')</label>
                            <svg class="form-field__icon" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M4 20V6.5L12 3l8 3.5V20M2.5 20h19M8 8h1m6 0h1M8 11.5h1m6 0h1M8 15h1m6 0h1m-4.5 5v-4h3v4" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" /></svg>
                        </div>
                        @error('company')<p class="form-field__error">{{ $message }}</p>@enderror
                        <p class="form-field__feedback" id="contact-company-feedback" data-field-feedback aria-live="polite"></p>
                    </div>

                    <div class="form-field quotation-form__field--full">
                        <label class="form-field__static-label" for="contact-service">@content('quote.service_label')</label>
                        <div class="form-field__control form-field__control--select">
                            <select id="contact-service" name="service" aria-describedby="contact-service-feedback" data-live-validate @error('service') aria-invalid="true" @enderror>
                                <option value="" @selected(! in_array(old('service', request()->query('service')), $services, true))>@content('quote.service_placeholder')</option>
                                @foreach ($services as $service)
                                    <option value="{{ $service }}" @selected(old('service', request()->query('service')) === $service)>{{ $service }}</option>
                                @endforeach
                            </select>
                            <svg class="form-field__icon" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="m7 9 5 5 5-5" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" /></svg>
                        </div>
                        @error('service')<p class="form-field__error">{{ $message }}</p>@enderror
                        <p class="form-field__feedback" id="contact-service-feedback" data-field-feedback aria-live="polite"></p>
                    </div>

                    <div class="form-field quotation-form__field--full">
                        <label class="form-field__static-label" for="contact-details">@content('quote.details_label')</label>
                        <textarea id="contact-details" name="details" rows="5" placeholder="@content('quote.details_placeholder')" aria-describedby="contact-details-feedback" data-live-validate @error('details') aria-invalid="true" @enderror>{{ old('details') }}</textarea>
                        @error('details')<p class="form-field__error">{{ $message }}</p>@enderror
                        <p class="form-field__feedback" id="contact-details-feedback" data-field-feedback aria-live="polite"></p>
                    </div>
                </div>

                <p class="quotation-form__disclaimer">@content('quote.disclaimer')</p>
                <button class="quotation-form__submit" type="submit" data-loading-label="@content('quote.submitting')">
                    <span data-submit-label>@content('quote.submit')</span>
                    <span class="submit-arrow" aria-hidden="true">↗</span>
                    <span class="submit-spinner" aria-hidden="true"></span>
                </button>
            </form>
        </section>
    </div>
</section>
