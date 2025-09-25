@extends('layouts.app')

@section('title', 'Home')

@section('content')
<!-- Aesthetic Landing Page - No Scroll -->
<div class="aesthetic-bg h-screen relative overflow-hidden">
    <!-- Floating Orbs -->
    <div class="floating-orb orb-1"></div>
    <div class="floating-orb orb-2"></div>
    <div class="floating-orb orb-3"></div>
    <div class="floating-orb orb-4"></div>

    <!-- Main Content Container -->
    <div class="relative z-10 h-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
        <div class="content-grid">
            <!-- Header Section -->
            <div class="text-center">
                <div class="mb-2">
                    <span class="inline-block px-4 py-1 bg-accent/10 text-accent text-sm font-medium rounded-full border border-accent/20">
                        Welcome
                    </span>
                </div>
                <h1 class="text-4xl md:text-6xl font-bold mb-4 animate-fade-in-up">
                    <span class="text-primary-dark">Project</span>
                    <span class="gradient-text">Showcase</span>
                </h1>
                <p class="text-lg md:text-xl text-gray-700 max-w-2xl mx-auto animate-fade-in-up" style="animation-delay: 0.2s;">
                    Discover innovative projects and cutting-edge technologies
                </p>
            </div>

            <!-- Main Content Area -->
            <div class="flex flex-col justify-center">
                <!-- Featured Projects Section -->
                <div class="mb-8">
                    <div class="text-center mb-6">
                        <h2 class="text-2xl md:text-3xl font-bold text-gray-900 mb-2">
                            Featured <span class="text-accent">Projects</span>
                        </h2>
                        <p class="text-gray-600">Showcasing my best work and technical expertise</p>
                    </div>

                    <!-- Featured Projects Grid -->
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        @if(isset($featuredProjects) && $featuredProjects->count() > 0)
                            @foreach($featuredProjects->take(3) as $project)
                            <div class="project-card glass-card rounded-2xl overflow-hidden border border-white/30 hover:border-accent/50 transition-all duration-300 group">
                                <!-- Project Image -->
                                <div class="relative overflow-hidden h-40">
                                    <img src="{{ $project->image_url }}" alt="{{ $project->title }}"
                                         class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                                    <div class="absolute inset-0 bg-gradient-to-t from-black/30 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                                    <!-- Status Badge -->
                                    <div class="absolute top-3 right-3">
                                        <span class="bg-accent/90 text-white px-2 py-1 rounded-full text-xs font-medium">
                                            Featured
                                        </span>
                                    </div>
                                </div>

                                <!-- Project Content -->
                                <div class="p-5">
                                    <h3 class="text-lg font-bold text-gray-900 mb-2 group-hover:text-accent transition-colors">
                                        {{ $project->title }}
                                    </h3>
                                    <p class="text-gray-600 text-sm mb-4 line-clamp-2">{{ Str::limit($project->short_description, 70) }}</p>

                                    <!-- Technologies -->
                                    @if($project->technologies)
                                    <div class="flex flex-wrap gap-1 mb-4">
                                        @foreach(collect($project->technologies)->take(3) as $tech)
                                        <span class="bg-primary-light/50 text-primary-dark px-2 py-1 rounded-full text-xs font-medium border border-primary-light/30">
                                            {{ $tech }}
                                        </span>
                                        @endforeach
                                    </div>
                                    @endif

                                    <!-- Action Buttons -->
                                    <div class="flex space-x-2">
                                        @if($project->project_link)
                                        <a href="{{ $project->project_link }}" target="_blank"
                                           class="flex-1 bg-accent hover:bg-accent/90 text-white px-3 py-2 rounded-lg text-xs font-medium transition-colors text-center">
                                            View Live
                                        </a>
                                        @endif
                                        @if($project->github_link)
                                        <a href="{{ $project->github_link }}" target="_blank"
                                           class="flex-1 bg-primary-dark hover:bg-primary-dark/90 text-white px-3 py-2 rounded-lg text-xs font-medium transition-colors text-center">
                                            GitHub
                                        </a>
                                        @endif
                                        <a href="{{ route('projects.show', $project) }}"
                                           class="flex-1 bg-primary-medium hover:bg-primary-medium/90 text-primary-dark px-3 py-2 rounded-lg text-xs font-medium transition-colors text-center">
                                            Details
                                        </a>
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        @else
                            <!-- Placeholder Cards -->
                            @for($i = 0; $i < 3; $i++)
                            <div class="glass-card rounded-2xl overflow-hidden border border-white/30 opacity-60">
                                <div class="h-40 bg-gradient-to-br from-primary-light/30 to-primary-medium/30 flex items-center justify-center">
                                    <div class="text-primary-dark text-5xl animate-pulse-glow">📁</div>
                                </div>
                                <div class="p-5">
                                    <div class="h-5 bg-gray-200 rounded mb-3 animate-pulse"></div>
                                    <div class="h-4 bg-gray-200 rounded mb-4 animate-pulse"></div>
                                    <div class="flex space-x-1 mb-4">
                                        <div class="w-12 h-6 bg-gray-200 rounded-full animate-pulse"></div>
                                        <div class="w-16 h-6 bg-gray-200 rounded-full animate-pulse"></div>
                                    </div>
                                    <div class="flex space-x-2">
                                        <div class="flex-1 h-8 bg-gray-200 rounded-lg animate-pulse"></div>
                                        <div class="flex-1 h-8 bg-gray-200 rounded-lg animate-pulse"></div>
                                    </div>
                                </div>
                            </div>
                            @endfor
                        @endif
                    </div>
                </div>
            </div>

            <!-- Bottom Section -->
            <div class="flex flex-col sm:flex-row justify-between items-center space-y-4 sm:space-y-0">
                <!-- CTA Buttons -->
                <div class="flex flex-col sm:flex-row space-y-3 sm:space-y-0 sm:space-x-4">
                    <a href="{{ route('projects.index') }}"
                       class="group relative px-8 py-3 bg-accent hover:bg-accent/90 text-white rounded-full font-semibold transition-all duration-300 transform hover:scale-105 shadow-lg">
                        <span class="relative z-10 flex items-center">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path>
                            </svg>
                            View All Projects
                        </span>
                        <div class="absolute inset-0 bg-gradient-to-r from-accent to-primary-dark rounded-full opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                    </a>

                    <a href="{{ route('admin.dashboard') }}"
                       class="group px-8 py-3 bg-white/90 hover:bg-white text-primary-dark rounded-full font-semibold transition-all duration-300 transform hover:scale-105 shadow-lg border border-white/50 hover:border-primary-dark">
                        <span class="flex items-center">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                            </svg>
                            Admin Dashboard
                        </span>
                    </a>
                </div>

                <!-- Quick Stats -->
                <div class="flex space-x-8 text-center">
                    <div class="glass-effect px-4 py-2 rounded-lg">
                        <div class="text-2xl font-bold text-primary-dark">{{ isset($allProjects) ? $allProjects->count() : 0 }}</div>
                        <div class="text-sm text-gray-600">Total Projects</div>
                    </div>
                    <div class="glass-effect px-4 py-2 rounded-lg">
                        <div class="text-2xl font-bold text-accent">{{ isset($featuredProjects) ? $featuredProjects->count() : 0 }}</div>
                        <div class="text-sm text-gray-600">Featured</div>
                    </div>
                    <div class="glass-effect px-4 py-2 rounded-lg">
                        <div class="text-2xl font-bold text-primary-medium">{{ isset($allProjects) ? $allProjects->where('status', 'active')->count() : 0 }}</div>
                        <div class="text-sm text-gray-600">Active</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Decorative Corner Elements -->
    <div class="absolute top-0 left-0 w-32 h-32 border-l-4 border-t-4 border-primary-light/30 opacity-50"></div>
    <div class="absolute top-0 right-0 w-32 h-32 border-r-4 border-t-4 border-accent/30 opacity-50"></div>
    <div class="absolute bottom-0 left-0 w-32 h-32 border-l-4 border-b-4 border-primary-dark/30 opacity-50"></div>
    <div class="absolute bottom-0 right-0 w-32 h-32 border-r-4 border-b-4 border-primary-medium/30 opacity-50"></div>
</div>
@endsection
