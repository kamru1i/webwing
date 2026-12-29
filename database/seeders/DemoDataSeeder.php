<?php

namespace Database\Seeders;

use App\Models\ContactMessage;
use App\Models\NewsletterSubscriber;
use Illuminate\Database\Seeder;

class DemoDataSeeder extends Seeder
{
    public function run(): void
    {
        if (ContactMessage::query()->count() === 0) {
            $sampleInquiries = [
                [
                    'reference_code' => 'WW-2026-1001',
                    'name' => 'Sarah Jenkins',
                    'email' => 'sarah.jenkins@oakwood.co.uk',
                    'phone' => '+44 116 496 0210',
                    'company' => 'Oakwood Interiors',
                    'service_interest' => 'Web Development',
                    'budget' => '$5,000 – $15,000',
                    'message' => 'We are looking to redesign our brochure site into a fast Laravel catalog with trade inquiry forms.',
                    'status' => 'new',
                ],
                [
                    'reference_code' => 'WW-2026-1002',
                    'name' => 'Imran Chowdhury',
                    'email' => 'imran@finpulselabs.io',
                    'phone' => '+44 7700 900412',
                    'company' => 'FinPulse Labs',
                    'service_interest' => 'UI/UX Design',
                    'budget' => '$1,000 – $5,000',
                    'message' => 'Need a clean onboarding audit and reusable Figma component kit before our Q2 product release.',
                    'status' => 'in_review',
                ],
                [
                    'reference_code' => 'WW-2026-1003',
                    'name' => 'David Patel',
                    'email' => 'david@midlandsretail.co.uk',
                    'phone' => '+44 116 496 0845',
                    'company' => 'Midlands Retail Group',
                    'service_interest' => 'Digital Marketing',
                    'budget' => '$1,000 – $5,000',
                    'message' => 'Interested in a 90-day technical SEO sprint and conversion rate review for our e-commerce pages.',
                    'status' => 'replied',
                ],
            ];

            foreach ($sampleInquiries as $inquiry) {
                ContactMessage::query()->updateOrCreate(
                    ['reference_code' => $inquiry['reference_code']],
                    $inquiry,
                );
            }
        }

        if (NewsletterSubscriber::query()->count() === 0) {
            $sampleSubscribers = [
                ['email' => 'hello@oakwood.co.uk', 'source_page' => 'home'],
                ['email' => 'product@finpulselabs.io', 'source_page' => 'service'],
                ['email' => 'growth@midlandsretail.co.uk', 'source_page' => 'about'],
                ['email' => 'ops@cloudbridge.co.uk', 'source_page' => 'faq'],
            ];

            foreach ($sampleSubscribers as $subscriber) {
                NewsletterSubscriber::query()->updateOrCreate(
                    ['email' => $subscriber['email']],
                    array_merge($subscriber, ['subscribed_at' => now()->subDays(rand(1, 20))]),
                );
            }
        }
    }
}
