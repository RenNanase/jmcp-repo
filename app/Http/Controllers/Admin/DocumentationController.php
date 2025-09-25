<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Documentation;
use App\Models\Project;
use Illuminate\Http\Request;

class DocumentationController extends Controller
{
    public function index()
    {
        $documentation = Documentation::with('project')->orderBy('sort_order')->get();
        return view('admin.documentation.index', compact('documentation'));
    }

    public function create()
    {
        $projects = Project::all();
        return view('admin.documentation.create', compact('projects'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'project_id' => 'required|exists:projects,id',
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'section' => 'required|string|max:100',
            'sort_order' => 'integer|min:0',
            'is_published' => 'boolean'
        ]);

        $validated['is_published'] = $request->has('is_published');

        Documentation::create($validated);

        return redirect()->route('admin.documentation.index')->with('success', 'Documentation created successfully!');
    }

    public function edit(Documentation $documentation)
    {
        $projects = Project::all();
        return view('admin.documentation.edit', compact('documentation', 'projects'));
    }

    public function update(Request $request, Documentation $documentation)
    {
        $validated = $request->validate([
            'project_id' => 'required|exists:projects,id',
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'section' => 'required|string|max:100',
            'sort_order' => 'integer|min:0',
            'is_published' => 'boolean'
        ]);

        $validated['is_published'] = $request->has('is_published');

        $documentation->update($validated);

        return redirect()->route('admin.documentation.index')->with('success', 'Documentation updated successfully!');
    }

    public function destroy(Documentation $documentation)
    {
        $documentation->delete();

        return redirect()->route('admin.documentation.index')->with('success', 'Documentation deleted successfully!');
    }
}