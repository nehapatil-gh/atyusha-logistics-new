<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HomePageTest extends TestCase
{
    use RefreshDatabase;

    public function test_homepage_displays_company_details_and_transport_services(): void
    {
        $response = $this->get('/');

        $response->assertOk()
            ->assertViewIs('pages.home')
            ->assertSee('ATYUSHA LOGISTICS LLP')
            ->assertSee('Logistics company in Pune')
            ->assertSee('Industrial road freight from Pune, <span class="hero__accent">delivered with precision.</span>', false)
            ->assertSee('ATYUSHA LOGISTICS LLP is a road transport company in Ranjangaon Ganpati, Pune, moving full truck load (FTL) and part truck load (PTL) freight for manufacturing, FMCG, industrial and corporate businesses across Maharashtra and India.')
            ->assertSee('Request a Freight Quote')
            ->assertSee('Explore Transport Services')
            ->assertSee('Our trusted partners')
            ->assertSee('client-partner-marquee--right-to-left', false)
            ->assertSee('Britannia Industries Ltd.')
            ->assertSee('ITC Ltd.')
            ->assertSee('Whirlpool of India')
            ->assertSee('LG Electronics')
            ->assertSee('Minds Corp. Ltd.')
            ->assertSee('Atharva Metal Pvt. Ltd.')
            ->assertSee('alt="Britannia Industries Ltd."', false)
            ->assertSee('alt="ITC Ltd."', false)
            ->assertSee('src="'.asset('images/clients/uno-minda.webp').'"', false)
            ->assertSee('alt="UNO Minda"', false)
            ->assertSee('src="'.asset('images/clients/atharva.webp').'"', false)
            ->assertSee('alt="Atharva Metal Pvt. Ltd."', false)
            ->assertSee('src="'.asset('images/clients/vakratund-transport.webp').'"', false)
            ->assertSee('alt="Vakratund Transport"', false)
            ->assertSee('src="'.asset('images/clients/morde.webp').'"', false)
            ->assertSee('alt="Morde"', false)
            ->assertDontSee('Client names are listed as supplied in the company profile.')
            ->assertSee('Verified operating scale')
            ->assertSee('Road freight capacity proven since 2015')
            ->assertSee('4000+')
            ->assertSee('30+')
            ->assertSee('₹3 Cr')
            ->assertSee('Freight transportation services')
            ->assertSeeText('Road transport services for every load size')
            ->assertSee('Full Truck Load (FTL)')
            ->assertSee('Part Truck Load (PTL)')
            ->assertSee('Primary Transportation')
            ->assertSee('Secondary Distribution')
            ->assertSee('Last-Mile Delivery')
            ->assertSeeText('Vehicles matched to the cargo')
            ->assertSee('Dispatch coordination')
            ->assertSee('Road safety and vehicle readiness')
            ->assertSee('Documentation and compliance')
            ->assertSee('Sector trust')
            ->assertSeeText('Serving manufacturing, FMCG, industrial and corporate operations across India with dependable freight coordination.')
            ->assertSee('Growth since 2015')
            ->assertSee('ATYUSHA LOGISTICS LLP founded to coordinate road freight for industrial cargo.')
            ->assertSee('4000+ vehicle placements and 30+ customers supported by 24/7 operational support and MIS reporting.')
            ->assertSee('href="#about"', false)
            ->assertSee('href="#services"', false)
            ->assertSee('href="#fleet"', false)
            ->assertSee('href="#clients"', false)
            ->assertSee('href="#contact"', false)
            ->assertDontSee('images/fleet/', false)
            ->assertDontSee('atyusha-branded/fleet', false)
            ->assertDontSee('atyusha-container-truck.webp', false)
            ->assertDontSee('fleet-photo-credit', false)
            ->assertDontSee('Photos via Wikimedia Commons')
            ->assertSee('images/atyusha-logo.jpg')
            ->assertSee('Fleet & Infrastructure')
            ->assertSee('Office No. 39, Mahaganapati Vyapar Sankul, Ranjangaon Ganpati, Pune, Maharashtra – 412209, India')
            ->assertSee('mailto:atyushalogistics@gmail.com', false)
            ->assertDontSee('AtyushaLogistics2@gmail.com')
            ->assertSee('tel:+919850352058', false)
            ->assertDontSee('Subscribe to our newsletter')
            ->assertDontSee('id="newsletter-email"', false)
            ->assertDontSee('aria-label="Facebook"', false)
            ->assertSee('Instagram')
            ->assertDontSee('TikTok')
            ->assertSee('WhatsApp')
            ->assertSee('<p class="site-footer__copyright">&copy; 2026 <strong class="site-footer__company">ATYUSHA LOGISTICS LLP</strong>. All rights reserved.</p>', false)
            ->assertSeeText('© 2026 ATYUSHA LOGISTICS LLP. All rights reserved.')
            ->assertSeeText('Designed and Developed by Ventar Solutions');
    }

    public function test_homepage_has_seo_metadata_single_h1_and_verified_structured_data(): void
    {
        $response = $this->get('/')->assertOk();
        $html = $response->getContent();

        $response
            ->assertSee('<title>Logistics &amp; Transport Company in Pune | Atyusha Logistics</title>', false)
            ->assertSee('<meta name="description" content="Pune logistics and transport company since 2015. FTL, PTL, industrial and commercial road freight services across Maharashtra and India. Request a quote.">', false);

        $this->assertSame(1, substr_count($html, '<h1'));

        preg_match('/<script type="application\/ld\+json">(.*?)<\/script>/s', $html, $schemaMatch);
        $schema = json_decode($schemaMatch[1] ?? '', true);

        $this->assertSame('LocalBusiness', $schema['@type']);
        $this->assertSame('ATYUSHA LOGISTICS LLP', $schema['name']);
        $this->assertSame('2015', $schema['foundingDate']);
        $this->assertSame('412209', $schema['address']['postalCode']);
    }

    public function test_homepage_hero_plays_the_supplied_video_once_above_the_existing_introduction(): void
    {
        $this->assertFileExists(public_path('videos/hero-truck.mp4'));
        $this->assertFileExists(public_path('images/atyusha-branded/hero-truck-poster.webp'));

        $response = $this->get('/')->assertOk();
        $content = $response->getContent();
        $videoTag = substr($content, strpos($content, '<video'), strpos($content, '</video>') - strpos($content, '<video'));

        foreach (['autoplay', 'muted', 'playsinline', 'preload="metadata"', 'poster="'.asset('images/atyusha-branded/hero-truck-poster.webp').'"', '<source src="'.asset('videos/hero-truck.mp4').'" type="video/mp4">'] as $attribute) {
            $this->assertStringContainsString($attribute, $videoTag);
        }

        $this->assertStringNotContainsString('loop', $videoTag);

        $response->assertDontSee('hero-cine__img', false)
            ->assertDontSee('hero-tata-truck', false)
            ->assertSeeInOrder([
                'id="home"',
                '<video',
                'href="#hero-intro" data-hero-video-next',
                'id="hero-intro"',
                'Industrial road freight from Pune',
                'ATYUSHA LOGISTICS LLP is a road transport company in Ranjangaon Ganpati, Pune',
                'href="#contact">Request a Freight Quote</a>',
                'href="#services"',
                'Explore Transport Services',
                'Ranjangaon Ganpati, Pune, Maharashtra',
                'Established 2015',
                'Road freight coordination',
                'id="operating-scale"',
            ], false);
    }
}
