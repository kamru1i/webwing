<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Faq;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class FaqController extends Controller
{
    public function index(): View
    {
        return view('admin.faqs.index', [
            'faqs' => Faq::query()->ordered()->get(),
        ]);
    }

    public function create(): View
    {
        return view('admin.faqs.form', [
            'faq' => new Faq([
                'category' => 'General',
                'display_order' => Faq::query()->count() + 1,
                'is_published' => true,
            ]),
            'isEdit' => false,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $faq = Faq::query()->create($this->validateFaq($request));

        return redirect()->route('admin.faqs.index')
            ->with('status', "FAQ \"{$faq->question}\" created.");
    }

    public function edit(Faq $faq): View
    {
        return view('admin.faqs.form', [
            'faq' => $faq,
            'isEdit' => true,
        ]);
    }

    public function update(Request $request, Faq $faq): RedirectResponse
    {
        $faq->update($this->validateFaq($request));

        return redirect()->route('admin.faqs.index')
            ->with('status', "FAQ \"{$faq->question}\" updated.");
    }

    public function destroy(Faq $faq): RedirectResponse
    {
        $faq->delete();

        return redirect()->route('admin.faqs.index')
            ->with('status', 'FAQ deleted.');
    }

    private function validateFaq(Request $request): array
    {
        $validated = $request->validate([
            'question' => ['required', 'string', 'max:255'],
            'answer' => ['required', 'string', 'max:3000'],
            'category' => ['required', 'string', 'max:100'],
            'display_order' => ['nullable', 'integer', 'min:0', 'max:999'],
        ]);

        return [
            'question' => $validated['question'],
            'answer' => $validated['answer'],
            'category' => $validated['category'],
            'display_order' => (int) ($validated['display_order'] ?? 0),
            'is_published' => $request->boolean('is_published'),
        ];
    }
}
