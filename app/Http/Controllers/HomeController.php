<?php

namespace App\Http\Controllers;

use App\Models\Service;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $services = Service::query()->ordered()->get();

        $galleryImages = [
            'assets/img/home/gallery/gal-1.jpg',
            'assets/img/home/gallery/gal-2.jpg',
            'assets/img/home/gallery/gal-3.jpg',
            'assets/img/home/gallery/gal-4.jpg',
            'assets/img/home/gallery/gal-5.jpg',
            'assets/img/home/gallery/gal-3.jpg',
        ];

        $approachSteps = [
            [
                'title' => 'Research & Plan',
                'description' => 'We analyze market trends, user behavior, and business goals to craft data-driven strategies for impactful digital solutions.',
                'tags' => ['research', 'strategy', 'planning'],
            ],
            [
                'title' => 'Design & Build',
                'description' => 'From intuitive UI/UX designs to high-performance development, we bring ideas to life with cutting-edge technology and creativity.',
                'tags' => ['design', 'development', 'innovation'],
            ],
            [
                'title' => 'Launch & Grow',
                'description' => 'We ensure seamless deployment and continuous optimization to enhance performance, user engagement, and long-term success.',
                'tags' => ['launch', 'optimize', 'growth'],
            ],
        ];

        return view('pages.home', [
            'services' => $services,
            'galleryImages' => array_merge($galleryImages, $galleryImages),
            'approachSteps' => $approachSteps,
        ]);
    }
}
