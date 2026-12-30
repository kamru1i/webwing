<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Service;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ServiceController extends Controller
{
    public function index(): View
    {
        return view('admin.services.index', [
            'services' => Service::query()->withCount('projects')->ordered()->get(),
        ]);
    }

    public function create(): View
    {
        return view('admin.services.form', [
            'service' => new Service(['display_order' => Service::query()->count() + 1, 'is_featured' => true, 'accent_color_class' => 'color-1']),
            'isEdit' => false,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validateService($request);
        $service = Service::query()->create($data);

        return redirect()->route('admin.services.index')
            ->with('status', "Service \"{$service->title}\" created.");
    }

    public function edit(Service $service): View
    {
        return view('admin.services.form', [
            'service' => $service,
            'isEdit' => true,
        ]);
    }

    public function update(Request $request, Service $service): RedirectResponse
    {
        $data = $this->validateService($request, $service);
        $service->update($data);

        return redirect()->route('admin.services.index')
            ->with('status', "Service \"{$service->title}\" updated.");
    }

    public function destroy(Service $service): RedirectResponse
    {
        $title = $service->title;
        $service->delete();

        return redirect()->route('admin.services.index')
            ->with('status', "Service \"{$title}\" deleted.");
    }

    private function validateService(Request $request, ?Service $service = null): array
    {
        $slugInput = trim((string) $request->input('slug', ''));
        if ($slugInput === '') {
            $request->merge(['slug' => Str::slug((string) $request->input('title', ''))]);
        }

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:120'],
            'slug' => ['required', 'string', 'max:140', 'alpha_dash', Rule::unique('services', 'slug')->ignore($service?->id)],
            'subtitle' => ['required', 'string', 'max:200'],
            'short_description' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string', 'max:3000'],
            'features_text' => ['required', 'string'],
            'process_steps_text' => ['nullable', 'string'],
            'tech_stack_text' => ['nullable', 'string'],
            'starting_scope' => ['nullable', 'string', 'max:120'],
            'icon_path' => ['nullable', 'string', 'max:255'],
            'image_path' => ['nullable', 'string', 'max:255'],
            'portfolio_image_1' => ['nullable', 'string', 'max:255'],
            'portfolio_image_2' => ['nullable', 'string', 'max:255'],
            'accent_color_class' => ['nullable', 'string', Rule::in(['color-1', 'color-2', 'color-3'])],
            'display_order' => ['nullable', 'integer', 'min:0', 'max:999'],
        ]);

        return [
            'title' => $validated['title'],
            'slug' => Str::slug($validated['slug']),
            'subtitle' => $validated['subtitle'],
            'short_description' => $validated['short_description'],
            'description' => $validated['description'],
            'features' => $this->parseLines($validated['features_text']),
            'process_steps' => $this->parsePairs($validated['process_steps_text'] ?? '', 'title', 'description'),
            'tech_stack' => $this->parseLines($validated['tech_stack_text'] ?? ''),
            'starting_scope' => ($validated['starting_scope'] ?? null) ?: null,
            'icon_path' => ($validated['icon_path'] ?? null) ?: ($service?->icon_path ?: 'assets/img/home/service/service-icon-1.png'),
            'image_path' => ($validated['image_path'] ?? null) ?: ($service?->image_path ?: 'assets/img/inner-service/service/service-1.jpg'),
            'portfolio_image_1' => ($validated['portfolio_image_1'] ?? null) ?: ($service?->portfolio_image_1 ?: 'assets/img/home/portfolio/port-1.jpg'),
            'portfolio_image_2' => ($validated['portfolio_image_2'] ?? null) ?: ($service?->portfolio_image_2 ?: 'assets/img/home/portfolio/port-2.jpg'),
            'accent_color_class' => $validated['accent_color_class'] ?? 'color-1',
            'display_order' => (int) ($validated['display_order'] ?? 0),
            'is_featured' => $request->boolean('is_featured'),
        ];
    }

    private function parseLines(string $text): array
    {
        return collect(preg_split('/\r\n|\r|\n/', $text))
            ->map(fn (string $line) => trim($line))
            ->filter()
            ->values()
            ->all();
    }

    private function parsePairs(string $text, string $firstKey, string $secondKey): array
    {
        return collect(preg_split('/\r\n|\r|\n/', $text))
            ->map(function (string $line) use ($firstKey, $secondKey): ?array {
                $trimmed = trim($line);
                if ($trimmed === '') {
                    return null;
                }
                $parts = array_map('trim', explode('|', $trimmed, 2));

                return [
                    $firstKey => $parts[0] ?? '',
                    $secondKey => $parts[1] ?? '',
                ];
            })
            ->filter()
            ->values()
            ->all();
    }
}
