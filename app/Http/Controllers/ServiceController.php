<?php

namespace App\Http\Controllers;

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
}
