<?php

namespace Database\Seeders;

use App\Models\Service;
use Illuminate\Database\Seeder;

class ServiceSeeder extends Seeder
{
    public function run(): void
    {
        $services = [
            [
                'title' => 'Web Development',
                'slug' => 'web-development',
                'subtitle' => 'Fast, Secure & Scalable Web Solutions',
                'short_description' => 'Building fast, secure, and scalable websites tailored to your needs.',
                'description' => 'We build responsive, high-performance websites and full-stack web platforms tailored to your business goals — engineered for speed, accessibility, security, and long-term maintainability.',
                'features' => [
                    'Custom website design',
                    'CMS integration',
                    'Speed & security optimization',
                    'E-commerce development',
                ],
                'process_steps' => [
                    ['title' => 'Architecture & Discovery', 'description' => 'We map user journeys, data models, integrations, and Core Web Vitals targets before writing code.'],
                    ['title' => 'Design System & Frontend', 'description' => 'Responsive Blade or SPA interfaces with accessible markup, micro-interactions, and clean component reuse.'],
                    ['title' => 'Backend Engineering & APIs', 'description' => 'Secure Laravel MVC architecture, PostgreSQL/MySQL schema design, validation, and role-based access control.'],
                    ['title' => 'QA, Launch & Optimization', 'description' => 'Automated testing, CI checks, caching, SEO metadata, and zero-downtime deployment pipelines.'],
                ],
                'tech_stack' => ['Laravel 13', 'PHP 8.5', 'PostgreSQL', 'Bootstrap 5', 'REST APIs'],
                'starting_scope' => '2–6 Weeks · Custom Build',
                'icon_path' => 'assets/img/home/service/service-icon-2.png',
                'image_path' => 'assets/img/inner-service/service/service-1.jpg',
                'portfolio_image_1' => 'assets/img/home/portfolio/port-1.jpg',
                'portfolio_image_2' => 'assets/img/home/portfolio/port-2.jpg',
                'accent_color_class' => 'color-1',
                'display_order' => 1,
                'is_featured' => true,
            ],
            [
                'title' => 'UI/UX Design',
                'slug' => 'ui-ux-design',
                'subtitle' => 'Designs That Engage & Convert',
                'short_description' => 'Creating user-friendly, visually appealing, and engaging digital experiences.',
                'description' => 'We craft intuitive, visually appealing interfaces grounded in user research and clear information hierarchy — turning complex workflows into calm, high-converting digital experiences.',
                'features' => [
                    'Wireframing & prototyping',
                    'User experience research',
                    'Mobile & web UI design',
                    'Interactive design',
                ],
                'process_steps' => [
                    ['title' => 'User Research & Audit', 'description' => 'Stakeholder interviews, competitor benchmarking, and friction audits on existing flows.'],
                    ['title' => 'Information Architecture', 'description' => 'Clear navigation trees, wireframes, and task flows validated early to prevent costly rework.'],
                    ['title' => 'Visual Design & System', 'description' => 'Cohesive typography, contrast-checked color palettes, and reusable Figma component libraries.'],
                    ['title' => 'Prototyping & Handoff', 'description' => 'Interactive prototypes with motion specs and clean developer handoff tokens.'],
                ],
                'tech_stack' => ['Figma', 'Design Systems', 'WCAG Accessibility', 'Interactive Prototyping', 'GSAP Motion'],
                'starting_scope' => '1–4 Weeks · Product Design',
                'icon_path' => 'assets/img/home/service/service-icon-1.png',
                'image_path' => 'assets/img/inner-service/service/service-2.jpg',
                'portfolio_image_1' => 'assets/img/home/portfolio/port-3.jpg',
                'portfolio_image_2' => 'assets/img/home/portfolio/port-4.jpg',
                'accent_color_class' => 'color-2',
                'display_order' => 2,
                'is_featured' => true,
            ],
            [
                'title' => 'Digital Marketing',
                'slug' => 'digital-marketing',
                'subtitle' => 'Boost Visibility & Drive Growth',
                'short_description' => 'Driving traffic, engagement, and growth with smart online strategies.',
                'description' => 'We help businesses grow with data-driven marketing strategies spanning technical SEO, high-intent acquisition campaigns, conversion optimization, and measurable analytics.',
                'features' => [
                    'SEO optimization',
                    'Social media marketing',
                    'PPC advertising',
                    'Email marketing',
                ],
                'process_steps' => [
                    ['title' => 'Channel & SEO Audit', 'description' => 'Technical crawl diagnostics, keyword gap research, and baseline funnel tracking.'],
                    ['title' => 'Strategy & Messaging', 'description' => 'Target audience positioning, content calendars, and high-converting landing page frameworks.'],
                    ['title' => 'Campaign Execution', 'description' => 'Structured search, social, and email automation campaigns with continuous A/B testing.'],
                    ['title' => 'Attribution & Reporting', 'description' => 'Clear monthly dashboards linking spend directly to qualified leads and revenue.'],
                ],
                'tech_stack' => ['Technical SEO', 'Schema.org JSON-LD', 'Google Analytics 4', 'Meta & Search Ads', 'Email Automation'],
                'starting_scope' => 'Ongoing · Growth Retainer',
                'icon_path' => 'assets/img/home/service/service-icon-3.png',
                'image_path' => 'assets/img/inner-service/service/service-3.jpg',
                'portfolio_image_1' => 'assets/img/home/portfolio/port-5.jpg',
                'portfolio_image_2' => 'assets/img/home/portfolio/port-6.jpg',
                'accent_color_class' => 'color-3',
                'display_order' => 3,
                'is_featured' => true,
            ],
            [
                'title' => 'Tech Consulting',
                'slug' => 'tech-consulting',
                'subtitle' => 'Guiding Your Business to Digital Success',
                'short_description' => 'Strategic technology guidance to streamline operations and scale confidently.',
                'description' => 'We provide strategic tech solutions to optimize and scale your business — from cloud migrations and workflow automation to architecture reviews and security hardening.',
                'features' => [
                    'IT & cloud solutions',
                    'Business automation',
                    'Software consultation',
                    'Security audits',
                ],
                'process_steps' => [
                    ['title' => 'Systems Assessment', 'description' => 'Deep dive into existing infrastructure, bottlenecks, hosting costs, and security posture.'],
                    ['title' => 'Roadmap & Modernization', 'description' => 'Prioritized technical blueprint balancing delivery speed, resilience, and total cost.'],
                    ['title' => 'Implementation Guidance', 'description' => 'Hands-on architecture pairing, CI/CD setup, and cloud database migration support.'],
                    ['title' => 'Governance & Enablement', 'description' => 'Documentation, operational runbooks, and team mentoring for long-term independence.'],
                ],
                'tech_stack' => ['Cloud Architecture', 'Supabase PostgreSQL', 'Vercel & CI/CD', 'Security Hardening', 'Automation'],
                'starting_scope' => '1–3 Weeks · Advisory Sprint',
                'icon_path' => 'assets/img/home/service/service-icon-4.png',
                'image_path' => 'assets/img/inner-service/service/service-4.jpg',
                'portfolio_image_1' => 'assets/img/home/portfolio/port-7.jpg',
                'portfolio_image_2' => 'assets/img/home/portfolio/port-8.jpg',
                'accent_color_class' => 'color-3',
                'display_order' => 4,
                'is_featured' => false,
            ],
        ];

        foreach ($services as $service) {
            Service::query()->updateOrCreate(
                ['slug' => $service['slug']],
                $service,
            );
        }
    }
}
