<?php

return [
    'name' => 'Web Wing.',
    'title_prefix' => 'Web Wing.',
    'tagline' => 'Empowering businesses through innovative technology solutions.',
    'hero_tagline' => 'Innovate. Elevate. Dominate the Digital World.',
    'phone' => '+880 1819-331933',
    'phone_href' => '+8801819331933',
    'email' => 'info@webwing.co.uk',
    'city' => 'Leicester',
    'address' => '17 Mill Lane, Leicester, LE7 1NS.',
    'maps_url' => 'https://maps.google.com/?q=17+Mill+Lane,+Leicester,+LE7+1NS,+UK',
    'default_description' => 'Web Wing is a digital agency specializing in web development, UI/UX design, digital marketing, and tech consulting to power business growth.',
    'demo_admin_enabled' => filter_var(env('DEMO_ADMIN_ENABLED', true), FILTER_VALIDATE_BOOLEAN),
    'demo_admin_email' => env('DEMO_ADMIN_EMAIL', 'demo@webwing.co.uk'),
    'demo_admin_password' => env('DEMO_ADMIN_PASSWORD', 'WebWingDemo!2026'),
    'social' => [
        'twitter' => 'https://x.com/',
        'facebook' => 'https://facebook.com/',
        'instagram' => 'https://instagram.com/',
        'linkedin' => 'https://linkedin.com/',
        'dribbble' => 'https://dribbble.com/',
        'behance' => 'https://behance.net/',
        'youtube' => 'https://youtube.com/',
    ],
];
