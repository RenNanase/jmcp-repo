<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Illuminate\Http\Request;

class ProjectController extends Controller
{
    public function index()
    {
        $featuredProjects = Project::featured()->active()->orderBy('sort_order')->get();
        $allProjects = Project::active()->orderBy('sort_order')->get();

        // Ensure we always return collections, even if empty
        if (empty($featuredProjects)) {
            $featuredProjects = collect();
        }
        if (empty($allProjects)) {
            $allProjects = collect();
        }

        return view('projects.index', compact('featuredProjects', 'allProjects'));
    }

    public function show(Project $project)
    {
        $project->load('documentation.published');

        return view('projects.show', compact('project'));
    }
}
