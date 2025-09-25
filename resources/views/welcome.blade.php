@extends('layouts.app')

@section('title', 'Home')

@section('content')
<div class="modern-landing">
    <!-- Hero Section -->
    <section class="hero-section">
        <div class="hero-container">
            <div class="hero-content">
            

                <h1 class="hero-title">
                    This is a repository of<br>
                    <span class="title-highlight">JMC Projects</span>
                </h1>

                <p class="hero-description">
                    Hi team, here's where I keep track of all the systems I've built. Please feel free to explore and submit your projects.
                </p>

                <div class="hero-actions">
                    <a href="{{ route('gallery') }}" class="btn-primary">
                        <span>Explore Gallery</span>
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M5 12h14M12 5l7 7-7 7"/>
                        </svg>
                    </a>
                    <a href="{{ route('admin.dashboard') }}" class="btn-secondary">
                        <span>Submit Project</span>
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M12 5v14M5 12h14"/>
                        </svg>
                    </a>
                </div>
            </div>
        </div>
    </section>
</div>

<style>
:root {
    --color-background: #f7f5f3;
    --color-primary: #731211;
    --color-secondary: #997a80;
    --color-accent: #a4b5c3;
}

* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    overflow: hidden !important;
}

.modern-landing {
    min-height: 100vh;
    background-color: var(--color-background);
    /* Creative, modern, geometric pattern with organic elements */
    background-image: url('data:image/svg+xml;utf8,<svg width="200" height="200" viewBox="0 0 200 200" fill="none" xmlns="http://www.w3.org/2000/svg"><circle cx="50" cy="50" r="3" fill="%23e0dad6" opacity="0.6"/><circle cx="150" cy="150" r="2" fill="%23e0dad6" opacity="0.4"/><circle cx="100" cy="100" r="1.5" fill="%23e0dad6" opacity="0.5"/><polygon points="180,20 190,40 170,40" fill="%23e0dad6" opacity="0.3"/><polygon points="20,180 40,190 40,170" fill="%23e0dad6" opacity="0.3"/><rect x="80" y="30" width="8" height="8" rx="2" fill="%23e0dad6" opacity="0.4" transform="rotate(45 84 34)"/><rect x="120" y="160" width="6" height="6" rx="1" fill="%23e0dad6" opacity="0.3" transform="rotate(-30 123 163)"/><path d="M 30 120 Q 50 100 70 120 T 110 120" stroke="%23e0dad6" stroke-width="1" fill="none" opacity="0.4"/><path d="M 140 80 Q 160 60 180 80" stroke="%23e0dad6" stroke-width="1" fill="none" opacity="0.3"/></svg>');
    background-size: 200px 200px;
    background-repeat: repeat;
    color: var(--color-primary);
    font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
    overflow: hidden;
    position: relative;
}

.hero-section {
    min-height: 100vh;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 2rem;
}

.hero-container {
    width: 100%;
    max-width: 800px;
    margin: 0 auto;
}

.hero-content {
    text-align: center;
    background: none;
    border-radius: 0;
    box-shadow: none;
    padding: 0;
}

.hero-badge {
    display: inline-block;
    background: var(--color-primary);
    color: var(--color-background);
    padding: 0.75rem 1.5rem;
    border-radius: 50px;
    font-size: 0.95rem;
    font-weight: 600;
    margin-bottom: 3rem;
    letter-spacing: 0.04em;
}

.hero-title {
    font-size: 4.5rem;
    font-weight: 900;
    line-height: 1.1;
    margin-bottom: 2rem;
    color: var(--color-primary);
}

.title-highlight {
    color: var(--color-secondary);
}

.hero-description {
    font-size: 1.25rem;
    color: var(--color-secondary);
    line-height: 1.6;
    margin-bottom: 3rem;
    max-width: 600px;
    margin-left: auto;
    margin-right: auto;
}

.hero-actions {
    display: flex;
    gap: 1.5rem;
    flex-wrap: wrap;
    justify-content: center;
}

.btn-primary, .btn-secondary {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    padding: 1rem 2rem;
    border-radius: 12px;
    text-decoration: none;
    font-weight: 600;
    font-size: 1rem;
    transition: all 0.3s ease;
    border: none;
    cursor: pointer;
}

.btn-primary {
    background: var(--color-primary);
    color: var(--color-background);
}

.btn-primary:hover {
    transform: translateY(-3px);
    box-shadow: 0 10px 20px rgba(115, 18, 17, 0.12);
}

.btn-secondary {
    background: var(--color-accent);
    color: var(--color-primary);
}

.btn-secondary:hover {
    transform: translateY(-3px);
    background: var(--color-accent);
}

.btn-primary svg, .btn-secondary svg {
    width: 20px;
    height: 20px;
    stroke: currentColor;
}

@media (max-width: 768px) {
    .hero-title {
        font-size: 3rem;
    }
    .hero-description {
        font-size: 1.1rem;
    }
    .hero-actions {
        flex-direction: column;
        align-items: center;
    }
    .hero-badge {
        margin-bottom: 2rem;
    }
}

@media (max-width: 480px) {
    .hero-title {
        font-size: 2.5rem;
    }
    .hero-description {
        font-size: 1rem;
    }
}
</style>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const elements = document.querySelectorAll('.hero-content, .floating-card');
    elements.forEach((el, index) => {
        el.style.opacity = '0';
        el.style.transform = 'translateY(30px)';

        setTimeout(() => {
            el.style.transition = 'all 0.8s ease';
            el.style.opacity = '1';
            el.style.transform = 'translateY(0)';
        }, index * 100);
    });
});
</script>
@endsection
