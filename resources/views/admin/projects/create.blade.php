@extends('layouts.admin')

@section('title', 'Create Project')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="bg-white rounded-xl shadow-sm border border-[#ece7e3] p-8">
        <h2 class="text-2xl font-bold text-primary mb-6">Create New Project</h2>
        <form action="{{ route('admin.projects.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf
            <div class="space-y-4">
                <div>
                    <label for="title" class="block text-sm font-semibold text-primary mb-1">Project Title <span class="text-red-500">*</span></label>
                    <input type="text" name="title" id="title" value="{{ old('title') }}" required class="w-full px-4 py-2 rounded-lg border border-[#ece7e3] bg-[#f7f5f3] focus:border-primary focus:ring-2 focus:ring-accent text-primary">
                    @error('title')
                    <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label for="short_description" class="block text-sm font-semibold text-primary mb-1">Short Description <span class="text-red-500">*</span></label>
                    <input type="text" name="short_description" id="short_description" value="{{ old('short_description') }}" required class="w-full px-4 py-2 rounded-lg border border-[#ece7e3] bg-[#f7f5f3] focus:border-primary focus:ring-2 focus:ring-accent text-primary" placeholder="Brief description for project cards">
                    @error('short_description')
                    <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                    @enderror
                </div>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="project_link" class="block text-sm font-semibold text-primary mb-1">Project Link</label>
                    <input type="url" name="project_link" id="project_link" value="{{ old('project_link') }}" class="w-full px-4 py-2 rounded-lg border border-[#ece7e3] bg-[#f7f5f3] focus:border-primary focus:ring-2 focus:ring-accent text-primary" placeholder="https://example.com">
                    @error('project_link')
                    <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label for="github_link" class="block text-sm font-semibold text-primary mb-1">GitHub Link</label>
                    <input type="url" name="github_link" id="github_link" value="{{ old('github_link') }}" class="w-full px-4 py-2 rounded-lg border border-[#ece7e3] bg-[#f7f5f3] focus:border-primary focus:ring-2 focus:ring-accent text-primary" placeholder="https://github.com/username/repo">
                    @error('github_link')
                    <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                    @enderror
                </div>
            </div>
            <div class="space-y-4">
                <div>
                    <label for="image" class="block text-sm font-semibold text-primary mb-1">Project Image</label>
                    <input type="file" name="image" id="image" accept="image/*" class="w-full px-4 py-2 rounded-lg border border-[#ece7e3] bg-[#f7f5f3] focus:border-primary focus:ring-2 focus:ring-accent text-primary">
                    <p class="mt-1 text-xs text-gray-500">Recommended size: 1200x800 pixels</p>
                    @error('image')
                    <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                    @enderror
                </div>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="status" class="block text-sm font-semibold text-primary mb-1">Status <span class="text-red-500">*</span></label>
                    <select name="status" id="status" required class="w-full px-4 py-2 rounded-lg border border-[#ece7e3] bg-[#f7f5f3] focus:border-primary focus:ring-2 focus:ring-accent text-primary">
                        <option value="draft" {{ old('status') === 'draft' ? 'selected' : '' }}>Draft</option>
                        <option value="active" {{ old('status') === 'active' ? 'selected' : '' }}>Active</option>
                        <option value="archived" {{ old('status') === 'archived' ? 'selected' : '' }}>Archived</option>
                    </select>
                    @error('status')
                    <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                    @enderror
                </div>
            </div>
            <div class="space-y-4">
                <div>
                    <label for="admin_username" class="block text-sm font-semibold text-primary mb-1">Admin Username</label>
                    <input type="text" name="admin_username" id="admin_username" value="{{ old('admin_username') }}" class="w-full px-4 py-2 rounded-lg border border-[#ece7e3] bg-[#f7f5f3] focus:border-primary focus:ring-2 focus:ring-accent text-primary">
                    @error('admin_username')
                    <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label for="admin_password" class="block text-sm font-semibold text-primary mb-1">Admin Password</label>
                    <input type="text" name="admin_password" id="admin_password" value="{{ old('admin_password') }}" class="w-full px-4 py-2 rounded-lg border border-[#ece7e3] bg-[#f7f5f3] focus:border-primary focus:ring-2 focus:ring-accent text-primary">
                    @error('admin_password')
                    <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label for="supervisor_username" class="block text-sm font-semibold text-primary mb-1">Supervisor Username</label>
                    <input type="text" name="supervisor_username" id="supervisor_username" value="{{ old('supervisor_username') }}" class="w-full px-4 py-2 rounded-lg border border-[#ece7e3] bg-[#f7f5f3] focus:border-primary focus:ring-2 focus:ring-accent text-primary">
                    @error('supervisor_username')
                    <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label for="supervisor_password" class="block text-sm font-semibold text-primary mb-1">Supervisor Password</label>
                    <input type="text" name="supervisor_password" id="supervisor_password" value="{{ old('supervisor_password') }}" class="w-full px-4 py-2 rounded-lg border border-[#ece7e3] bg-[#f7f5f3] focus:border-primary focus:ring-2 focus:ring-accent text-primary">
                    @error('supervisor_password')
                    <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                    @enderror
                </div>
            </div>
            <div class="flex justify-end gap-3 pt-6">
                <a href="{{ route('admin.projects.index') }}" class="px-4 py-2 rounded-lg bg-[#f7f5f3] text-primary font-medium hover:bg-accent hover:text-primary transition">Cancel</a>
                <button type="submit" class="px-4 py-2 rounded-lg bg-[#f7f5f3] text-primary font-medium hover:bg-accent hover:text-primary transition">Create Project</button>
            </div>
        </form>
    </div>
</div>
@endsection
