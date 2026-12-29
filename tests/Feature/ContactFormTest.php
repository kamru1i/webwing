<?php

namespace Tests\Feature;

use App\Models\ContactMessage;
use Database\Seeders\ServiceSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ContactFormTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(ServiceSeeder::class);
    }

    public function test_service_query_parameter_preselects_service_option(): void
    {
        $response = $this->get('/contact?service=web-development');

        $response->assertOk();
        $response->assertSee('value="Web Development"', false);
        $response->assertSee('selected', false);
    }

    public function test_valid_ajax_submission_stores_message_with_reference_code(): void
    {
        $payload = [
            'name' => 'Amina Rahman',
            'email' => 'amina@example.com',
            'phone' => '+44 7700 900123',
            'company' => 'Acme Ltd',
            'service_interest' => 'Web Development',
            'budget' => '$5,000 – $15,000',
            'message' => 'We need a modern Laravel web platform for our growing business.',
            'website' => '',
        ];

        $response = $this->postJson('/contact', $payload);

        $response->assertCreated();
        $response->assertJson(['ok' => true]);
        $referenceCode = (string) $response->json('reference_code');
        $this->assertStringStartsWith('WW-', $referenceCode);

        $this->assertDatabaseHas('contact_messages', [
            'reference_code' => $referenceCode,
            'email' => 'amina@example.com',
            'service_interest' => 'Web Development',
            'status' => 'new',
        ]);
    }

    public function test_invalid_submission_returns_422_with_validation_errors(): void
    {
        $response = $this->postJson('/contact', [
            'name' => '',
            'email' => 'not-an-email',
            'message' => 'short',
        ]);

        $response->assertUnprocessable();
        $response->assertJsonValidationErrors(['name', 'email', 'message']);
        $this->assertSame(0, ContactMessage::query()->count());
    }

    public function test_honeypot_submission_is_rejected_without_saving(): void
    {
        $response = $this->postJson('/contact', [
            'name' => 'Spam Bot',
            'email' => 'bot@example.com',
            'message' => 'Buy cheap backlinks right now on our website.',
            'website' => 'https://spam.example.com',
        ]);

        $response->assertUnprocessable();
        $response->assertJsonValidationErrors(['website']);
        $this->assertSame(0, ContactMessage::query()->count());
    }
}
