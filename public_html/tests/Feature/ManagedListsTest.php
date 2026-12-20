<?php

namespace Tests\Feature;

use App\Models\Client;
use App\Models\ContactChannel;
use App\Models\Office;
use App\Models\Service;
use App\Models\SiteContent;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class ManagedListsTest extends TestCase
{
    use RefreshDatabase;

    public function test_the_migrations_move_in_the_content_the_website_showed_before(): void
    {
        $this->assertSame(6, Service::query()->visible()->count());
        $this->assertSame(9, Client::query()->visible()->count());
        $this->assertSame(['+91 98503 52058', '+91 91723 89232', '+91 97024 74847'], ContactChannel::forWebsite('phone')->pluck('value')->all());
        $this->assertSame(['atyushalogistics@gmail.com'], ContactChannel::forWebsite('email')->pluck('value')->all());
        $this->assertStringContainsString('Ranjangaon Ganpati', Office::forWebsite()->sole()->address);

        $this->get('/')
            ->assertSeeInOrder(['Full Truck Load (FTL)', 'Part Truck Load (PTL)', 'Primary Transportation', 'Secondary Distribution', 'Last-Mile Delivery', 'Reverse Logistics'])
            ->assertSee('Minds Corp. Ltd.')
            ->assertSee('src="'.asset('images/clients/britannia.png').'"', false);
    }

    public function test_the_data_migrations_keep_text_an_admin_had_already_changed(): void
    {
        $servicesMigration = require database_path('migrations/2026_12_20_151418_create_services_table.php');
        $contactsMigration = require database_path('migrations/2026_12_20_151422_create_contact_channels_table.php');
        Schema::drop('services');
        Schema::drop('contact_channels');
        SiteContent::factory()->create(['key' => 'services.service_2_title', 'value' => 'Shared Truck Load']);
        SiteContent::factory()->create(['key' => 'contact.phone_3', 'value' => '+91 90000 11111']);

        $servicesMigration->up();
        $contactsMigration->up();

        $this->assertSame('Shared Truck Load', Service::query()->where('slug', 'part-truck-load')->value('title'));
        $this->assertSame('Full Truck Load (FTL)', Service::query()->where('slug', 'full-truck-load')->value('title'));
        $this->assertSame('+91 90000 11111', ContactChannel::forWebsite('phone')->last()->value);
    }

    public function test_guests_and_non_admins_cannot_manage_lists(): void
    {
        $service = Service::query()->first();

        foreach (['services', 'clients', 'contacts', 'offices'] as $list) {
            $this->get('/admin/'.$list)->assertRedirect(route('admin.login'));
        }

        $this->delete('/admin/services/'.$service->id)->assertRedirect(route('admin.login'));
        $this->actingAs(User::factory()->create())->get('/admin/services')->assertForbidden();
        $this->actingAs(User::factory()->create())->delete('/admin/services/'.$service->id)->assertForbidden();
        $this->assertModelExists($service);
    }

    public function test_an_admin_can_add_a_service_at_a_position_and_it_shows_on_the_website(): void
    {
        $admin = User::factory()->admin()->create();
        $this->actingAs($admin)->get('/admin/services')->assertOk()->assertSee('Full Truck Load (FTL)')->assertSee('Add new');
        $this->actingAs($admin)->get('/admin/services/create')->assertOk()->assertSee('Add service');

        $this->actingAs($admin)->post('/admin/services', [
            'title' => 'Cold Chain Transport',
            'tag' => 'Temperature controlled',
            'description' => 'Reefer trucks for temperature-sensitive cargo.',
            'points' => "Reefer vehicles\n\nLive temperature updates",
            'vehicles' => 'Reefer trucks',
            'cta_label' => 'Plan a cold chain move',
            'image' => UploadedFile::fake()->image('reefer.png', 1600, 1000),
            'position' => 2,
            'is_visible' => '1',
            'seo_title' => 'Cold chain transport from Pune',
            'seo_description' => 'Temperature-controlled road freight.',
        ])->assertRedirect('/admin/services')->assertSessionHasNoErrors();

        $service = Service::query()->where('slug', 'cold-chain-transport')->sole();
        $this->assertSame(['Reefer vehicles', 'Live temperature updates'], $service->points);
        $this->assertSame([1600, 1000], [$service->image_width, $service->image_height]);
        $this->assertSame(range(1, 7), Service::query()->ordered()->pluck('sort_order')->all());
        $this->assertSame(['Full Truck Load (FTL)', 'Cold Chain Transport', 'Part Truck Load (PTL)'], Service::forWebsite()->take(3)->pluck('title')->all());

        $this->get('/'.$service->image_path)->assertOk()->assertHeader('Content-Type', 'image/png');
        $this->get('/')
            ->assertSeeInOrder(['Full Truck Load (FTL)', 'Cold Chain Transport', 'Part Truck Load (PTL)'])
            ->assertSee('src="'.asset($service->image_path).'"', false)
            ->assertSee('<option value="Cold Chain Transport"', false)
            ->assertSee('Service 02 / 07')
            ->assertSee('"name":"Cold chain transport from Pune"', false);

        $this->post('/contact/submit', ['name' => 'Ravi', 'phone' => '9876543210', 'service' => 'Cold Chain Transport'])->assertSessionHasNoErrors();
    }

    public function test_a_new_service_needs_a_name_description_and_photo(): void
    {
        $this->actingAs(User::factory()->admin()->create())
            ->post('/admin/services', ['title' => 'Full Truck Load (FTL)', 'link' => 'javascript:alert(1)', 'image' => UploadedFile::fake()->create('photo.svg', 5, 'image/svg+xml')])
            ->assertSessionHasErrors(['title', 'description', 'image', 'link']);

        $this->assertSame(6, Service::query()->count());
        $this->assertDatabaseCount('stored_images', 0);
    }

    public function test_hiding_a_service_removes_it_from_the_website_until_it_is_shown_again(): void
    {
        $admin = User::factory()->admin()->create();
        $service = Service::query()->where('slug', 'reverse-logistics')->sole();

        $this->actingAs($admin)->patch('/admin/services/'.$service->id.'/visibility')->assertRedirect('/admin/services');

        $this->get('/')->assertDontSee('id="reverse-logistics"', false)->assertDontSee('<option value="Reverse Logistics"', false);
        $this->post('/contact/submit', ['name' => 'Ravi', 'phone' => '9876543210', 'service' => 'Reverse Logistics'])->assertSessionHasErrors('service');
        $this->actingAs($admin)->get('/admin/services')->assertSee('Reverse Logistics')->assertSee('Hidden');

        $this->actingAs($admin)->patch('/admin/services/'.$service->id.'/visibility');

        $this->get('/')->assertSee('id="reverse-logistics"', false);
    }

    public function test_an_admin_can_edit_and_delete_a_service(): void
    {
        $admin = User::factory()->admin()->create();
        $service = Service::factory()->create(['title' => 'Old Name']);
        $this->actingAs($admin)->get('/admin/services/'.$service->id.'/edit')->assertOk()->assertSee('Old Name');

        $this->actingAs($admin)->put('/admin/services/'.$service->id, [
            'title' => 'Project Cargo',
            'slug' => 'project-cargo',
            'description' => 'Oversized loads.',
            'link' => '#fleet',
            'image' => UploadedFile::fake()->image('cargo.png', 800, 500),
            'is_visible' => '1',
        ])->assertSessionHasNoErrors();

        $service->refresh();
        $this->assertSame('project-cargo', $service->slug);
        $this->get('/')->assertSee('<li class="svc-slide" id="project-cargo">', false)->assertSee('href="#fleet"', false);

        $this->actingAs($admin)->delete('/admin/services/'.$service->id)->assertRedirect('/admin/services');

        $this->assertModelMissing($service);
        $this->assertDatabaseCount('stored_images', 0);
        $this->assertSame(range(1, 6), Service::query()->ordered()->pluck('sort_order')->all());
        $this->get('/')->assertDontSee('Project Cargo');
    }

    public function test_a_number_given_to_one_service_moves_it_there_and_renumbers_the_rest(): void
    {
        $ids = Service::query()->ordered()->pluck('id')->all();
        $positions = array_combine($ids, range(1, 6));
        $positions[$ids[5]] = 2;

        $this->actingAs(User::factory()->admin()->create())
            ->put('/admin/services/order', ['positions' => $positions])
            ->assertRedirect('/admin/services');

        $this->assertSame([$ids[0], $ids[5], $ids[1], $ids[2], $ids[3], $ids[4]], Service::query()->ordered()->pluck('id')->all());
        $this->assertSame(range(1, 6), Service::query()->ordered()->pluck('sort_order')->all());
        $this->get('/')->assertSeeInOrder(['id="full-truck-load"', 'id="reverse-logistics"', 'id="part-truck-load"'], false);
    }

    public function test_clients_can_be_added_with_or_without_a_logo_replaced_hidden_and_deleted(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)->post('/admin/clients', ['name' => 'Mindscorp', 'is_visible' => '1'])->assertSessionHasNoErrors();
        $this->actingAs($admin)->post('/admin/clients', ['name' => 'Acme Foods', 'logo' => UploadedFile::fake()->image('acme.png', 300, 100), 'position' => 1, 'is_visible' => '1'])->assertSessionHasNoErrors();

        $acme = Client::query()->where('name', 'Acme Foods')->sole();
        $this->assertSame(1, $acme->sort_order);
        $this->get('/')
            ->assertSee('<span class="client-partner-marquee__name">Mindscorp</span>', false)
            ->assertSee('src="'.asset($acme->logo_path).'"', false)
            ->assertSee('alt="Acme Foods"', false);

        $oldLogo = $acme->logo_path;
        $this->actingAs($admin)->put('/admin/clients/'.$acme->id, ['name' => 'Acme Foods', 'logo' => UploadedFile::fake()->image('acme-2.png', 200, 200), 'is_visible' => '1'])->assertSessionHasNoErrors();
        $this->get('/'.$oldLogo)->assertNotFound();
        $this->get('/')->assertSee('src="'.asset($acme->refresh()->logo_path).'"', false);

        $this->actingAs($admin)->patch('/admin/clients/'.$acme->id.'/visibility');
        $this->get('/')->assertDontSee('Acme Foods');

        $this->actingAs($admin)->delete('/admin/clients/'.$acme->id);
        $this->assertModelMissing($acme);
        $this->assertDatabaseCount('stored_images', 0);
    }

    public function test_a_client_logo_that_no_longer_exists_shows_the_client_name_instead(): void
    {
        Client::factory()->create(['name' => 'Lost Logo Ltd', 'logo_path' => 'images/clients/missing.png', 'logo_width' => 100, 'logo_height' => 50]);

        $this->get('/')->assertDontSee('missing.png')->assertSee('<span class="client-partner-marquee__name">Lost Logo Ltd</span>', false);
    }

    public function test_each_phone_number_and_email_is_its_own_entry_on_the_website(): void
    {
        $admin = User::factory()->admin()->create();
        $this->actingAs($admin)->get('/admin/contacts')->assertOk()->assertSee('Add phone number')->assertSee('Add email address');
        $this->actingAs($admin)->get('/admin/contacts/create?type=email')->assertOk()->assertSee('Add email address');

        $this->actingAs($admin)->post('/admin/contacts', ['type' => 'phone', 'value' => '+91 90000 22222', 'label' => 'Operations', 'is_visible' => '1'])->assertSessionHasNoErrors();
        $this->actingAs($admin)->post('/admin/contacts', ['type' => 'email', 'value' => 'sales@example.com', 'position' => 1, 'is_visible' => '1'])->assertSessionHasNoErrors();
        $this->actingAs($admin)->post('/admin/contacts', ['type' => 'phone', 'value' => 'call us'])->assertSessionHasErrors('value');
        $this->actingAs($admin)->post('/admin/contacts', ['type' => 'email', 'value' => 'not-an-email'])->assertSessionHasErrors('value');

        $content = $this->get('/')->getContent();
        $contact = substr($content, strpos($content, 'id="contact"'), strpos($content, 'id="quote"') - strpos($content, 'id="contact"'));
        $footer = substr($content, strpos($content, '<footer'));

        $this->assertSame(7, substr_count($contact, '<section class="contact-detail"'));
        $this->assertSame(4, substr_count($contact, '<a href="tel:'));
        $this->assertStringContainsString('>Operations</h3>', $contact);
        $this->assertStringContainsString('<a href="tel:+919000022222">+91 90000 22222</a>', $contact);
        $this->assertLessThan(strpos($contact, 'atyushalogistics@gmail.com'), strpos($contact, 'sales@example.com'));
        $this->assertSame(4, substr_count($footer, 'href="tel:'));
        $this->assertStringContainsString('href="mailto:sales@example.com"', $footer);
        $this->assertSame(1, ContactChannel::query()->where('type', 'phone')->where('value', '+91 98503 52058')->value('sort_order'));

        $phone = ContactChannel::query()->where('value', '+91 90000 22222')->sole();
        $this->actingAs($admin)->put('/admin/contacts/'.$phone->id, ['value' => '+91 90000 33333', 'is_visible' => '1'])->assertSessionHasNoErrors();
        $this->assertSame('+91 90000 33333', $phone->refresh()->value);
        $this->actingAs($admin)->delete('/admin/contacts/'.$phone->id);

        $this->get('/')->assertDontSee('90000 22222')->assertDontSee('90000 33333');
    }

    public function test_each_office_is_its_own_column_with_its_address_phone_and_email(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)->post('/admin/offices', [
            'name' => 'Mumbai branch',
            'address' => 'Andheri East, Mumbai 400069',
            'phone' => '+91 90000 44444',
            'email' => 'mumbai@example.com',
            'is_visible' => '1',
        ])->assertSessionHasNoErrors();
        $this->actingAs($admin)->post('/admin/offices', ['name' => 'No address'])->assertSessionHasErrors('address');

        $this->get('/')
            ->assertSee('>Mumbai branch</h3>', false)
            ->assertSee('<p>Andheri East, Mumbai 400069</p>', false)
            ->assertSee('<a href="tel:+919000044444">+91 90000 44444</a>', false)
            ->assertSee('<a href="mailto:mumbai@example.com">mumbai@example.com</a>', false)
            ->assertSeeInOrder(['Ranjangaon Ganpati', 'Andheri East']);

        $this->actingAs($admin)->delete('/admin/offices/'.Office::query()->where('name', 'Mumbai branch')->value('id'));
        $this->get('/')->assertDontSee('Mumbai branch');
    }

    public function test_instagram_and_facebook_show_as_icons_using_the_admin_links(): void
    {
        $content = $this->get('/')->getContent();
        $contact = substr($content, strpos($content, 'id="contact"'), strpos($content, 'id="quote"') - strpos($content, 'id="contact"'));

        $this->assertStringNotContainsString('contact-social-heading', $contact);
        $this->assertStringContainsString('<ul class="contact-information__socials" aria-label="Social media">', $contact);
        $this->assertStringContainsString('href="https://www.instagram.com/vakratundtransport2791/" target="_blank" rel="noopener noreferrer" aria-label="Instagram"', $contact);
        $this->assertStringContainsString('href="https://www.facebook.com/" target="_blank" rel="noopener noreferrer" aria-label="Facebook"', $contact);
        $this->assertStringContainsString('href="https://wa.me/919850352058" target="_blank" rel="noopener noreferrer" aria-label="WhatsApp"', $contact);

        $this->actingAs(User::factory()->admin()->create())
            ->put('/admin/content/contact', ['content' => ['facebook_url' => 'https://www.facebook.com/atyushalogistics']])
            ->assertSessionHasNoErrors();
        SiteContent::forgetSavedValues();

        $this->assertSame(2, substr_count($this->get('/')->getContent(), 'href="https://www.facebook.com/atyushalogistics" target="_blank" rel="noopener noreferrer" aria-label="Facebook"'));
    }

    public function test_seo_and_sharing_tags_appear_once_and_can_be_edited(): void
    {
        $this->actingAs(User::factory()->admin()->create())->put('/admin/content/seo', ['content' => [
            'meta_title' => 'Pune Truck Transport | Atyusha',
            'meta_description' => 'Trucks from Pune.',
            'meta_keywords' => 'trucks, pune',
            'og_title' => 'Share title',
            'og_description' => 'Share description',
            'og_image' => UploadedFile::fake()->image('share.png', 1200, 630),
        ]])->assertSessionHasNoErrors();
        SiteContent::forgetSavedValues();

        $content = $this->get('/?service=x')->assertOk()->getContent();
        $ogImage = SiteContent::text('seo.og_image');

        $this->assertMatchesRegularExpression('#^media/\d+$#', $ogImage);

        foreach ([
            '<title>Pune Truck Transport | Atyusha</title>',
            '<meta name="description" content="Trucks from Pune.">',
            '<meta name="keywords" content="trucks, pune">',
            '<link rel="canonical" href="'.route('home').'">',
            '<meta property="og:title" content="Share title">',
            '<meta property="og:description" content="Share description">',
            '<meta property="og:image" content="'.asset($ogImage).'">',
        ] as $tag) {
            $this->assertSame(1, substr_count($content, $tag), $tag);
        }

        foreach (['<title>', 'name="description"', 'name="keywords"', 'rel="canonical"', 'property="og:title"', 'property="og:image"'] as $tag) {
            $this->assertSame(1, substr_count($content, $tag), $tag);
        }
    }

    public function test_the_hero_video_is_muted_and_has_no_sound_track(): void
    {
        $this->get('/')->assertSee('muted', false);

        $this->assertStringNotContainsString('mp4a', (string) file_get_contents(public_path('videos/hero-truck.mp4'), length: 8192));
    }
}
