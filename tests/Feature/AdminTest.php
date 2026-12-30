<?php

namespace Tests\Feature;

use App\Models\ContactMessage;
use App\Models\Faq;
use App\Models\NewsletterSubscriber;
use App\Models\Project;
use App\Models\Service;
use App\Models\User;
use Database\Seeders\AdminUserSeeder;
use Database\Seeders\FaqSeeder;
use Database\Seeders\ProjectSeeder;
use Database\Seeders\ServiceSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed([ServiceSeeder::class, ProjectSeeder::class, FaqSeeder::class, AdminUserSeeder::class]);
    }

    public function test_guests_are_redirected_to_admin_login(): void
    {
        foreach (['/admin', '/admin/inquiries', '/admin/projects', '/admin/services', '/admin/faqs', '/admin/subscribers'] as $url) {
            $this->get($url)->assertRedirect(route('admin.login'));
        }
    }

    public function test_non_admin_user_receives_403(): void
    {
        $user = User::factory()->create(['is_admin' => false]);

        $this->actingAs($user)->get('/admin')->assertForbidden();
    }

    public function test_one_click_demo_login_grants_admin_dashboard_access_and_logout_works(): void
    {
        $this->get('/admin/login')
            ->assertOk()
            ->assertSee('Enter Demo Admin Dashboard', false);

        $this->post('/admin/demo-login')
            ->assertRedirect(route('admin.dashboard'));

        $this->get('/admin')
            ->assertOk()
            ->assertSee('Dashboard Overview', false)
            ->assertSee('Total Inquiries', false);

        $this->post('/admin/logout')
            ->assertRedirect(route('admin.login'));

        $this->assertGuest();
    }

    public function test_email_login_accepts_valid_admin_and_rejects_invalid_credentials(): void
    {
        $email = (string) config('webwing.demo_admin_email');
        $password = (string) config('webwing.demo_admin_password');

        $this->post('/admin/login', [
            'email' => $email,
            'password' => 'wrong-password',
        ])->assertSessionHasErrors('email');

        $this->post('/admin/login', [
            'email' => $email,
            'password' => $password,
        ])->assertRedirect(route('admin.dashboard'));

        $this->assertAuthenticated();
    }

    public function test_admin_can_manage_inquiry_status_and_delete(): void
    {
        $admin = User::query()->where('is_admin', true)->firstOrFail();
        $inquiry = ContactMessage::query()->create([
            'reference_code' => 'WW-2026-9999',
            'name' => 'Test Client',
            'email' => 'client@example.com',
            'service_interest' => 'Web Development',
            'message' => 'Looking for a custom agency website rebuild.',
            'status' => 'new',
        ]);

        $this->actingAs($admin)
            ->get('/admin/inquiries')
            ->assertOk()
            ->assertSee('WW-2026-9999', false);

        $this->actingAs($admin)
            ->patch("/admin/inquiries/{$inquiry->id}/status", ['status' => 'replied'])
            ->assertRedirect();

        $this->assertDatabaseHas('contact_messages', [
            'id' => $inquiry->id,
            'status' => 'replied',
        ]);

        $this->actingAs($admin)
            ->delete("/admin/inquiries/{$inquiry->id}")
            ->assertRedirect(route('admin.inquiries.index'));

        $this->assertDatabaseMissing('contact_messages', ['id' => $inquiry->id]);
    }

    public function test_admin_can_crud_services_projects_and_faqs(): void
    {
        $admin = User::query()->where('is_admin', true)->firstOrFail();

        // Service CRUD
        $this->actingAs($admin)->post('/admin/services', [
            'title' => 'AI Automation',
            'subtitle' => 'Automate operations intelligently',
            'short_description' => 'Workflow automation powered by modern AI APIs.',
            'description' => 'We design reliable automation pipelines integrated directly into your business tools.',
            'features_text' => "Lead routing\nAutomated reporting",
            'process_steps_text' => "Audit | Identify manual bottlenecks\nBuild | Ship tested workflows",
            'tech_stack_text' => "Laravel\nOpenAI API",
            'starting_scope' => '2–4 Weeks',
            'accent_color_class' => 'color-1',
            'display_order' => 5,
            'is_featured' => '1',
        ])->assertRedirect(route('admin.services.index'));

        $service = Service::query()->where('slug', 'ai-automation')->firstOrFail();
        $this->get('/services/ai-automation')->assertOk()->assertSee('AI Automation', false);

        $this->actingAs($admin)->put("/admin/services/{$service->id}", [
            'title' => 'AI Systems',
            'slug' => 'ai-automation',
            'subtitle' => 'Updated subtitle',
            'short_description' => 'Updated short desc.',
            'description' => 'Updated full description.',
            'features_text' => 'Custom agents',
            'accent_color_class' => 'color-2',
            'display_order' => 5,
        ])->assertRedirect(route('admin.services.index'));
        $this->assertDatabaseHas('services', ['id' => $service->id, 'title' => 'AI Systems']);

        $this->actingAs($admin)->delete("/admin/services/{$service->id}")
            ->assertRedirect(route('admin.services.index'));
        $this->assertDatabaseMissing('services', ['id' => $service->id]);

        // Project CRUD
        $this->actingAs($admin)->post('/admin/projects', [
            'title' => 'Orbit CRM Platform',
            'category' => 'Web Development',
            'client_name' => 'Orbit Group',
            'project_year' => '2026',
            'summary' => 'Custom sales CRM with live pipeline tracking.',
            'challenge' => 'Disconnected tools slowed follow-ups.',
            'solution' => 'Built a unified Laravel CRM platform.',
            'results_text' => '52% | Faster Lead Response',
            'tech_stack_text' => "Laravel 13\nPostgreSQL",
            'cover_image' => 'assets/img/home/portfolio/port-6.jpg',
            'is_published' => '1',
        ])->assertRedirect(route('admin.projects.index'));

        $project = Project::query()->where('slug', 'orbit-crm-platform')->firstOrFail();
        $this->get('/projects/orbit-crm-platform')->assertOk()->assertSee('Orbit Group', false);

        $this->actingAs($admin)->delete("/admin/projects/{$project->id}")
            ->assertRedirect(route('admin.projects.index'));
        $this->assertDatabaseMissing('projects', ['id' => $project->id]);

        // FAQ CRUD
        $this->actingAs($admin)->post('/admin/faqs', [
            'question' => 'Do you support Supabase PostgreSQL?',
            'answer' => 'Yes, we build and deploy PostgreSQL-ready Laravel applications.',
            'category' => 'Development',
            'display_order' => 9,
            'is_published' => '1',
        ])->assertRedirect(route('admin.faqs.index'));

        $faq = Faq::query()->where('question', 'Do you support Supabase PostgreSQL?')->firstOrFail();
        $this->get('/faq')->assertOk()->assertSee('Do you support Supabase PostgreSQL?', false);

        $this->actingAs($admin)->delete("/admin/faqs/{$faq->id}")
            ->assertRedirect(route('admin.faqs.index'));
        $this->assertDatabaseMissing('faqs', ['id' => $faq->id]);
    }

    public function test_admin_can_export_subscribers_csv_safely(): void
    {
        $admin = User::query()->where('is_admin', true)->firstOrFail();
        NewsletterSubscriber::query()->create([
            'email' => 'lead@example.com',
            'source_page' => '=SUM(1,1)',
            'subscribed_at' => now(),
        ]);

        $response = $this->actingAs($admin)->get('/admin/subscribers/export');

        $response->assertOk();
        $this->assertStringContainsString('text/csv', (string) $response->headers->get('Content-Type'));
        $csv = $response->streamedContent();
        $this->assertStringContainsString('ID,Email,"Source Page","Subscribed At"', $csv);
        $this->assertStringContainsString('lead@example.com', $csv);
        $this->assertStringContainsString("'=SUM(1,1)", $csv);
    }

    public function test_admin_search_is_case_insensitive_for_inquiries_and_subscribers(): void
    {
        $admin = User::query()->where('is_admin', true)->firstOrFail();

        ContactMessage::query()->create([
            'reference_code' => 'WW-2026-4321',
            'name' => 'Sarah Jenkins',
            'email' => 'Sarah.Jenkins@Example.com',
            'company' => 'BrightStudio Ltd',
            'service_interest' => 'Web Development',
            'message' => 'We would like to discuss a redesign.',
            'status' => 'new',
        ]);

        NewsletterSubscriber::query()->create([
            'email' => 'LeadUser@Example.com',
            'source_page' => 'About',
            'subscribed_at' => now(),
        ]);

        $this->actingAs($admin)
            ->get('/admin/inquiries?q=sarah')
            ->assertOk()
            ->assertSee('WW-2026-4321', false);

        $this->actingAs($admin)
            ->get('/admin/inquiries?q=BRIGHTSTUDIO')
            ->assertOk()
            ->assertSee('Sarah Jenkins', false);

        $this->actingAs($admin)
            ->get('/admin/subscribers?q=leaduser')
            ->assertOk()
            ->assertSee('LeadUser@Example.com', false);
    }

    public function test_updating_service_without_portfolio_images_preserves_existing_images(): void
    {
        $admin = User::query()->where('is_admin', true)->firstOrFail();

        $service = Service::query()->create([
            'title' => 'Cloud Ops',
            'slug' => 'cloud-ops',
            'subtitle' => 'Reliable cloud infrastructure',
            'short_description' => 'Managed cloud operations.',
            'description' => 'End-to-end deployment automation and observability.',
            'features' => ['CI/CD pipelines'],
            'icon_path' => 'assets/img/home/service/service-icon-4.png',
            'image_path' => 'assets/img/inner-service/service/service-4.jpg',
            'portfolio_image_1' => 'assets/img/home/portfolio/port-7.jpg',
            'portfolio_image_2' => 'assets/img/home/portfolio/port-8.jpg',
            'accent_color_class' => 'color-3',
            'display_order' => 6,
            'is_featured' => false,
        ]);

        $this->actingAs($admin)->put("/admin/services/{$service->id}", [
            'title' => 'Cloud Engineering',
            'slug' => 'cloud-ops',
            'subtitle' => 'Updated subtitle',
            'short_description' => 'Updated short desc.',
            'description' => 'Updated full description.',
            'features_text' => 'Kubernetes & CI/CD',
            'accent_color_class' => 'color-3',
            'display_order' => 6,
        ])->assertRedirect(route('admin.services.index'));

        $this->assertDatabaseHas('services', [
            'id' => $service->id,
            'title' => 'Cloud Engineering',
            'portfolio_image_1' => 'assets/img/home/portfolio/port-7.jpg',
            'portfolio_image_2' => 'assets/img/home/portfolio/port-8.jpg',
            'image_path' => 'assets/img/inner-service/service/service-4.jpg',
            'icon_path' => 'assets/img/home/service/service-icon-4.png',
        ]);
    }

    public function test_demo_login_can_be_disabled_via_config(): void
    {
        config(['webwing.demo_admin_enabled' => false]);

        $this->get('/admin/login')
            ->assertOk()
            ->assertDontSee('Enter Demo Admin Dashboard', false);

        $this->post('/admin/demo-login')->assertForbidden();
        $this->assertGuest();
    }
}
