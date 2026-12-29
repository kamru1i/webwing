<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProjectController extends Controller
{
    public function index(Request $request): View
    {
        $selectedCategory = trim((string) $request->query('category', ''));
        $searchQuery = trim((string) $request->query('q', ''));

        $allProjects = Project::query()
            ->with('service:id,title,slug')
            ->published()
            ->ordered()
            ->get();

        $categories = $allProjects->pluck('category')->unique()->values();

        return view('pages.projects', [
            'projects' => $allProjects,
            'categories' => $categories,
            'selectedCategory' => $selectedCategory === '' ? 'All' : $selectedCategory,
            'searchQuery' => $searchQuery,
        ]);
    }

    public function show(Project $project): View
    {
        abort_unless($project->is_published, 404);

        $project->load('service:id,title,slug');

        $relatedProjects = Project::query()
            ->published()
            ->whereKeyNot($project->id)
            ->ordered()
            ->take(2)
            ->get();

        return view('pages.project-show', [
            'project' => $project,
            'relatedProjects' => $relatedProjects,
        ]);
    }
}
