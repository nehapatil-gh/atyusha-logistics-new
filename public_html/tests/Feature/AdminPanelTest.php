<?php

namespace Tests\Feature;

use App\Models\ContactChannel;
use App\Models\Service;
use App\Models\SiteContent;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class AdminPanelTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_are_sent_to_the_login_page(): void
    {
        $this->get('/admin')->assertRedirect(route('admin.login'));
        $this->get('/admin/content/hero')->assertRedirect(route('admin.login'));
        $this->put('/admin/content/hero', ['content' => ['title' => 'Changed']])->assertRedirect(route('admin.login'));

        $this->assertDatabaseCount('site_contents', 0);
    }

    public function test_users_who_are_not_admins_cannot_sign_in_or_open_the_panel(): void
    {
        $user = User::factory()->create();

        $this->post('/admin/login', ['email' => $user->email, 'password' => 'password'])
            ->assertSessionHasErrors('email');
        $this->assertGuest();

        $this->actingAs($user)->get('/admin')->assertForbidden();
        $this->actingAs($user)->put('/admin/content/hero', ['content' => ['title' => 'Changed']])->assertForbidden();
    }

    public function test_an_admin_can_sign_in_and_sign_out(): void
    {
        $admin = User::factory()->admin()->create();

        $this->get('/admin/login')->assertOk()->assertSee('Admin sign in');

        $this->post('/admin/login', ['email' => $admin->email, 'password' => 'password'])
            ->assertRedirect(route('admin.dashboard'));
        $this->assertAuthenticatedAs($admin);
        $this->assertSame(url('/admin/dashboard'), route('admin.dashboard'));

        $this->get('/admin')->assertRedirect('/admin/dashboard');
        $this->get('/admin/login')->assertRedirect(route('admin.dashboard'));
        $this->get('/admin/dashboard')
            ->assertOk()
            ->assertSee('noindex, nofollow', false)
            ->assertSee('Homepage hero')
            ->assertSee('Contact details');

        $this->post('/admin/logout')->assertRedirect(route('admin.login'));
        $this->assertGuest();
    }

    public function test_sign_in_is_locked_after_five_wrong_passwords(): void
    {
        $this->freezeTime();
        $admin = User::factory()->admin()->create();

        foreach (range(1, 5) as $attempt) {
            $this->post('/admin/login', ['email' => $admin->email, 'password' => 'wrong-password'])->assertSessionHasErrors('email');
        }

        $this->post('/admin/login', ['email' => $admin->email, 'password' => 'password'])
            ->assertSessionHasErrors(['email' => 'Too many login attempts. Please try again in 60 seconds.']);
        $this->assertGuest();
    }

    public function test_saved_text_replaces_the_default_on_the_website(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->put('/admin/content/hero', ['content' => ['title' => 'Freight that <arrives> on time,', 'primary_button' => 'Get pricing']])
            ->assertRedirect(route('admin.content.edit', 'hero'))
            ->assertSessionHas('status');

        $this->assertDatabaseHas('site_contents', ['key' => 'hero.title', 'value' => 'Freight that <arrives> on time,']);
        $this->assertDatabaseMissing('site_contents', ['key' => 'hero.description']);

        SiteContent::forgetSavedValues();

        $this->get('/')
            ->assertOk()
            ->assertSee('<h1 id="hero-title">Freight that &lt;arrives&gt; on time, <span class="hero__accent">delivered with precision.</span></h1>', false)
            ->assertSee('href="#contact">Get pricing</a>', false)
            ->assertDontSee('Industrial road freight from Pune,');
    }

    public function test_clearing_a_field_or_saving_the_default_shows_the_default_again(): void
    {
        $admin = User::factory()->admin()->create();
        SiteContent::factory()->create(['key' => 'hero.title', 'value' => 'Old title']);
        SiteContent::factory()->create(['key' => 'hero.eyebrow', 'value' => 'Old eyebrow']);

        $this->actingAs($admin)
            ->put('/admin/content/hero', ['content' => ['title' => '', 'eyebrow' => 'Logistics company in Pune']])
            ->assertSessionHasNoErrors();

        $this->assertDatabaseCount('site_contents', 0);

        SiteContent::forgetSavedValues();

        $this->get('/')->assertSee('Industrial road freight from Pune,')->assertSee('Logistics company in Pune');
    }

    public function test_phone_numbers_and_figures_keep_working_links_and_counters_when_edited(): void
    {
        ContactChannel::query()->where('type', 'phone')->ordered()->first()->update(['value' => '+91 99999 00000']);
        SiteContent::factory()->create(['key' => 'scale.stat_1_value', 'value' => '5000+']);
        SiteContent::factory()->create(['key' => 'scale.stat_2_value', 'value' => 'Pan-India']);

        $content = $this->get('/')->assertOk()->getContent();

        $this->assertSame(2, substr_count($content, '<a href="tel:+919999900000">'));
        $this->assertStringContainsString('<span class="scale-card__value" data-counter="5000" data-suffix="+">5000+</span>', $content);
        $this->assertStringContainsString('<span class="scale-card__value">Pan-India</span>', $content);
        $this->assertStringContainsString('data-prefix="₹" data-suffix=" Cr">₹3 Cr</span>', $content);
    }

    public function test_renamed_services_are_the_choices_the_quotation_form_accepts(): void
    {
        Service::query()->where('slug', 'full-truck-load')->update(['title' => 'Dedicated Truck']);

        $this->get('/')
            ->assertSee('data-select-service="Dedicated Truck"', false)
            ->assertSee('<option value="Dedicated Truck"', false)
            ->assertDontSee('<option value="Full Truck Load (FTL)"', false);

        $this->post('/contact/submit', ['name' => 'Ravi', 'phone' => '9876543210', 'service' => 'Full Truck Load (FTL)'])
            ->assertSessionHasErrors('service');

        $this->post('/contact/submit', ['name' => 'Ravi', 'phone' => '9876543210', 'service' => 'Dedicated Truck'])
            ->assertSessionHasNoErrors();
    }

    public function test_invalid_values_are_rejected_without_saving_anything(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->from('/admin/content/contact')
            ->put('/admin/content/contact', ['content' => [
                'facebook_url' => 'not a link',
                'instagram_url' => 'javascript:alert(1)',
                'intro' => str_repeat('a', 256),
            ]])
            ->assertRedirect('/admin/content/contact')
            ->assertSessionHasErrors(['content.facebook_url', 'content.instagram_url', 'content.intro']);

        $this->assertDatabaseCount('site_contents', 0);
        $this->actingAs($admin)->get('/admin/content/not-a-section')->assertNotFound();
    }

    public function test_an_uploaded_logo_is_kept_in_the_database_and_shown_in_the_header_and_footer(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->put('/admin/content/general', ['content' => ['logo_image' => UploadedFile::fake()->image('logo.png', 120, 110)]])
            ->assertSessionHasNoErrors();

        $logoPath = SiteContent::query()->where('key', 'general.logo_image')->value('value');

        $this->assertMatchesRegularExpression('#^media/\d+$#', $logoPath);
        $this->assertFileDoesNotExist(public_path($logoPath));
        $this->get('/'.$logoPath)->assertOk()->assertHeader('Content-Type', 'image/png');

        SiteContent::forgetSavedValues();
        $content = $this->get('/')->getContent();

        $this->assertSame(2, substr_count($content, 'src="'.asset($logoPath).'" alt="" width="120" height="110"'));

        $this->actingAs($admin)
            ->put('/admin/content/general', ['content' => ['logo_image' => UploadedFile::fake()->create('logo.svg', 10, 'image/svg+xml')]])
            ->assertSessionHasErrors('content.logo_image');

        $this->actingAs($admin)
            ->put('/admin/content/general', ['content' => ['logo_image' => UploadedFile::fake()->image('new-logo.png', 90, 90)]])
            ->assertSessionHasNoErrors();

        $this->assertDatabaseCount('stored_images', 1);
        $this->get('/'.$logoPath)->assertNotFound();
    }

    public function test_a_saved_image_whose_upload_is_gone_shows_the_original_image(): void
    {
        SiteContent::factory()->create(['key' => 'general.logo_image', 'value' => 'uploads/site/missing-logo.png']);

        $this->get('/')
            ->assertDontSee('uploads/site/missing-logo.png')
            ->assertSee('src="'.asset('images/icons/atyusha-mark.png').'"', false);
    }

    public function test_the_website_shows_default_content_before_the_migration_has_run(): void
    {
        Schema::drop('site_contents');
        SiteContent::forgetSavedValues();

        $this->get('/')->assertOk()->assertSee('Industrial road freight from Pune,');
    }

    public function test_the_admin_create_command_creates_an_admin_who_can_sign_in(): void
    {
        $this->artisan('admin:create', ['email' => 'Owner@Example.com'])
            ->expectsQuestion('Password (at least 12 characters)', 'a-long-secret-1')
            ->expectsQuestion('Confirm password', 'a-long-secret-1')
            ->assertSuccessful();

        $this->assertTrue(User::query()->where('email', 'owner@example.com')->value('is_admin'));

        $this->post('/admin/login', ['email' => 'owner@example.com', 'password' => 'a-long-secret-1'])
            ->assertRedirect(route('admin.dashboard'));

        $this->artisan('admin:create', ['email' => 'short@example.com'])
            ->expectsQuestion('Password (at least 12 characters)', 'short')
            ->expectsQuestion('Confirm password', 'short')
            ->assertFailed();

        $this->assertDatabaseMissing('users', ['email' => 'short@example.com']);
    }
}
