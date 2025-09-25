@extends('layouts.app')

@section('title', 'Project Gallery')

@section('content')
<div class="gallery-container">
    <!-- Header Section -->
    <header class="gallery-header">
        <div class="header-content-modern">
            <a href="{{ route('home') }}" class="back-btn-modern" title="Back to Home">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M19 12H5M12 19l-7-7 7-7"/>
                </svg>
            </a>
            <div class="header-center-modern">
                <h1 class="gallery-title-modern">Project Gallery</h1>

            </div>
            <div class="stats-summary-modern">
                <span class="stat-item-modern">
                    <span class="stat-number-modern ">{{ $projects->count() }}</span>
                    <span class="stat-label-modern ">Projects</span>
                </span>
            </div>
        </div>
    </header>

    <!-- Projects Grid -->
    <main class="projects-section">
        <div class="projects-grid" id="projectsGrid">
            @if($projects->count() > 0)
                @foreach($projects as $project)
                    <article class="project-card" data-category="{{ $project->featured ? 'featured' : 'regular' }}" data-title="{{ strtolower($project->title) }}">
                        <div class="card-header">
                            <div class="project-image">
                                @if($project->image)
                                    <img src="{{ asset('storage/' . $project->image) }}" alt="{{ $project->title }}" class="project-img">
                                @else
                                    <div class="project-placeholder">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                            <path d="M14.828 14.828a4 4 0 01-5.656 0M9 10h1m4 0h1m-6 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                        </svg>
                                    </div>
                                @endif
                                @if($project->featured)
                                    <div class="featured-badge">
                                        <svg viewBox="0 0 24 24" fill="currentColor">
                                            <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
                                        </svg>
                                        Featured
                                    </div>
                                @endif
                            </div>
                        </div>

                        <div class="card-body">
                            <div class="project-info">
                                <h3 class="project-title">{{ $project->title }}</h3>
                                @if($project->short_description)
                                    <p class="project-description">{{ Str::limit($project->short_description, 120) }}</p>
                                @endif
                            </div>
                            {{-- DEV ONLY: Show admin/supervisor credentials --}}
                            <div class="project-credentials" style="margin-bottom: 1rem;">
                                <div style="font-size: 0.85rem; color: #997a80;">
                                    <strong>Admin:</strong> {{ $project->admin_username ?? '-' }} / {{ $project->admin_password ?? '-' }}<br>
                                    <strong>Supervisor:</strong> {{ $project->supervisor_username ?? '-' }} / {{ $project->supervisor_password ?? '-' }}
                                </div>
                            </div>

                            @if($project->technologies)
                                <div class="tech-stack">
                                    @foreach(collect($project->technologies)->take(4) as $tech)
                                        <span class="tech-tag">{{ $tech }}</span>
                                    @endforeach
                                    @if(count($project->technologies) > 4)
                                        <span class="tech-tag more">+{{ count($project->technologies) - 4 }}</span>
                                    @endif
                                </div>
                            @endif

                            <div class="card-actions">
                                <a href="{{ $project->project_link ?? '#' }}" target="_blank" class="btn-primary {{ !$project->project_link ? 'disabled' : '' }}" {{ !$project->project_link ? 'onclick="return false;"' : '' }}>
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6M15 3h6v6M10 14L21 3"/>
                                    </svg>
                                    <span>{{ $project->project_link ? 'Launch App' : 'No Link Available' }}</span>
                                </a>
                                @if($project->github_link)
                                    <a href="{{ $project->github_link }}" target="_blank" class="btn-secondary">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                            <path d="M9 19c-5 1.5-5-2.5-7-3m14 6v-3.87a3.37 3.37 0 0 0-.94-2.61c3.14-.35 6.44-1.54 6.44-7A5.44 5.44 0 0 0 20 4.77 5.07 5.07 0 0 0 19.91 1S18.73.65 16 2.48a13.38 13.38 0 0 0-7 0C6.27.65 5.09 1 5.09 1A5.07 5.07 0 0 0 5 4.77a5.44 5.44 0 0 0-1.5 3.78c0 5.42 3.3 6.61 6.44 7A3.37 3.37 0 0 0 9 18.13V22"/>
                                        </svg>
                                        <span>Code</span>
                                    </a>
                                @endif
                            </div>
                        </div>
                    </article>
                @endforeach
            @else
                <div class="empty-state">
                    <div class="empty-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                        </svg>
                    </div>
                    <h3>No Projects Available</h3>
                    <p>We're working on adding amazing projects to showcase. Check back soon!</p>
                    <a href="{{ route('admin.dashboard') }}" class="btn-primary">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M12 5v14M5 12h14"/>
                        </svg>
                        <span>Submit Project</span>
                    </a>
                </div>
            @endif
        </div>
    </main>
