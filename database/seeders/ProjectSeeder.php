<?php

namespace Database\Seeders;

use App\Models\Project;
use App\Models\Service;
use Illuminate\Database\Seeder;

class ProjectSeeder extends Seeder
{
    public function run(): void
    {
        $serviceIds = Service::query()->pluck('id', 'slug');

        $projects = [
            [
                'service_id' => $serviceIds['web-development'] ?? null,
                'title' => 'FinPulse Analytics SaaS',
                'slug' => 'finpulse-analytics-saas',
                'category' => 'Web Development',
                'client_name' => 'FinPulse UK Ltd',
                'project_year' => '2026',
                'summary' => 'A real-time financial operations and cashflow forecasting portal rebuilt on Laravel with role-based workspaces.',
                'challenge' => 'The client relied on slow spreadsheet exports across four regional branches, causing delayed monthly reporting and frequent reconciliation errors.',
                'solution' => 'We designed and engineered a unified Laravel + PostgreSQL web platform with live KPI summaries, CSV/PDF exports, granular team roles, and automated audit logs.',
                'results' => [
                    ['value' => '68%', 'label' => 'Faster Monthly Reporting'],
                    ['value' => '99.9%', 'label' => 'Uptime Across Branches'],
                    ['value' => '3.2x', 'label' => 'Team Adoption Rate'],
                ],
                'tech_stack' => ['Laravel 13', 'PostgreSQL', 'Bootstrap 5', 'Chart.js', 'REST APIs'],
                'cover_image' => 'assets/img/home/portfolio/port-1.jpg',
                'gallery_images' => [
                    'assets/img/home/portfolio/port-2.jpg',
                    'assets/img/inner-service/service/service-1.jpg',
                ],
                'live_url' => null,
                'is_featured' => true,
                'is_published' => true,
                'display_order' => 1,
            ],
            [
                'service_id' => $serviceIds['web-development'] ?? null,
                'title' => 'Lumina Luxury Commerce',
                'slug' => 'lumina-luxury-commerce',
                'category' => 'Web Development',
                'client_name' => 'Lumina Home Studio',
                'project_year' => '2025',
                'summary' => 'High-speed editorial storefront crafted with smooth GSAP transitions, instant filtering, and streamlined checkout.',
                'challenge' => 'Legacy template bloat pushed mobile load times past 6 seconds, driving high cart abandonment from social campaigns.',
                'solution' => 'We rebuilt the storefront architecture with lazy-loaded media, clean semantic Blade templates, server-side caching, and a frictionless checkout flow.',
                'results' => [
                    ['value' => '42%', 'label' => 'Conversion Lift'],
                    ['value' => '1.4s', 'label' => 'Mobile LCP'],
                    ['value' => '+54%', 'label' => 'Organic Product Views'],
                ],
                'tech_stack' => ['Laravel', 'Blade', 'GSAP', 'Swiper', 'Stripe Ready'],
                'cover_image' => 'assets/img/home/portfolio/port-2.jpg',
                'gallery_images' => [
                    'assets/img/home/portfolio/port-1.jpg',
                    'assets/img/home/gallery/gal-1.jpg',
                ],
                'live_url' => null,
                'is_featured' => true,
                'is_published' => true,
                'display_order' => 2,
            ],
            [
                'service_id' => $serviceIds['ui-ux-design'] ?? null,
                'title' => 'NovaPay Mobile Banking UX',
                'slug' => 'novapay-mobile-banking-ux',
                'category' => 'UI/UX Design',
                'client_name' => 'NovaPay Fintech',
                'project_year' => '2026',
                'summary' => 'End-to-end onboarding redesign and modular design system reducing friction for first-time digital wallet users.',
                'challenge' => 'Over half of new signups dropped off during identity verification and card setup due to unclear copy and cluttered screens.',
                'solution' => 'We conducted usability sessions, redesigned the 5-step onboarding into a guided 3-step flow, and delivered a WCAG-compliant Figma component system.',
                'results' => [
                    ['value' => '-49%', 'label' => 'Onboarding Drop-off'],
                    ['value' => '94/100', 'label' => 'Accessibility Score'],
                    ['value' => '48', 'label' => 'Reusable Components'],
                ],
                'tech_stack' => ['Figma', 'Design Tokens', 'WCAG AA', 'User Testing'],
                'cover_image' => 'assets/img/home/portfolio/port-3.jpg',
                'gallery_images' => [
                    'assets/img/home/portfolio/port-4.jpg',
                    'assets/img/inner-service/service/service-2.jpg',
                ],
                'live_url' => null,
                'is_featured' => true,
                'is_published' => true,
                'display_order' => 3,
            ],
            [
                'service_id' => $serviceIds['digital-marketing'] ?? null,
                'title' => 'GrowthScale Omnichannel',
                'slug' => 'growthscale-omnichannel',
                'category' => 'Digital Marketing',
                'client_name' => 'GrowthScale Retail',
                'project_year' => '2025',
                'summary' => 'Full-funnel technical SEO, paid search restructuring, and automated lifecycle email strategy for a UK retail brand.',
                'challenge' => 'Rising ad costs and unindexed product category pages stalled quarterly customer acquisition despite steady brand interest.',
                'solution' => 'We fixed crawl architecture, added JSON-LD structured data, launched high-intent landing pages, and segmented email retention sequences.',
                'results' => [
                    ['value' => '+185%', 'label' => 'Organic Traffic Growth'],
                    ['value' => '4.1x', 'label' => 'Blended ROAS'],
                    ['value' => '-31%', 'label' => 'Cost Per Acquisition'],
                ],
                'tech_stack' => ['Technical SEO', 'JSON-LD', 'GA4', 'Search Ads', 'Email Flows'],
                'cover_image' => 'assets/img/home/portfolio/port-5.jpg',
                'gallery_images' => [
                    'assets/img/home/portfolio/port-6.jpg',
                    'assets/img/inner-service/service/service-3.jpg',
                ],
                'live_url' => null,
                'is_featured' => false,
                'is_published' => true,
                'display_order' => 4,
            ],
            [
                'service_id' => $serviceIds['ui-ux-design'] ?? null,
                'title' => 'Leicester Care Connect',
                'slug' => 'leicester-care-connect',
                'category' => 'UI/UX Design',
                'client_name' => 'East Midlands Care Group',
                'project_year' => '2025',
                'summary' => 'Accessible appointment booking and family update experience designed for clarity across desktop and mobile devices.',
                'challenge' => 'Patients and relatives struggled to navigate dense legacy menus to locate visiting hours, referrals, and clinic contacts.',
                'solution' => 'We created a serene, high-contrast interface with clear typography, instant FAQ search, and a two-step appointment inquiry journey.',
                'results' => [
                    ['value' => '+63%', 'label' => 'Online Inquiries'],
                    ['value' => '-38%', 'label' => 'Call Desk Volume'],
                    ['value' => '4.9/5', 'label' => 'User Satisfaction'],
                ],
                'tech_stack' => ['UX Research', 'Wireframing', 'Responsive UI', 'Accessibility'],
                'cover_image' => 'assets/img/home/portfolio/port-4.jpg',
                'gallery_images' => [
                    'assets/img/home/gallery/gal-3.jpg',
                    'assets/img/home/gallery/gal-4.jpg',
                ],
                'live_url' => null,
                'is_featured' => false,
                'is_published' => true,
                'display_order' => 5,
            ],
            [
                'service_id' => $serviceIds['tech-consulting'] ?? null,
                'title' => 'CloudBridge Modernization',
                'slug' => 'cloudbridge-enterprise-migration',
                'category' => 'Tech Consulting',
                'client_name' => 'CloudBridge Logistics',
                'project_year' => '2026',
                'summary' => 'Legacy shared-hosting exit to containerized CI/CD pipelines, managed PostgreSQL, and automated health checks.',
                'challenge' => 'Manual FTP deployments on aging cPanel infrastructure caused recurring outages during peak shipping seasons.',
                'solution' => 'We architected a Git-driven deployment pipeline, migrated data to managed PostgreSQL with RLS hardening, and introduced automated feature tests.',
                'results' => [
                    ['value' => '44%', 'label' => 'Lower Hosting Cost'],
                    ['value' => '0', 'label' => 'Deployment Outages'],
                    ['value' => '10x', 'label' => 'Faster Release Cadence'],
                ],
                'tech_stack' => ['PostgreSQL', 'GitHub Actions', 'Vercel', 'Security Audit'],
                'cover_image' => 'assets/img/home/portfolio/port-7.jpg',
                'gallery_images' => [
                    'assets/img/home/portfolio/port-8.jpg',
                    'assets/img/inner-service/service/service-4.jpg',
                ],
                'live_url' => null,
                'is_featured' => true,
                'is_published' => true,
                'display_order' => 6,
            ],
        ];

        foreach ($projects as $project) {
            Project::query()->updateOrCreate(
                ['slug' => $project['slug']],
                $project,
            );
        }
    }
}
