<?php

namespace Tests\Feature;

use App\Mail\EnquiryReceived;
use App\Mail\NewEnquiry;
use App\Models\ContactMessage;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class InternationalSiteTest extends TestCase
{
    use RefreshDatabase;

    protected bool $seed = true;

    public function test_every_international_page_renders_with_the_live_canonical(): void
    {
        $paths = array_keys(\App\Http\Controllers\SeoController::STATIC_PAGES);
        foreach (config('content.services') as $s) {
            $paths[] = '/services/'.$s['slug'];
        }
        foreach (config('content.work') as $w) {
            $paths[] = '/work/'.$w['slug'];
        }
        foreach (config('blog') as $p) {
            $paths[] = '/blog/'.$p['slug'];
        }
        foreach (config('content.projects') as $p) {
            $paths[] = '/work/'.$p['slug'];
        }

        foreach ($paths as $path) {
            $this->get($path)
                ->assertOk()
                ->assertSee('<link rel="canonical" href="https://growmiotech.com'.($path === '/' ? '/' : $path).'">', false)
                ->assertDontSee('agency.learningwithearning')
                ->assertDontSee('geo.region');
        }
    }

    public function test_old_urls_redirect_and_the_pakistan_section_is_gone(): void
    {
        $this->get('/pakistan')->assertStatus(301)->assertRedirect('/');
        $this->get('/pakistan/pricing')->assertStatus(301)->assertRedirect('/pricing');
        $this->get('/pakistan/services/seo')->assertStatus(301)->assertRedirect('/services');
        $this->get('/portfolio')->assertStatus(301)->assertRedirect('/work');
        $this->get('/solutions')->assertStatus(301)->assertRedirect('/services');
        $this->get('/services/seo')->assertStatus(301)->assertRedirect('/services');
        $this->get('/work/one-tech-mart')->assertStatus(301)->assertRedirect('/work/onetechsmart');
        $this->get('/api/services')->assertNotFound();
        $this->get('/does-not-exist')->assertNotFound()->assertSee('noindex', false);
        $this->get('/')->assertDontSee('/pakistan', false)->assertDontSee('Rs ');
    }

    public function test_only_younis_is_on_the_team(): void
    {
        $this->get('/about')->assertOk()->assertSee('Muhammad Younis')->assertDontSee('Sana');
        $this->get('/work/onetechsmart')->assertOk()->assertSee('OneTechSmart')->assertDontSee('One Tech Mart');
    }

    public function test_admin_create_uses_the_configured_email(): void
    {
        $this->artisan('admin:create', ['password' => 'a-strong-test-password'])
            ->expectsQuestion('Email (used to log in)', config('admin.email'))
            ->assertSuccessful();

        $this->assertDatabaseHas('users', ['email' => 'younisofficial2566@gmail.com']);
        $this->post('/admin/login', ['email' => 'younisofficial2566@gmail.com', 'password' => 'a-strong-test-password'])
            ->assertRedirect(route('admin.messages'));
    }

    public function test_sitemap_and_robots(): void
    {
        $this->get('/sitemap.xml')->assertOk()
            ->assertSee('<loc>https://growmiotech.com/services/white-label-laravel-development</loc>', false)
            ->assertSee('<loc>https://growmiotech.com/blog/custom-crm-vs-off-the-shelf-uae</loc>', false);
        $this->get('/robots.txt')->assertOk()->assertSee('Sitemap: https://growmiotech.com/sitemap.xml');
    }

    public function test_contact_form_saves_and_emails_the_enquiry(): void
    {
        Mail::fake();

        $this->post('/contact', [
            'name' => 'Test Person',
            'email' => 'test@example.com',
            'country' => 'UAE',
            'service' => 'crm-whatsapp-automation',
            'message' => 'We need a WhatsApp CRM for a sales team of five people.',
            'started_at' => time() - 30,
        ])->assertRedirect('/contact?sent=1#form');

        $this->assertDatabaseHas('contact_messages', ['email' => 'test@example.com', 'country' => 'UAE']);
        Mail::assertSent(NewEnquiry::class, fn ($m) => $m->hasTo('hello@growmiotech.com') && $m->hasTo('younisofficial2566@gmail.com'));
        Mail::assertSent(EnquiryReceived::class, fn ($m) => $m->hasTo('test@example.com'));
    }

    public function test_contact_form_validates_and_blocks_spam(): void
    {
        Mail::fake();

        $this->post('/contact', ['name' => '', 'email' => 'nope', 'message' => 'short'])
            ->assertSessionHasErrors(['name', 'email', 'message']);

        // Honeypot filled → fake success, nothing saved
        $this->post('/contact', [
            'name' => 'Bot', 'email' => 'bot@example.com', 'message' => 'Buy cheap things now, best offer here!!!',
            'website' => 'http://spam.example', 'started_at' => time() - 30,
        ])->assertRedirect('/contact?sent=1#form');

        // Submitted too fast → fake success, nothing saved
        $this->post('/contact', [
            'name' => 'Bot', 'email' => 'bot@example.com', 'message' => 'Buy cheap things now, best offer here!!!',
            'started_at' => time(),
        ])->assertRedirect('/contact?sent=1#form');

        $this->assertSame(0, ContactMessage::count());
        Mail::assertNothingSent();
    }

    public function test_placeholders_are_never_printed(): void
    {
        $this->get('/pricing')->assertOk()->assertDontSee('[PRICE_')->assertSee('Fixed quote after a short call');
        $this->get('/')->assertDontSee('[CALENDLY_LINK]')->assertDontSee('googletagmanager');

        config(['agency.prices.hourly_usd' => '25', 'agency.ga4_id' => 'G-TEST123']);
        $this->get('/pricing')->assertSee('$25 / hour')->assertSee('G-TEST123');
    }

    public function test_testimonials_stay_hidden_until_real_ones_are_added(): void
    {
        $this->get('/')->assertDontSee('What clients say');
        config(['testimonials' => [['quote' => 'Real quote', 'name' => 'Real Person']]]);
        $this->get('/')->assertSee('What clients say');
    }
}
