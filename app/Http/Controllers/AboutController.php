<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class AboutController extends Controller
{
    public function index(): View
    {
        $capabilitiesLeft = [
            'Web Development',
            'UI/UX Design',
            'Digital Marketing',
            'SEO Optimization',
            'App Development',
        ];

        $capabilitiesRight = [
            'Tech Consulting',
            'Branding & Identity',
            'E-commerce Solutions',
            'Performance Optimization',
        ];

        return view('pages.about', [
            'capabilitiesLeft' => $capabilitiesLeft,
            'capabilitiesRight' => $capabilitiesRight,
        ]);
    }
}
