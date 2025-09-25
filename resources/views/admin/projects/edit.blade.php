@extends('layouts.admin')

@section('title', 'Edit Project')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="bg-white rounded-lg shadow-sm border border-primary-light">
        <div class="px-6 py-4 border-b border-primary-light">
            <h3 class="text-lg font-semibold text-gray-900">Edit Project: {{ $project->title }}</h3>
        </div>

        <form action="{{ route('admin.projects.update', $project) }}" method="POST" enctype="multipart/form-data" class="p-6">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Title -->
                <div class="md:col-span-2">
                    <label for="title" class="block text-sm font-medium text-gray-700 mb-2">Project Title *</label>
                    <input type="text" name="title" id="title" value="{{ old('title', $project->title) }}" required
                           class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-dark focus:border-primary-dark">
                    @error('title')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Short Description -->
                <div class="md:col-span-2">
                    <label for="short_description" class="block text-sm font-medium text-gray-700 mb-2">Short Description *</label>
                    <input type="text" name="short_description" id="short_description" value="{{ old('short_description', $project->short_description) }}" required
                           class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-dark focus:border-primary-dark"
                           placeholder="Brief description for project cards">
                    @error('short_description')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Project Link -->
                <div>
                    <label for="project_link" class="block text-sm font-medium text-gray-700 mb-2">Project Link</label>
                    <input type="url" name="project_link" id="project_link" value="{{ old('project_link', $project->project_link) }}"
                           class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-dark focus:border-primary-dark"
                           placeholder="https://example.com">
                    @error('project_link')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- GitHub Link -->
                <div>
                    <label for="github_link" class="block text-sm font-medium text-gray-700 mb-2">GitHub Link</label>
                    <input type="url" name="github_link" id="github_link" value="{{ old('github_link', $project->github_link) }}"
                           class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-dark focus:border-primary-dark"
                           placeholder="https://github.com/username/repo">
                    @error('github_link')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Current Image -->
                @if($project->image)
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Current Image</label>
                    <img src="{{ $project->image_url }}" alt="{{ $project->title }}" class="w-32 h-24 object-cover rounded-lg border">
                </div>
                @endif

                <!-- New Image -->
                <div class="md:col-span-2">
                    <label for="image" class="block text-sm font-medium text-gray-700 mb-2">New Project Image</label>
                    <input type="file" name="image" id="image" accept="image/*"
                           class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-dark focus:border-primary-dark">
                    <p class="mt-1 text-sm text-gray-500">Leave empty to keep current image. Recommended size: 1200x800 pixels</p>
                    @error('image')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Status -->
                <div>
                    <label for="status" class="block text-sm font-medium text-gray-700 mb-2">Status *</label>
                    <select name="status" id="status" required
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-dark focus:border-primary-dark">
                        <option value="draft" {{ old('status', $project->status) === 'draft' ? 'selected' : '' }}>Draft</option>
                        <option value="active" {{ old('status', $project->status) === 'active' ? 'selected' : '' }}>Active</option>
                        <option value="archived" {{ old('status', $project->status) === 'archived' ? 'selected' : '' }}>Archived</option>
                    </select>
                    @error('status')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Admin Credentials -->
                <div class="md:col-span-2">
                    <h4 class="text-md font-semibold text-gray-800 mb-2 mt-4">Admin Credentials</h4>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label for="admin_username" class="block text-sm font-medium text-gray-700 mb-2">Admin Username</label>
                            <input type="text" name="admin_username" id="admin_username" value="{{ old('admin_username', $project->admin_username) }}"
                                   class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-dark focus:border-primary-dark">
                            @error('admin_username')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                        <div>
                            <label for="admin_password" class="block text-sm font-medium text-gray-700 mb-2">Admin Password</label>
                            <input type="text" name="admin_password" id="admin_password" value="{{ old('admin_password', $project->admin_password) }}"
                                   class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-dark focus:border-primary-dark">
                            @error('admin_password')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- Supervisor Credentials -->
                <div class="md:col-span-2">
                    <h4 class="text-md font-semibold text-gray-800 mb-2 mt-4">Supervisor Credentials</h4>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label for="supervisor_username" class="block text-sm font-medium text-gray-700 mb-2">Supervisor Username</label>
                            <input type="text" name="supervisor_username" id="supervisor_username" value="{{ old('supervisor_username', $project->supervisor_username) }}"
                                   class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-dark focus:border-primary-dark">
                            @error('supervisor_username')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                        <div>
                            <label for="supervisor_password" class="block text-sm font-medium text-gray-700 mb-2">Supervisor Password</label>
                            <input type="text" name="supervisor_password" id="supervisor_password" value="{{ old('supervisor_password', $project->supervisor_password) }}"
                                   class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-dark focus:border-primary-dark">
                            @error('supervisor_password')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </div>
            </div>

            <div class="flex justify-end space-x-4 mt-8">
                <a href="{{ route('admin.projects.index') }}"
                   class="px-4 py-2 text-gray-700 bg-gray-100 hover:bg-gray-200 rounded-lg font-medium transition-colors">
                    Cancel
                </a>
                <button type="submit"
                        style="background:#caa9ab;color:#fff;border:2px solid #caa9ab;box-shadow:0 2px 8px rgba(44,186,116,0.15);padding:0.5rem 1.5rem;border-radius:8px;font-weight:600;font-size:1rem;transition:background 0.2s;"
                        onmouseover="this.style.background='#c59698'" onmouseout="this.style.background='#caa9ab'">
                    Update Project
                </button>
            </div>
        </form>
    </div>
</div>

<script>
// Remove technologies and sort order JS
</script>
@endsection
