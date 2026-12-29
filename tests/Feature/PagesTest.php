<?php

namespace Tests\Feature;

use Database\Seeders\FaqSeeder;
use Database\Seeders\ServiceSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PagesTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed([ServiceSeeder::class, FaqSeeder::class]);
    }

    public function test_home_page_renders_successfully_with_services(): void
    {
        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee('Web Wing. | Home', false);
        $response->assertSee('Powering Your', false);
        $response->assertSee('Web Development', false);
        $response->assertSee('UI/UX Design', false);
        $response->assertSee('Digital Marketing', false);
        $response->assertSee('Tech Consulting', false);
        $response->assertSee('office-work.mp4', false);
        $response->assertDontSee('mdsalim400', false);
    }

    public function test_about_page_renders_successfully(): void
    {
        $response = $this->get('/about');

        $response->assertOk();
        $response->assertSee('Web Wing. | About Us', false);
        $response->assertSee('Building Digital Presence', false);
        $response->assertSee('href="#about-info"', false);
    }

    public function test_services_page_and_redirect_work(): void
    {
        $this->get('/services')->assertRedirect('/service')->assertStatus(301);

        $response = $this->get('/service');

        $response->assertOk();
        $response->assertSee('Web Wing. | Services', false);
        $response->assertSee('Web Development', false);
        $response->assertSee('Tech Consulting', false);
    }

    public function test_faq_page_renders_seeded_items_with_typo_fixed(): void
    {
        $response = $this->get('/faq');

        $response->assertOk();
        $response->assertSee('Web Wing. | Faq', false);
        $response->assertSee('to find answers.', false);
        $response->assertDontSee('answars', false);
        $response->assertSee('What services do you offer?', false);
        $response->assertSee('faq-search-input', false);
    }

    public function test_contact_page_renders_without_legacy_mailer(): void
    {
        $response = $this->get('/contact');

        $response->assertOk();
        $response->assertSee('Web Wing. | Contact Us', false);
        $response->assertSee('Send a Message', false);
        $response->assertDontSee('mail.php', false);
        $response->assertDontSee('mdsalim400', false);
    }

    public function test_sitemap_xml_returns_valid_xml_with_canonical_routes(): void
    {
        $response = $this->get('/sitemap.xml');

        $response->assertOk();
        $this->assertStringContainsString('application/xml', (string) $response->headers->get('Content-Type'));
        $response->assertSee('<urlset', false);
        $response->assertSee(route('home'), false);
        $response->assertSee(route('services.index'), false);
        $response->assertSee(route('about'), false);
        $response->assertSee(route('faq'), false);
        $response->assertSee(route('contact.index'), false);
    }

    public function test_unknown_route_renders_branded_404_page(): void
    {
        $response = $this->get('/non-existent-page-test');

        $response->assertNotFound();
        $response->assertSee('Page Not Found', false);
        $response->assertSee('error.png', false);
        $response->assertSee('Back to Home', false);
    }
}