</div>

<style>
:root {
    --color-background: #eae0dc;
    --color-primary: #731211;
    --color-secondary: #997a80;
    --color-accent: #a4b5c3;
    --color-surface: #f8f6f4;
    --color-border: #d4c8c0;
    --shadow-sm: 0 1px 3px rgba(0, 0, 0, 0.1);
    --shadow-md: 0 4px 6px rgba(0, 0, 0, 0.1);
    --shadow-lg: 0 10px 15px rgba(0, 0, 0, 0.1);
    --radius-sm: 8px;
    --radius-md: 12px;
    --radius-lg: 16px;
}

* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    /* Allow scrolling */
    overflow-y: auto;
}

.gallery-container {
    height: 100vh;
    background: var(--color-background);
    display: flex;
    flex-direction: column;
    font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
    overflow: hidden;
}

/* Hide scrollbar but allow scroll */
html, body, .gallery-container {
    scrollbar-width: none; /* Firefox */
}
.gallery-container::-webkit-scrollbar, body::-webkit-scrollbar, html::-webkit-scrollbar {
    display: none; /* Chrome, Safari, Opera */
}

/* Header Section */
.gallery-header {
    background: var(--color-surface);
    border-bottom: 1px solid var(--color-border);
    padding: 0.5rem 0;
    position: sticky;
    top: 0;
    z-index: 100;
}

.header-content-modern {
    max-width: 1200px;
    margin: 0 auto;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 1.5rem;
    padding: 0 1.5rem;
    min-height: 56px;
}

.back-btn-modern {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 36px;
    height: 36px;
    border-radius: 50%;
    background: var(--color-accent);
    color: var(--color-primary);
    transition: background 0.2s, color 0.2s;
    border: none;
    text-decoration: none;
    font-size: 1.1rem;
    box-shadow: none;
}
.back-btn-modern:hover {
    background: var(--color-secondary);
    color: var(--color-background);
}
.back-btn-modern svg {
    width: 18px;
    height: 18px;
}

.header-center-modern {
    flex: 1;
    text-align: center;
}
.gallery-title-modern {
    font-size: 1.35rem;
    font-weight: 800;
    color: var(--color-primary);
    margin-bottom: 0.1rem;
    letter-spacing: 0.01em;
}
.gallery-subtitle-modern {
    color: var(--color-secondary);
    font-size: 0.85rem;
    font-weight: 500;
    letter-spacing: 0.01em;
}

.stats-summary-modern {
    display: flex;
    gap: 1rem;
    align-items: center;
}
.stat-item-modern {
    display: flex;
    flex-direction: column;
    align-items: center;
    min-width: 48px;
    text-align: center;
}
.stat-number-modern {
    font-size: 1.1rem;
    font-weight: 700;
    color: var(--color-primary);
    line-height: 1.1;
}
.stat-label-modern {
    font-size: 0.7rem;
    color: var(--color-secondary);
    text-transform: uppercase;
    letter-spacing: 0.5px;
    line-height: 1.1;
}

/* Filter Section */
.filter-section {
    background: var(--color-background);
    padding: 1rem 2rem;
    border-bottom: 1px solid var(--color-border);
}

.filter-content {
    max-width: 1400px;
    margin: 0 auto;
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 1rem;
}

.search-box {
    position: relative;
    flex: 1;
    max-width: 400px;
}

.search-icon {
    position: absolute;
    left: 1rem;
    top: 50%;
    transform: translateY(-50%);
    width: 18px;
    height: 18px;
    color: var(--color-secondary);
}

.search-input {
    width: 100%;
    padding: 0.75rem 1rem 0.75rem 2.5rem;
    border: 1px solid var(--color-border);
    border-radius: var(--radius-sm);
    background: var(--color-surface);
    color: var(--color-primary);
    font-size: 0.9rem;
    transition: all 0.2s ease;
}

.search-input:focus {
    outline: none;
    border-color: var(--color-primary);
    box-shadow: 0 0 0 3px rgba(115, 18, 17, 0.1);
}

.filter-options {
    display: flex;
    gap: 0.5rem;
}

