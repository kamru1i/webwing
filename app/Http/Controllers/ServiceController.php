<?php

namespace App\Http\Controllers;

use App\Models\Faq;
use App\Models\Service;
use Illuminate\View\View;

class ServiceController extends Controller
{
    public function index(): View
    {
        $services = Service::query()->ordered()->get();
        $featuredServices = $services->where('is_featured', true)->take(3);

        return view('pages.services', [
            'services' => $services,
            'featuredServices' => $featuredServices,
        ]);
    }

    public function show(Service $service): View
    {
        $service->load([
            'projects' => fn ($query) => $query->published()->ordered(),
        ]);

        $otherServices = Service::query()
            ->ordered()
            ->whereKeyNot($service->id)
            ->get();

        $faqs = Faq::query()
            ->published()
            ->ordered()
            ->take(4)
            ->get();

        return view('pages.service-show', [
            'service' => $service,
            'otherServices' => $otherServices,
            'faqs' => $faqs,
        ]);
    }
}
