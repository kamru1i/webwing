<?php

namespace Database\Seeders;

use App\Models\Faq;
use Illuminate\Database\Seeder;

class FaqSeeder extends Seeder
{
    public function run(): void
    {
        $faqs = [
            [
                'question' => 'What services do you offer?',
                'answer' => 'We provide web development, UI/UX design, digital marketing, SEO, app development, and tech consulting.',
                'category' => 'General',
                'display_order' => 1,
                'is_published' => true,
            ],
            [
                'question' => 'How do I get started with your services?',
                'answer' => 'Simply contact us through our website, and we’ll discuss your needs to create a tailored solution.',
                'category' => 'Process & Support',
                'display_order' => 2,
                'is_published' => true,
            ],
            [
                'question' => 'How long does it take to complete a project?',
                'answer' => 'Project timelines vary based on complexity, but we ensure efficient delivery without compromising quality.',
                'category' => 'Process & Support',
                'display_order' => 3,
                'is_published' => true,
            ],
            [
                'question' => 'Do you offer custom solutions?',
                'answer' => 'Yes, all our solutions are tailored to meet your unique business needs and goals.',
                'category' => 'Development',
                'display_order' => 4,
                'is_published' => true,
            ],
            [
                'question' => 'Can you help improve my website’s SEO?',
                'answer' => 'Absolutely! We offer SEO services to boost your site’s visibility, rankings, and organic traffic.',
                'category' => 'SEO & Marketing',
                'display_order' => 5,
                'is_published' => true,
            ],
            [
                'question' => 'What makes you different from others?',
                'answer' => 'We focus on innovation, user experience, and results-driven strategies to help your business grow.',
                'category' => 'General',
                'display_order' => 6,
                'is_published' => true,
            ],
            [
                'question' => 'Do you build mobile-responsive and performance-optimized apps?',
                'answer' => 'Every project is engineered mobile-first with modern frontend optimization, clean semantic markup, and fast asset delivery across all devices.',
                'category' => 'Development',
                'display_order' => 7,
                'is_published' => true,
            ],
            [
                'question' => 'Do you provide ongoing maintenance after launch?',
                'answer' => 'Yes, we offer post-launch support, security updates, performance monitoring, and iterative feature enhancements so your product keeps scaling.',
                'category' => 'Process & Support',
                'display_order' => 8,
                'is_published' => true,
            ],
        ];

        foreach ($faqs as $faq) {
            Faq::query()->updateOrCreate(
                ['question' => $faq['question']],
                $faq,
            );
        }
    }
}
