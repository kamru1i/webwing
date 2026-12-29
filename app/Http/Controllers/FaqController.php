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

        $faqs = $allPublished->filter(function (Faq $faq) use ($selectedCategory, $searchQuery): bool {
            $matchesCategory = $selectedCategory === '' || $selectedCategory === 'All' || $faq->category === $selectedCategory;

            if (! $matchesCategory) {
                return false;
            }

            if ($searchQuery === '') {
                return true;
            }

            $needle = mb_strtolower($searchQuery);

            return str_contains(mb_strtolower($faq->question), $needle)
                || str_contains(mb_strtolower($faq->answer), $needle)
                || str_contains(mb_strtolower($faq->category), $needle);
        })->values();

        return view('pages.faq', [
            'faqs' => $faqs,
            'allFaqsCount' => $allPublished->count(),
            'categories' => $categories,
            'selectedCategory' => $selectedCategory === '' ? 'All' : $selectedCategory,
            'searchQuery' => $searchQuery,
        ]);
    }
}