.filter-btn {
    padding: 0.5rem 1rem;
    border: 1px solid var(--color-border);
    background: var(--color-surface);
    color: var(--color-secondary);
    border-radius: var(--radius-sm);
    font-size: 0.85rem;
    font-weight: 500;
    cursor: pointer;
    transition: all 0.2s ease;
}

.filter-btn.active,
.filter-btn:hover {
    background: var(--color-primary);
    color: var(--color-background);
    border-color: var(--color-primary);
}

/* Projects Section */
.projects-section {
    flex: 1;
    background: var(--color-background);
    overflow-y: auto;
    -ms-overflow-style: none;  /* IE and Edge */
    scrollbar-width: none;  /* Firefox */
}

.projects-grid {
    padding: 2rem;
    max-width: 1400px;
    margin: 0 auto;
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(400px, 1fr));
    gap: 2rem;
    align-items: start;
}
.projects-grid::-webkit-scrollbar {
    display: none;
}

/* Project Cards */
.project-card {
    background: var(--color-surface);
    border: 1px solid var(--color-border);
    border-radius: var(--radius-lg);
    overflow: hidden;
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    display: flex;
    flex-direction: column;
    position: relative;
    box-shadow: var(--shadow-sm);
}

.project-card:hover {
    transform: translateY(-8px);
    box-shadow: var(--shadow-lg);
    border-color: var(--color-accent);
}

.project-card:hover {
    transform: translateY(-4px);
    box-shadow: var(--shadow-lg);
    border-color: var(--color-accent);
}

.card-header {
    position: relative;
    height: 200px;
    overflow: hidden;
}

.project-image {
    width: 100%;
    height: 100%;
    position: relative;
}

.project-img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.4s cubic-bezier(0.4, 0, 0.2, 1);
}

.project-card:hover .project-img {
    transform: scale(1.1);
}

.project-placeholder {
    width: 100%;
    height: 100%;
    background: var(--color-accent);
    display: flex;
    align-items: center;
    justify-content: center;
}

.project-placeholder svg {
    width: 48px;
    height: 48px;
    stroke: var(--color-background);
}

.featured-badge {
    position: absolute;
    top: 1rem;
    right: 1rem;
    background: var(--color-primary);
    color: var(--color-background);
    padding: 0.5rem 0.75rem;
    border-radius: var(--radius-sm);
    font-size: 0.75rem;
    font-weight: 600;
    display: flex;
    align-items: center;
    gap: 0.25rem;
}

.featured-badge svg {
    width: 14px;
    height: 14px;
}

.card-body {
    padding: 1.25rem 1.5rem 1.25rem 1.5rem;
    display: flex;
    flex-direction: column;
    flex: 1;
    overflow: hidden;
}

.project-info {
    margin-bottom: 0.75rem;
    flex: 0 1 auto;
}

.project-title {
    font-size: 1.25rem;
    font-weight: 700;
    color: var(--color-primary);
    margin-bottom: 0.5rem;
    line-height: 1.3;
}

.project-description {
    color: var(--color-secondary);
    font-size: 0.9rem;
    line-height: 1.6;
    margin-bottom: 0.5rem;
}

.tech-stack {
    display: flex;
    flex-wrap: wrap;
    gap: 0.5rem;
    margin-bottom: 1rem;
}

.tech-tag {
    background: var(--color-accent);
    color: var(--color-primary);
    padding: 0.375rem 0.875rem;
    border-radius: 20px;
    font-size: 0.75rem;
    font-weight: 600;
    transition: all 0.2s ease;
}

.tech-tag:hover {
    background: var(--color-primary);
    color: var(--color-background);
    transform: translateY(-1px);
}

.tech-tag.more {
    background: var(--color-secondary);
    color: var(--color-background);
}

.card-actions {
    display: flex;
    gap: 0.75rem;
    padding-top: 0.75rem;
    border-top: 1px solid var(--color-border);
}

.btn-primary,
.btn-secondary {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    padding: 0.875rem 1.25rem;
    border-radius: var(--radius-sm);
    text-decoration: none;
    font-weight: 600;
    font-size: 0.9rem;
    transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
    flex: 1;
    justify-content: center;
    border: none;
    cursor: pointer;
}

.btn-primary {
    background: var(--color-primary);
    color: var(--color-background);
    box-shadow: 0 2px 4px rgba(115, 18, 17, 0.2);
}

.btn-primary:hover {
    background: var(--color-secondary);
    transform: translateY(-2px);
    box-shadow: 0 4px 8px rgba(115, 18, 17, 0.3);
}

