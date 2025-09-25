@extends('layouts.admin')

@section('title', 'Projects')

@section('content')
<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
    <h2 class="text-2xl font-bold text-primary m-0">Projects</h2>
    <a href="{{ route('admin.projects.create') }}" class="btn-primary">
        <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
        <span>Add New Project</span>
    </a>
</div>
<div class="bg-white rounded-xl shadow-sm border border-[#ece7e3] overflow-x-auto w-full">
    <table class="min-w-full text-base">
        <thead>
            <tr class="bg-[#f7f5f3] text-secondary uppercase tracking-wider">
                <th class="px-6 py-4 text-left font-semibold">Project</th>
                <th class="px-6 py-4 text-left font-semibold">Status</th>
                <th class="px-6 py-4 text-left font-semibold">Actions</th>
            </tr>
        </thead>
        <tbody class="bg-white divide-y divide-[#ece7e3]">
            @forelse($projects as $project)
            <tr class="hover:bg-[#faf8f7] transition">
                <td class="px-6 py-4 whitespace-nowrap">
                    <div class="flex items-center gap-4">
                        <img class="h-14 w-14 rounded-md object-cover border border-[#ece7e3] bg-[#f7f5f3]" src="{{ $project->image_url }}" alt="{{ $project->title }}">
                        <div>
                            <div class="font-semibold text-primary text-lg">{{ $project->title }}</div>
                            <div class="text-xs text-secondary">{{ Str::limit($project->short_description, 70) }}</div>
                        </div>
                    </div>
                </td>
                <td class="px-6 py-4 whitespace-nowrap">
                    <span class="inline-block px-3 py-1 text-sm rounded-full font-semibold @if($project->status === 'active') bg-green-50 text-green-700 @elseif($project->status === 'draft') bg-yellow-50 text-yellow-700 @else bg-red-50 text-red-700 @endif">
                        {{ ucfirst($project->status) }}
                    </span>
                </td>
                <td class="px-6 py-4 whitespace-nowrap">
                    <div class="flex gap-2">
                        <a href="{{ route('admin.projects.edit', $project) }}" class="px-4 py-2 rounded-md bg-[#f7f5f3] text-primary hover:bg-accent hover:text-primary transition text-base">Edit</a>
                        <form action="{{ route('admin.projects.destroy', $project) }}" method="POST" class="inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="px-4 py-2 rounded-md bg-[#f7f5f3] text-red-500 hover:bg-red-100 transition text-base" onclick="return confirm('Are you sure you want to delete this project?')">Delete</button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="3" class="px-6 py-8 text-center text-secondary text-lg">
                    No projects found.<br>
                    <a href="{{ route('admin.projects.create') }}" class="inline-flex items-center gap-2 mt-4 px-6 py-3 rounded-lg bg-accent text-primary font-semibold transition transform hover:bg-primary hover:text-white hover:shadow-lg hover:scale-105 duration-200 text-base">
                        <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                        <span>Add New Project</span>
                    </a>
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

<style>
.btn-primary {
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    padding: 0.75rem 1.5rem;
    border-radius: 0.75rem;
    font-weight: 600;
    font-size: 1rem;
    background: #731211;
    color: #fff;
    border: none;
    box-shadow: 0 2px 8px rgba(115, 18, 17, 0.08);
    transition: background 0.2s, color 0.2s, box-shadow 0.2s, transform 0.1s;
    cursor: pointer;
    text-decoration: none;
}
.btn-primary:hover, .btn-primary:focus {
    background: #997a80;
    color: #fff;
    box-shadow: 0 4px 16px rgba(115, 18, 17, 0.15);
    transform: translateY(-2px) scale(1.03);
    text-decoration: none;
}
.btn-primary svg {
    width: 20px;
    height: 20px;
}
</style>
@endsection
