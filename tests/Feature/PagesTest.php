<?php

namespace Tests\Feature;

use App\Models\Project;
use Database\Seeders\FaqSeeder;
use Database\Seeders\ProjectSeeder;
use Database\Seeders\ServiceSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PagesTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed([ServiceSeeder::class, ProjectSeeder::class, FaqSeeder::class]);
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
        $response->assertSee('Admin Demo', false);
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

    public function test_services_page_detail_and_redirect_work(): void
    {
        $this->get('/services')->assertRedirect('/service')->assertStatus(301);

        $response = $this->get('/service');

        $response->assertOk();
        $response->assertSee('Web Wing. | Services', false);
        $response->assertSee('Web Development', false);
        $response->assertSee('View Details', false);

        $detail = $this->get('/services/web-development');
        $detail->assertOk();
        $detail->assertSee('Web Wing. | Web Development', false);
        $detail->assertSee('Deliverables', false);
        $detail->assertSee('Laravel 13', false);
        $detail->assertSee('FinPulse Analytics SaaS', false);
    }

    public function test_projects_index_and_case_study_detail_pages_work(): void
    {
        $response = $this->get('/projects');

        $response->assertOk();
        $response->assertSee('Selected Work', false);
        $response->assertSee('FinPulse Analytics SaaS', false);
        $response->assertSee('project-search-input', false);

        $detail = $this->get('/projects/finpulse-analytics-saas');
        $detail->assertOk();
        $detail->assertSee('FinPulse UK Ltd', false);
        $detail->assertSee('The Challenge', false);
        $detail->assertSee('The Solution', false);

        $draft = Project::query()->where('slug', 'finpulse-analytics-saas')->firstOrFail();
        $draft->update(['is_published' => false]);
        $this->get('/projects/finpulse-analytics-saas')->assertNotFound();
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

    public function test_sitemap_xml_returns_valid_xml_with_canonical_and_dynamic_routes(): void
    {
        $response = $this->get('/sitemap.xml');

        $response->assertOk();
        $this->assertStringContainsString('application/xml', (string) $response->headers->get('Content-Type'));
        $response->assertSee('<urlset', false);
        $response->assertSee(route('home'), false);
        $response->assertSee(route('services.index'), false);
        $response->assertSee(route('projects.index'), false);
        $response->assertSee(route('services.show', 'web-development'), false);
        $response->assertSee(route('projects.show', 'finpulse-analytics-saas'), false);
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

    public function test_responses_include_security_headers(): void
    {
        $response = $this->get('/');

        $response->assertOk();
        $response->assertHeader('X-Frame-Options', 'SAMEORIGIN');
        $response->assertHeader('X-Content-Type-Options', 'nosniff');
        $response->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin');
        $response->assertHeader('Permissions-Policy', 'camera=(), microphone=(), geolocation=()');
    }

    public function test_faq_page_keeps_all_published_items_when_category_query_is_passed(): void
    {
        $response = $this->get('/faq?category=Development');

        $response->assertOk();
        $response->assertSee('Do you offer custom solutions?', false);
        $response->assertSee('What services do you offer?', false);
    }

    public function test_home_page_renders_optimized_webp_media_lazy_video_and_pruned_scripts(): void
    {
        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee('<picture class="ww-picture">', false);
        $response->assertSee('type="image/webp"', false);
        $response->assertSee('loading="lazy"', false);
        $response->assertSee('decoding="async"', false);
        $response->assertSee('office-work-poster.webp', false);
        $response->assertSee('preload="none"', false);
        $response->assertDontSee('three.js', false);
        $response->assertDontSee('tween-max.js', false);
        $response->assertDontSee('range-slider.js', false);
        $response->assertDontSee('scroll-magic.js', false);
    }

    public function test_projects_page_renders_webp_lazy_loaded_cards(): void
    {
        $response = $this->get('/projects');

        $response->assertOk();
        $response->assertSee('<picture class="ww-picture">', false);
        $response->assertSee('.webp', false);
        $response->assertSee('loading="lazy"', false);
    }
}