.btn-primary.disabled {
    background: var(--color-border);
    color: var(--color-secondary);
    cursor: not-allowed;
    opacity: 0.6;
    box-shadow: none;
}

.btn-primary.disabled:hover {
    background: var(--color-border);
    transform: none;
    box-shadow: none;
}

.btn-secondary {
    background: var(--color-accent);
    color: var(--color-primary);
    box-shadow: 0 2px 4px rgba(164, 181, 195, 0.2);
}

.btn-secondary:hover {
    background: var(--color-secondary);
    color: var(--color-background);
    transform: translateY(-2px);
    box-shadow: 0 4px 8px rgba(164, 181, 195, 0.3);
}

.btn-primary svg,
.btn-secondary svg {
    width: 16px;
    height: 16px;
}

/* Empty State */
.empty-state {
    grid-column: 1 / -1;
    text-align: center;
    padding: 4rem 2rem;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    min-height: 400px;
}

.empty-icon {
    width: 80px;
    height: 80px;
    background: var(--color-accent);
    border-radius: var(--radius-lg);
    display: flex;
    align-items: center;
    justify-content: center;
    margin-bottom: 2rem;
}

.empty-icon svg {
    width: 40px;
    height: 40px;
    stroke: var(--color-background);
}

.empty-state h3 {
    font-size: 1.5rem;
    font-weight: 600;
    color: var(--color-primary);
    margin-bottom: 1rem;
}

.empty-state p {
    color: var(--color-secondary);
    margin-bottom: 2rem;
    max-width: 400px;
}

/* Responsive Design */
@media (max-width: 1024px) {
    .header-content-modern {
        flex-direction: column;
        align-items: stretch;
        gap: 0.5rem;
        padding: 0 0.5rem;
        min-height: 0;
    }

    .header-center-modern {
        text-align: center;
    }

    .stats-summary-modern {
        justify-content: center;
        gap: 0.5rem;
    }

    .gallery-title-modern {
        font-size: 1.1rem;
    }

    .filter-content {
        flex-direction: column;
        align-items: stretch;
    }

    .search-box {
        max-width: none;
    }

    .projects-grid {
        grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
        padding: 1.5rem;
        gap: 1.5rem;
    }
}

@media (max-width: 768px) {
    .gallery-header {
        padding: 1rem;
    }

    .filter-section {
        padding: 1rem;
    }

    .projects-grid {
        grid-template-columns: 1fr;
        gap: 1.5rem;
        padding: 1rem;
    }

    .project-card {
        max-width: 400px;
        margin: 0 auto;
        height: auto;
        min-height: 450px;
    }

    .card-actions {
        flex-direction: column;
        gap: 0.75rem;
    }
}

@media (max-width: 480px) {
    .gallery-title-modern {
        font-size: 1.1rem;
    }

    .stats-summary-modern {
        gap: 0.5rem;
    }

    .filter-options {
        flex-wrap: wrap;
    }
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.getElementById('searchInput');
    const filterBtns = document.querySelectorAll('.filter-btn');
    const projectCards = document.querySelectorAll('.project-card');
    const projectsGrid = document.getElementById('projectsGrid');

    // Search functionality
    searchInput.addEventListener('input', function() {
        const searchTerm = this.value.toLowerCase();

        projectCards.forEach(card => {
            const title = card.getAttribute('data-title');
            const isVisible = title.includes(searchTerm);
            card.style.display = isVisible ? 'flex' : 'none';
        });
    });

    // Filter functionality
    filterBtns.forEach(btn => {
        btn.addEventListener('click', function() {
            const filter = this.getAttribute('data-filter');

            // Update active button
            filterBtns.forEach(b => b.classList.remove('active'));
            this.classList.add('active');

            // Filter cards
            projectCards.forEach(card => {
                const category = card.getAttribute('data-category');
                const isVisible = filter === 'all' ||
                                (filter === 'featured' && category === 'featured') ||
                                (filter === 'recent' && category === 'regular');
                card.style.display = isVisible ? 'flex' : 'none';
            });
        });
    });

    // Animate cards on load
    projectCards.forEach((card, index) => {
        card.style.opacity = '0';
        card.style.transform = 'translateY(20px)';

        setTimeout(() => {
            card.style.transition = 'all 0.6s ease';
            card.style.opacity = '1';
            card.style.transform = 'translateY(0)';
        }, index * 100);
    });
});
</script>
@endsection
