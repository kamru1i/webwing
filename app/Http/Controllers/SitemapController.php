<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\Service;
use Illuminate\Http\Response;

class SitemapController extends Controller
{
    public function index(): Response
    {
        $lastmod = gmdate('Y-m-d');

        $urls = [
            ['loc' => route('home'), 'changefreq' => 'weekly', 'priority' => '1.0'],
            ['loc' => route('services.index'), 'changefreq' => 'monthly', 'priority' => '0.9'],
            ['loc' => route('projects.index'), 'changefreq' => 'weekly', 'priority' => '0.9'],
            ['loc' => route('about'), 'changefreq' => 'monthly', 'priority' => '0.8'],
            ['loc' => route('faq'), 'changefreq' => 'monthly', 'priority' => '0.7'],
            ['loc' => route('contact.index'), 'changefreq' => 'monthly', 'priority' => '0.8'],
        ];

        foreach (Service::query()->ordered()->get(['slug', 'updated_at']) as $service) {
            $urls[] = [
                'loc' => route('services.show', $service->slug),
                'lastmod' => $service->updated_at?->toDateString() ?? $lastmod,
                'changefreq' => 'monthly',
                'priority' => '0.8',
            ];
        }

        foreach (Project::query()->published()->ordered()->get(['slug', 'updated_at']) as $project) {
            $urls[] = [
                'loc' => route('projects.show', $project->slug),
                'lastmod' => $project->updated_at?->toDateString() ?? $lastmod,
                'changefreq' => 'monthly',
                'priority' => '0.8',
            ];
        }

        $lines = [
            '<?xml version="1.0" encoding="UTF-8"?>',
            '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">',
        ];

        foreach ($urls as $url) {
            $loc = htmlspecialchars($url['loc'], ENT_XML1 | ENT_QUOTES, 'UTF-8');
            $itemMod = $url['lastmod'] ?? $lastmod;
            $lines[] = '  <url>';
            $lines[] = "    <loc>{$loc}</loc>";
            $lines[] = "    <lastmod>{$itemMod}</lastmod>";
            $lines[] = "    <changefreq>{$url['changefreq']}</changefreq>";
            $lines[] = "    <priority>{$url['priority']}</priority>";
            $lines[] = '  </url>';
        }

        $lines[] = '</urlset>';

        return response(implode("\n", $lines)."\n", 200, [
            'Content-Type' => 'application/xml; charset=UTF-8',
        ]);
    }
}
