<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProjectController extends Controller
{
    public function index()
    {
        $projects = Project::orderBy('title', 'asc')->get();
        return view('admin.projects.index', compact('projects'));
    }

    public function create()
    {
        return view('admin.projects.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'short_description' => 'required|string|max:255',
            'project_link' => 'nullable|url',
            'github_link' => 'nullable|url',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'status' => 'required|in:draft,active,archived',
            'admin_username' => 'nullable|string|max:255',
            'admin_password' => 'nullable|string|max:255',
            'supervisor_username' => 'nullable|string|max:255',
            'supervisor_password' => 'nullable|string|max:255',
        ]);

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('projects', 'public');
        }

        $validated['featured'] = $request->has('featured');
        $validated['technologies'] = $request->input('technologies', []);
        $validated['admin_username'] = $request->input('admin_username');
        $validated['admin_password'] = $request->input('admin_password');
        $validated['supervisor_username'] = $request->input('supervisor_username');
        $validated['supervisor_password'] = $request->input('supervisor_password');

        Project::create($validated);

        return redirect()->route('admin.projects.index')->with('success', 'Project created successfully!');
    }

    public function edit(Project $project)
    {
        return view('admin.projects.edit', compact('project'));
    }

    public function update(Request $request, Project $project)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'short_description' => 'required|string|max:255',
            'project_link' => 'nullable|url',
            'github_link' => 'nullable|url',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'status' => 'required|in:draft,active,archived',
            'admin_username' => 'nullable|string|max:255',
            'admin_password' => 'nullable|string|max:255',
            'supervisor_username' => 'nullable|string|max:255',
            'supervisor_password' => 'nullable|string|max:255',
        ]);

        if ($request->hasFile('image')) {
            if ($project->image) {
                Storage::disk('public')->delete($project->image);
            }
            $validated['image'] = $request->file('image')->store('projects', 'public');
        }

        $validated['featured'] = $request->has('featured');
        $validated['technologies'] = $request->input('technologies', []);
        $validated['admin_username'] = $request->input('admin_username');
        $validated['admin_password'] = $request->input('admin_password');
        $validated['supervisor_username'] = $request->input('supervisor_username');
        $validated['supervisor_password'] = $request->input('supervisor_password');

        $project->update($validated);

        return redirect()->route('admin.projects.index')->with('success', 'Project updated successfully!');
    }

    public function destroy(Project $project)
    {
        if ($project->image) {
            Storage::disk('public')->delete($project->image);
        }

        $project->delete();

        return redirect()->route('admin.projects.index')->with('success', 'Project deleted successfully!');
    }
}
