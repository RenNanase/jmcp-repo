@extends('layouts.admin')

@section('title', 'Edit Documentation')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="bg-white rounded-lg shadow-sm border border-primary-light">
        <div class="px-6 py-4 border-b border-primary-light">
            <h3 class="text-lg font-semibold text-gray-900">Edit Documentation: {{ $documentation->title }}</h3>
        </div>

        <form action="{{ route('admin.documentation.update', $documentation) }}" method="POST" class="p-6">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Project -->
                <div class="md:col-span-2">
                    <label for="project_id" class="block text-sm font-medium text-gray-700 mb-2">Project *</label>
                    <select name="project_id" id="project_id" required
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-dark focus:border-primary-dark">
                        <option value="">Select a project</option>
                        @foreach($projects as $project)
                        <option value="{{ $project->id }}" {{ old('project_id', $documentation->project_id) == $project->id ? 'selected' : '' }}>
                            {{ $project->title }}
                        </option>
                        @endforeach
                    </select>
                    @error('project_id')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Title -->
                <div class="md:col-span-2">
                    <label for="title" class="block text-sm font-medium text-gray-700 mb-2">Documentation Title *</label>
                    <input type="text" name="title" id="title" value="{{ old('title', $documentation->title) }}" required
                           class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-dark focus:border-primary-dark"
                           placeholder="e.g., Installation Guide, API Reference, etc.">
                    @error('title')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Section -->
                <div>
                    <label for="section" class="block text-sm font-medium text-gray-700 mb-2">Section *</label>
                    <select name="section" id="section" required
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-dark focus:border-primary-dark">
                        <option value="general" {{ old('section', $documentation->section) === 'general' ? 'selected' : '' }}>General</option>
                        <option value="installation" {{ old('section', $documentation->section) === 'installation' ? 'selected' : '' }}>Installation</option>
                        <option value="configuration" {{ old('section', $documentation->section) === 'configuration' ? 'selected' : '' }}>Configuration</option>
                        <option value="usage" {{ old('section', $documentation->section) === 'usage' ? 'selected' : '' }}>Usage</option>
                        <option value="api" {{ old('section', $documentation->section) === 'api' ? 'selected' : '' }}>API Reference</option>
                        <option value="examples" {{ old('section', $documentation->section) === 'examples' ? 'selected' : '' }}>Examples</option>
                        <option value="troubleshooting" {{ old('section', $documentation->section) === 'troubleshooting' ? 'selected' : '' }}>Troubleshooting</option>
                        <option value="faq" {{ old('section', $documentation->section) === 'faq' ? 'selected' : '' }}>FAQ</option>
                    </select>
                    @error('section')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Sort Order -->
                <div>
                    <label for="sort_order" class="block text-sm font-medium text-gray-700 mb-2">Sort Order</label>
                    <input type="number" name="sort_order" id="sort_order" value="{{ old('sort_order', $documentation->sort_order) }}" min="0"
                           class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-dark focus:border-primary-dark">
                    @error('sort_order')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Content -->
                <div class="md:col-span-2">
                    <label for="content" class="block text-sm font-medium text-gray-700 mb-2">Content *</label>
                    <textarea name="content" id="content" rows="12" required
                              class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-dark focus:border-primary-dark"
                              placeholder="Write your documentation content here. You can use plain text or basic HTML formatting.">{{ old('content', $documentation->content) }}</textarea>
                    <p class="mt-1 text-sm text-gray-500">You can use basic HTML tags like &lt;strong&gt;, &lt;em&gt;, &lt;code&gt;, &lt;ul&gt;, &lt;ol&gt;, etc.</p>
                    @error('content')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Published -->
                <div class="md:col-span-2">
                    <label class="flex items-center">
                        <input type="checkbox" name="is_published" value="1" {{ old('is_published', $documentation->is_published) ? 'checked' : '' }}
                               class="rounded border-gray-300 text-accent focus:ring-accent">
                        <span class="ml-2 text-sm text-gray-700">Published</span>
                    </label>
                </div>
            </div>

            <div class="flex justify-end space-x-4 mt-8">
                <a href="{{ route('admin.documentation.index') }}"
                   class="px-4 py-2 text-gray-700 bg-gray-100 hover:bg-gray-200 rounded-lg font-medium transition-colors">
                    Cancel
                </a>
                <button type="submit"
                        class="px-6 py-2 bg-accent hover:bg-accent/90 text-white rounded-lg font-medium transition-colors">
                    Update Documentation
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
