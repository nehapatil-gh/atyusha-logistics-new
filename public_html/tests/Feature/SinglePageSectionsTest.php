<?php

namespace Tests\Feature;

use App\Models\Service;
use App\Providers\AppServiceProvider;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\URL;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class SinglePageSectionsTest extends TestCase
{
    use RefreshDatabase;

    public function test_homepage_renders_every_section_in_navigation_order(): void
    {
        $response = $this->get('/')->assertOk()->assertViewIs('pages.home');

        $response->assertSeeInOrder([
            'id="home"',
            'id="about"',
            'id="services"',
            'id="fleet"',
            'id="operations"',
            'id="clients"',
            'id="contact"',
            'class="site-footer',
        ], false);

        $response->assertSeeInOrder([
            'href="#home" aria-current="page">Home</a>',
            'href="#about">About Us</a>',
            'href="#services">Services</a>',
            'href="#fleet">Fleet &amp; Infrastructure</a>',
            'href="#operations">Operations</a>',
            'href="#clients">Our Clients</a>',
            'href="#contact">Contact</a>',
        ], false);

        $this->assertSame(1, substr_count($response->getContent(), '<h1'));
    }

    public function test_about_section_shows_company_story_and_growth(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSeeText('Built on dependable freight coordination')
            ->assertSee('Since 2015, ATYUSHA LOGISTICS LLP has supported industrial and commercial businesses with reliable road freight coordination.')
            ->assertSee('images/atyusha-branded/atyusha-container-truck-highway.webp', false)
            ->assertSee('Growth since 2015');
    }

    public function test_services_showcase_has_a_photo_tab_and_quote_link_for_each_service(): void
    {
        $response = $this->get('/')->assertOk();
        $content = $response->getContent();

        foreach (Service::forWebsite() as $service) {
            $this->assertFileExists(public_path($service->image_path));
            $this->assertFileExists(public_path($service->smallImagePath()));

            $response
                ->assertSee('src="'.asset($service->image_path).'"', false)
                ->assertSee('<li class="svc-slide" id="'.$service->slug.'">', false)
                ->assertSee('href="#'.$service->slug.'" data-slider-tab', false)
                ->assertSee('data-select-service="'.e($service->title).'"', false)
                ->assertSee($service->description);
        }

        $this->assertSame(6, substr_count($content, '<li class="svc-slide"'));
        $servicesSection = substr($content, strpos($content, 'id="services"'), strpos($content, 'id="fleet"') - strpos($content, 'id="services"'));

        $this->assertSame(0, substr_count($servicesSection, 'alt=""'));
    }

    public function test_fleet_and_operations_sections_show_vehicles_and_workflow(): void
    {
        $response = $this->get('/')->assertOk();

        $response
            ->assertSeeInOrder(['Tata Ace', 'Tata 407', 'Tata 709 / 909', '22 FT Vehicles', 'Container Trucks'])
            ->assertSee('Full load or shared capacity.')
            ->assertSeeInOrder([
                'Share the requirement',
                'Vehicle matched and placed',
                'Loading and documentation',
                'In-transit coordination',
                'Delivery and POD',
            ]);

        $content = $response->getContent();

        $this->assertSame(5, substr_count($content, 'class="journey-step"'));
        $this->assertSame(1, substr_count($content, 'data-journey '));
        $this->assertStringContainsString('class="ops-journey__truck"', $content);
        $this->assertStringNotContainsString('svc-process-track', $content);
    }

    /**
     * @return array<string, array{string, string}>
     */
    public static function legacyPages(): array
    {
        return [
            'about' => ['/about', 'about'],
            'services' => ['/services', 'services'],
            'fleet' => ['/fleet', 'fleet'],
            'clients' => ['/clients', 'clients'],
            'contact' => ['/contact', 'contact'],
        ];
    }

    #[DataProvider('legacyPages')]
    public function test_legacy_page_urls_permanently_redirect_to_their_homepage_section(string $path, string $section): void
    {
        $this->get($path)
            ->assertStatus(301)
            ->assertRedirect(route('home').'#'.$section);
    }

    public function test_legacy_redirect_keeps_the_query_string(): void
    {
        $this->get('/contact?service=Reverse%20Logistics')
            ->assertRedirect(route('home', ['service' => 'Reverse Logistics']).'#contact');
    }

    public function test_branded_fleet_photos_are_stored_locally_and_shown_on_the_page(): void
    {
        $content = $this->get('/')->assertOk()->getContent();

        foreach (['hero-truck', 'atyusha-container-truck-highway', 'atyusha-box-truck-yard', 'atyusha-tata-ace-ev'] as $photo) {
            $this->assertFileExists(public_path('images/atyusha-branded/'.$photo.'.webp'));
            $this->assertFileExists(public_path('images/atyusha-branded/'.$photo.'-960.webp'));
            $this->assertStringContainsString('src="'.asset('images/atyusha-branded/'.$photo.'.webp').'"', $content);
        }

        $this->assertSame(4, substr_count($content, '<figure class="fleet-shot '));
        $this->assertStringNotContainsString('images/photos/fleet-depot', $content);
    }

    public function test_browser_tab_icons_use_the_atyusha_mark(): void
    {
        $response = $this->get('/')->assertOk();

        $response
            ->assertSee('<link rel="icon" href="'.asset('favicon.ico').'"', false)
            ->assertSee(asset('images/icons/favicon-32x32.png'), false)
            ->assertSee(asset('images/icons/apple-touch-icon.png'), false)
            ->assertSee('<link rel="manifest" href="'.asset('site.webmanifest').'"', false);

        $this->assertGreaterThan(0, filesize(public_path('favicon.ico')));

        foreach (['favicon-32x32.png', 'icon-192.png', 'icon-512.png', 'apple-touch-icon.png'] as $icon) {
            $this->assertFileExists(public_path('images/icons/'.$icon));
        }

        $manifest = json_decode(file_get_contents(public_path('site.webmanifest')), true, flags: JSON_THROW_ON_ERROR);
        $this->assertSame('/images/icons/icon-512.png', $manifest['icons'][1]['src']);
    }

    public function test_header_and_footer_share_the_atyusha_logo_mark(): void
    {
        $content = $this->get('/')->assertOk()->getContent();

        $this->assertSame(1, substr_count($content, 'class="brand-logo brand-logo--dark site-logo"'));
        $this->assertSame(1, substr_count($content, 'class="brand-logo brand-logo--light site-footer__logo"'));
        $this->assertSame(2, substr_count($content, 'class="brand-logo__mark" src="'.asset('images/icons/atyusha-mark.png').'"'));
        $this->assertFileExists(public_path('images/icons/atyusha-mark.png'));
        $this->assertSame(2, substr_count($content, '<span class="brand-logo__name">ATYUSHA</span>'));
        $this->assertStringNotContainsString('<img src="'.asset('images/atyusha-logo.jpg').'"', $content);
    }

    public function test_fleet_category_count_matches_the_listed_categories(): void
    {
        $content = $this->get('/')->assertOk()->getContent();

        $fleetSection = substr($content, strpos($content, 'id="fleet"'), strpos($content, 'id="operations"') - strpos($content, 'id="fleet"'));

        $this->assertStringContainsString('<strong>5</strong> vehicle categories', $fleetSection);
        $this->assertSame(5, substr_count($fleetSection, '<span class="fleet-x__num"'));
        $this->assertStringNotContainsString('fleet-x__badge', $fleetSection);
    }

    public function test_every_local_image_referenced_on_the_home_page_exists(): void
    {
        $content = $this->get('/')->assertOk()->getContent();

        preg_match_all('#'.preg_quote(url('/'), '#').'/([^\s"\'<>,]+\.(?:webp|jpe?g|png|svg|ico|gif))#i', str_replace('\\/', '/', $content), $matches);
        $imagePaths = array_unique($matches[1]);

        $this->assertGreaterThan(20, count($imagePaths));

        foreach ($imagePaths as $imagePath) {
            $directoryListing = scandir(dirname(public_path($imagePath))) ?: [];

            $this->assertContains(basename($imagePath), $directoryListing, "Referenced image is missing or differs in letter case: {$imagePath}");
        }
    }

    public function test_image_urls_and_redirects_use_https_behind_an_https_proxy(): void
    {
        $host = parse_url(url('/'), PHP_URL_HOST).(parse_url(url('/'), PHP_URL_PORT) ? ':'.parse_url(url('/'), PHP_URL_PORT) : '');

        $content = $this->withHeaders(['X-Forwarded-Proto' => 'https'])->get('/')->assertOk()->getContent();

        $this->assertStringContainsString('srcset="https://'.$host.'/images/', $content);
        $this->assertStringContainsString('poster="https://'.$host.'/images/atyusha-branded/hero-truck-poster.webp"', $content);
        $this->assertStringContainsString('src="https://'.$host.'/videos/hero-truck.mp4"', $content);
        $this->assertStringNotContainsString('http://'.$host.'/', $content);

        $this->withHeaders(['X-Forwarded-Proto' => 'https'])
            ->get('/fleet')
            ->assertMovedPermanently()
            ->assertRedirect('https://'.$host.'#fleet');
    }

    public function test_an_https_app_url_forces_https_links(): void
    {
        config(['app.url' => 'https://atyusha-logistics.test']);
        (new AppServiceProvider($this->app))->boot();

        $this->assertStringStartsWith('https://', asset('images/atyusha-branded/hero-truck.webp'));

        URL::forceScheme(null);
    }
}
