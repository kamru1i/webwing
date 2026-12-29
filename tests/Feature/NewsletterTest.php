<?php

namespace Tests\Feature;

use App\Models\NewsletterSubscriber;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class NewsletterTest extends TestCase
{
    use RefreshDatabase;

    public function test_valid_newsletter_subscription_persists_to_database(): void
    {
        $response = $this->postJson('/newsletter/subscribe', [
            'email' => 'Reader@Example.com',
            'source_page' => 'home',
            'website' => '',
        ]);

        $response->assertCreated();
        $response->assertJson([
            'ok' => true,
            'already_subscribed' => false,
        ]);

        $this->assertDatabaseHas('newsletter_subscribers', [
            'email' => 'reader@example.com',
            'source_page' => 'home',
        ]);
    }

    public function test_duplicate_email_returns_graceful_response_without_duplicating(): void
    {
        NewsletterSubscriber::query()->create([
            'email' => 'existing@example.com',
            'source_page' => 'about',
            'subscribed_at' => now(),
        ]);

        $response = $this->postJson('/newsletter/subscribe', [
            'email' => 'existing@example.com',
            'source_page' => 'faq',
            'website' => '',
        ]);

        $response->assertOk();
        $response->assertJson([
            'ok' => true,
            'already_subscribed' => true,
        ]);

        $this->assertSame(1, NewsletterSubscriber::query()->where('email', 'existing@example.com')->count());
    }

    public function test_invalid_email_returns_422(): void
    {
        $response = $this->postJson('/newsletter/subscribe', [
            'email' => 'invalid-email',
        ]);

        $response->assertUnprocessable();
        $response->assertJsonValidationErrors(['email']);
        $this->assertSame(0, NewsletterSubscriber::query()->count());
    }

    public function test_honeypot_submission_is_rejected(): void
    {
        $response = $this->postJson('/newsletter/subscribe', [
            'email' => 'bot@example.com',
            'website' => 'http://spam.test',
        ]);

        $response->assertUnprocessable();
        $response->assertJsonValidationErrors(['website']);
        $this->assertSame(0, NewsletterSubscriber::query()->count());
    }
}
