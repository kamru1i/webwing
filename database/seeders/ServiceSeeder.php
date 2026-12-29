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
                'description' => 'We build responsive, high-performance websites tailored to your business goals.',
                'features' => [
                    'Custom website design',
                    'CMS integration',
                    'Speed & security optimization',
                    'E-commerce development',
                ],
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
                'description' => 'We craft intuitive, visually appealing interfaces for a seamless user experience.',
                'features' => [
                    'Wireframing & prototyping',
                    'User experience research',
                    'Mobile & web UI design',
                    'Interactive design',
                ],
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
                'description' => 'We help businesses grow with data-driven marketing strategies.',
                'features' => [
                    'SEO optimization',
                    'Social media marketing',
                    'PPC advertising',
                    'Email marketing',
                ],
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
                'description' => 'We provide strategic tech solutions to optimize and scale your business.',
                'features' => [
                    'IT & cloud solutions',
                    'Business automation',
                    'Software consultation',
                    'Security audits',
                ],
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
