<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Project;
use App\Models\Service;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ProjectController extends Controller
{
    public const AVAILABLE_IMAGES = [
        'assets/img/home/portfolio/port-1.jpg',
        'assets/img/home/portfolio/port-2.jpg',
        'assets/img/home/portfolio/port-3.jpg',
        'assets/img/home/portfolio/port-4.jpg',
        'assets/img/home/portfolio/port-5.jpg',
        'assets/img/home/portfolio/port-6.jpg',
        'assets/img/home/portfolio/port-7.jpg',
        'assets/img/home/portfolio/port-8.jpg',
        'assets/img/inner-service/service/service-1.jpg',
        'assets/img/inner-service/service/service-2.jpg',
        'assets/img/inner-service/service/service-3.jpg',
        'assets/img/inner-service/service/service-4.jpg',
    ];

    public function index(): View
    {
        return view('admin.projects.index', [
            'projects' => Project::query()->with('service:id,title')->ordered()->get(),
        ]);
    }

    public function create(): View
    {
        return view('admin.projects.form', [
            'project' => new Project([
                'project_year' => date('Y'),
                'cover_image' => self::AVAILABLE_IMAGES[0],
                'display_order' => Project::query()->count() + 1,
                'is_published' => true,
            ]),
            'services' => Service::query()->ordered()->get(['id', 'title']),
            'availableImages' => self::AVAILABLE_IMAGES,
            'isEdit' => false,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $project = Project::query()->create($this->validateProject($request));

        return redirect()->route('admin.projects.index')
            ->with('status', "Case study \"{$project->title}\" created.");
    }

    public function edit(Project $project): View
    {
        return view('admin.projects.form', [
            'project' => $project,
            'services' => Service::query()->ordered()->get(['id', 'title']),
            'availableImages' => self::AVAILABLE_IMAGES,
            'isEdit' => true,
        ]);
    }

    public function update(Request $request, Project $project): RedirectResponse
    {
        $project->update($this->validateProject($request, $project));

        return redirect()->route('admin.projects.index')
            ->with('status', "Case study \"{$project->title}\" updated.");
    }

    public function destroy(Project $project): RedirectResponse
    {
        $title = $project->title;
        $project->delete();

        return redirect()->route('admin.projects.index')
            ->with('status', "Case study \"{$title}\" deleted.");
    }

    private function validateProject(Request $request, ?Project $project = null): array
    {
        if (trim((string) $request->input('slug', '')) === '') {
            $request->merge(['slug' => Str::slug((string) $request->input('title', ''))]);
        }

        $validated = $request->validate([
            'service_id' => ['nullable', 'exists:services,id'],
            'title' => ['required', 'string', 'max:160'],
            'slug' => ['required', 'string', 'max:180', 'alpha_dash', Rule::unique('projects', 'slug')->ignore($project?->id)],
            'category' => ['required', 'string', 'max:120'],
            'client_name' => ['required', 'string', 'max:160'],
            'project_year' => ['required', 'string', 'max:10'],
            'summary' => ['required', 'string', 'max:500'],
            'challenge' => ['required', 'string', 'max:4000'],
            'solution' => ['required', 'string', 'max:4000'],
            'results_text' => ['nullable', 'string'],
            'tech_stack_text' => ['nullable', 'string'],
            'cover_image' => ['required', 'string', 'max:255'],
            'gallery_images_text' => ['nullable', 'string'],
            'live_url' => ['nullable', 'url:http,https', 'max:255'],
            'display_order' => ['nullable', 'integer', 'min:0', 'max:999'],
        ]);

        return [
            'service_id' => ($validated['service_id'] ?? null) ?: null,
            'title' => $validated['title'],
            'slug' => Str::slug($validated['slug']),
            'category' => $validated['category'],
            'client_name' => $validated['client_name'],
            'project_year' => $validated['project_year'],
            'summary' => $validated['summary'],
            'challenge' => $validated['challenge'],
            'solution' => $validated['solution'],
            'results' => $this->parseResults($validated['results_text'] ?? ''),
            'tech_stack' => $this->parseLines($validated['tech_stack_text'] ?? ''),
            'cover_image' => $validated['cover_image'],
            'gallery_images' => $this->parseLines($validated['gallery_images_text'] ?? ''),
            'live_url' => ($validated['live_url'] ?? null) ?: null,
            'display_order' => (int) ($validated['display_order'] ?? 0),
            'is_featured' => $request->boolean('is_featured'),
            'is_published' => $request->boolean('is_published'),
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

    private function parseResults(string $text): array
    {
        return collect(preg_split('/\r\n|\r|\n/', $text))
            ->map(function (string $line): ?array {
                $trimmed = trim($line);
                if ($trimmed === '') {
                    return null;
                }
                $parts = array_map('trim', explode('|', $trimmed, 2));

                return [
                    'value' => $parts[0] ?? '',
                    'label' => $parts[1] ?? '',
                ];
            })
            ->filter()
            ->values()
            ->all();
    }
}
