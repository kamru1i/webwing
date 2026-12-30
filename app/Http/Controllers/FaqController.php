<?php

namespace App\Http\Controllers;

use App\Models\Faq;
use Illuminate\Http\Request;
use Illuminate\View\View;

class FaqController extends Controller
{
    public function index(Request $request): View
    {
        $selectedCategory = trim((string) $request->query('category', ''));
        $searchQuery = trim((string) $request->query('q', ''));

        $allPublished = Faq::query()->published()->ordered()->get();
        $categories = $allPublished->pluck('category')->unique()->values();

        return view('pages.faq', [
            'faqs' => $allPublished,
            'allFaqsCount' => $allPublished->count(),
            'categories' => $categories,
            'selectedCategory' => $selectedCategory === '' ? 'All' : $selectedCategory,
            'searchQuery' => $searchQuery,
        ]);
    }
}
