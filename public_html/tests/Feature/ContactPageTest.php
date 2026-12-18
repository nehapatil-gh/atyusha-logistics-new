<?php

namespace Tests\Feature;

use App\Mail\QuotationRequestMail;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class ContactPageTest extends TestCase
{
    use RefreshDatabase;

    public function test_contact_page_shows_supplied_details_form_options_and_footer(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSeeText('Let’s get your cargo moving.')
            ->assertSee('Share your requirements and our team will get back to you.')
            ->assertSee('Talk logistics with our team.')
            ->assertSee('<a href="tel:+919850352058">+91 98503 52058</a>', false)
            ->assertSee('<a href="tel:+919172389232">+91 91723 89232</a>', false)
            ->assertSee('<a href="tel:+919702474847">+91 97024 74847</a>', false)
            ->assertDontSee('985032058')
            ->assertDontSee('712392332')
            ->assertDontSee('970247847')
            ->assertSee('href="mailto:atyushalogistics@gmail.com"', false)
            ->assertSee('Office No. 39, Mahaganapati Vyapar Sankul, Ranjangaon Ganpati, Pune, Maharashtra – 412209, India')
            ->assertSee('href="https://www.instagram.com/vakratundtransport2791/"', false)
            ->assertSee('Request a quotation')
            ->assertSee('Complete the details below to help us understand your requirements.')
            ->assertSee('Origin, destination, cargo, timeline, etc.')
            ->assertSee('Full Truck Load (FTL)')
            ->assertSee('Part Truck Load (PTL)')
            ->assertSee('Primary Transportation')
            ->assertSee('Secondary Distribution')
            ->assertSee('Last-Mile Delivery')
            ->assertSee('Reverse Logistics')
            ->assertSee('Please do not submit sensitive or confidential information in this form.')
            ->assertSee('Submit Request')
            ->assertSee('↗')
            ->assertSee('action="'.route('contact.submit').'"', false);
    }

    public function test_service_from_query_string_is_preselected_in_the_quotation_form(): void
    {
        $this->get(route('home', ['service' => 'Reverse Logistics']))
            ->assertOk()
            ->assertSee('<option value="Reverse Logistics" selected>', false)
            ->assertDontSee('<option value="" selected>', false);
    }

    public function test_unknown_service_in_query_string_leaves_the_placeholder_selected(): void
    {
        $this->get(route('home', ['service' => 'Air Freight']))
            ->assertOk()
            ->assertSee('<option value="" selected>', false);
    }

    public function test_homepage_quote_buttons_navigate_to_contact(): void
    {
        $response = $this->get('/');

        $response->assertOk();
        $this->assertSame(
            1,
            substr_count($response->getContent(), 'href="#contact">Request a Freight Quote</a>')
        );
    }

    public function test_quote_submission_validates_name_phone_email_and_service(): void
    {
        $this->from(route('home'))
            ->post(route('contact.submit'), [
                'name' => '',
                'phone' => 'not a phone',
                'email' => 'not-an-email',
                'service' => 'Unlisted service',
            ])
            ->assertRedirect(route('home'))
            ->assertSessionHasErrors(['name', 'phone', 'email', 'service']);
    }

    public function test_quote_submission_rejects_non_indian_mobile_numbers(): void
    {
        $this->from(route('home'))
            ->post(route('contact.submit'), [
                'name' => 'Atyusha Customer',
                'phone' => '5123456789',
            ])
            ->assertRedirect(route('home'))
            ->assertSessionHasErrors(['phone']);
    }

    public function test_valid_quote_is_saved_and_emailed(): void
    {
        config(['mail.default' => 'smtp']);
        Mail::fake();

        $this->post(route('contact.submit'), [
            'name' => 'Atyusha Customer',
            'phone' => '+91 9850320058',
            'email' => 'customer@example.com',
            'company' => 'Customer Company',
            'service' => 'Full Truck Load (FTL)',
            'details' => 'Origin, destination, cargo, timeline, etc.',
            'website' => 'https://example.com',
        ])
            ->assertRedirect(route('home').'#contact')
            ->assertSessionHas('success', 'Thank you for contacting Atyusha Logistics. Your enquiry has been submitted successfully. Our team will get back to you soon.');

        Mail::assertSent(QuotationRequestMail::class, fn (QuotationRequestMail $mail): bool => $mail->hasTo('atyushalogistics@gmail.com'));
        $this->assertDatabaseHas('contact_enquiries', [
            'name' => 'Atyusha Customer',
            'email' => 'customer@example.com',
            'phone' => '+91 9850320058',
            'company' => 'Customer Company',
            'service' => 'Full Truck Load (FTL)',
            'details' => 'Origin, destination, cargo, timeline, etc.',
            'website' => 'https://example.com',
            'status' => 'new',
        ]);
    }

    public function test_log_mailer_does_not_show_a_fake_success_message(): void
    {
        config(['mail.default' => 'log']);
        Mail::fake();

        $this->post(route('contact.submit'), [
            'name' => 'Atyusha Customer',
            'phone' => '+91 9850320058',
        ])
            ->assertRedirect(route('home').'#contact')
            ->assertSessionMissing('error')
            ->assertSessionHas('success', 'Thank you for contacting Atyusha Logistics. Your enquiry has been submitted successfully. Our team will get back to you soon.')
            ->assertSessionHas('warning');

        Mail::assertNothingSent();
        $this->assertDatabaseHas('contact_enquiries', [
            'name' => 'Atyusha Customer',
            'phone' => '+91 9850320058',
        ]);
    }

    public function test_quotation_form_has_no_website_field(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertDontSee('id="contact-website"', false)
            ->assertSee('id="contact-details"', false);
    }

    public function test_floating_whatsapp_button_opens_a_direct_chat_on_every_page(): void
    {
        $chatUrl = 'https://wa.me/919850352058?text=Hello%20Atyusha%20Logistics%2C%20I%20would%20like%20to%20enquire%20about%20a%20transport%20requirement.';

        $content = $this->get('/')->assertOk()->getContent();

        $this->assertSame(1, substr_count($content, 'class="whatsapp-float"'));
        $this->assertSame(1, substr_count($content, 'href="'.$chatUrl.'"'));
        $this->assertStringNotContainsString('wa.me/91985032058', $content);
        $this->assertStringNotContainsString('wa.me/919043231050', $content);
    }

    public function test_footer_shows_icon_only_socials_under_the_logo_and_the_current_phone_numbers(): void
    {
        $content = $this->get('/')->assertOk()->getContent();
        $footer = substr($content, strpos($content, '<footer class="site-footer'));
        $brandColumn = substr($footer, 0, strpos($footer, 'class="site-footer__menu-column"'));

        $this->assertStringNotContainsString('site-footer__socials-column', $footer);
        $this->assertStringNotContainsString('>Socials</h2>', $footer);
        $this->assertStringContainsString('href="https://www.instagram.com/vakratundtransport2791/" target="_blank" rel="noopener noreferrer" aria-label="Instagram"', $brandColumn);
        $this->assertStringContainsString('href="https://wa.me/919850352058" target="_blank" rel="noopener noreferrer" aria-label="WhatsApp"', $brandColumn);
        $this->assertStringContainsString('href="https://www.facebook.com/" target="_blank" rel="noopener noreferrer" aria-label="Facebook"', $brandColumn);
        $this->assertLessThan(strpos($brandColumn, 'aria-label="Facebook"'), strpos($brandColumn, 'aria-label="WhatsApp"'));
        $this->assertStringNotContainsString('<span>Instagram</span>', $footer);
        $this->assertStringNotContainsString('<span>WhatsApp</span>', $footer);

        foreach (['+919850352058' => '+91 98503 52058', '+919172389232' => '+91 91723 89232', '+919702474847' => '+91 97024 74847'] as $dialNumber => $displayNumber) {
            $this->assertStringContainsString('href="tel:'.$dialNumber.'"', $footer);
            $this->assertStringContainsString('<span>'.$displayNumber.'</span>', $footer);
        }

        $this->assertSame(3, substr_count($footer, 'href="tel:'));
        $this->assertStringContainsString('href="mailto:atyushalogistics@gmail.com"', $footer);
    }
}
