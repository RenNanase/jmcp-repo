<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Project;
use App\Models\Documentation;

class ProjectSeeder extends Seeder
{
    public function run(): void
    {
        // Sample Project 1
        $project1 = Project::create([
            'title' => 'E-Commerce Platform',
            'description' => 'A modern e-commerce platform built with Laravel and Vue.js. Features include user authentication, product management, shopping cart, payment integration, and admin dashboard.',
            'short_description' => 'Modern e-commerce platform with Laravel and Vue.js',
            'project_link' => 'https://example-ecommerce.com',
            'github_link' => 'https://github.com/username/ecommerce-platform',
            'technologies' => ['Laravel', 'Vue.js', 'Tailwind CSS', 'MySQL', 'Stripe'],
            'status' => 'active',
            'featured' => true,
            'sort_order' => 1
        ]);

        Documentation::create([
            'project_id' => $project1->id,
            'title' => 'Installation Guide',
            'content' => 'To install this e-commerce platform, follow these steps:

1. Clone the repository
2. Install dependencies with composer install
3. Copy .env.example to .env and configure your database
4. Run migrations: php artisan migrate
5. Seed the database: php artisan db:seed
6. Start the development server: php artisan serve

The application will be available at http://localhost:8000',
            'section' => 'installation',
            'sort_order' => 1,
            'is_published' => true
        ]);

        Documentation::create([
            'project_id' => $project1->id,
            'title' => 'API Documentation',
            'content' => 'The API provides endpoints for:

- GET /api/products - List all products
- GET /api/products/{id} - Get product details
- POST /api/cart/add - Add item to cart
- GET /api/cart - View cart contents
- POST /api/checkout - Process checkout

All endpoints require authentication via Bearer token.',
            'section' => 'api',
            'sort_order' => 2,
            'is_published' => true
        ]);

        // Sample Project 2
        $project2 = Project::create([
            'title' => 'Task Management App',
            'description' => 'A collaborative task management application that helps teams organize and track their work. Features include real-time updates, file attachments, team collaboration, and progress tracking.',
            'short_description' => 'Collaborative task management for teams',
            'project_link' => 'https://task-app.example.com',
            'github_link' => 'https://github.com/username/task-management',
            'technologies' => ['React', 'Node.js', 'Express', 'MongoDB', 'Socket.io'],
            'status' => 'active',
            'featured' => true,
            'sort_order' => 2
        ]);

        Documentation::create([
            'project_id' => $project2->id,
            'title' => 'Getting Started',
            'content' => 'Welcome to the Task Management App! This guide will help you get started with managing your team\'s tasks effectively.

Key Features:
- Create and assign tasks
- Set priorities and due dates
- Track progress in real-time
- Collaborate with team members
- Attach files and comments

Start by creating your first project and inviting team members.',
            'section' => 'general',
            'sort_order' => 1,
            'is_published' => true
        ]);

        // Sample Project 3
        $project3 = Project::create([
            'title' => 'Weather Dashboard',
            'description' => 'A beautiful weather dashboard that displays current weather conditions and forecasts. Integrates with multiple weather APIs and provides detailed meteorological data with interactive charts.',
            'short_description' => 'Interactive weather dashboard with forecasts',
            'project_link' => 'https://weather-dashboard.example.com',
            'github_link' => 'https://github.com/username/weather-dashboard',
            'technologies' => ['JavaScript', 'Chart.js', 'OpenWeather API', 'CSS3', 'HTML5'],
            'status' => 'active',
            'featured' => false,
            'sort_order' => 3
        ]);

        Documentation::create([
            'project_id' => $project3->id,
            'title' => 'API Integration',
            'content' => 'This weather dashboard integrates with the OpenWeather API to provide accurate weather data.

Setup:
1. Sign up for an OpenWeather API key
2. Configure the API key in your environment variables
3. The app will automatically fetch weather data for the specified location

The API provides:
- Current weather conditions
- 5-day forecast
- Hourly predictions
- Historical data',
            'section' => 'configuration',
            'sort_order' => 1,
            'is_published' => true
        ]);

        // Sample Project 4
        $project4 = Project::create([
            'title' => 'Portfolio Website',
            'description' => 'A responsive portfolio website built with modern web technologies. Features include smooth animations, contact forms, project showcases, and blog functionality.',
            'short_description' => 'Responsive portfolio with modern design',
            'project_link' => 'https://portfolio.example.com',
            'github_link' => 'https://github.com/username/portfolio',
            'technologies' => ['HTML5', 'CSS3', 'JavaScript', 'GSAP', 'PHP'],
            'status' => 'active',
            'featured' => false,
            'sort_order' => 4
        ]);

        Documentation::create([
            'project_id' => $project4->id,
            'title' => 'Customization Guide',
            'content' => 'Customize your portfolio website by following these steps:

1. Update the personal information in config.php
2. Replace the sample projects with your own
3. Customize the color scheme in the CSS variables
4. Add your own images to the assets folder
5. Update the contact form settings

The website is fully responsive and optimized for all devices.',
            'section' => 'usage',
            'sort_order' => 1,
            'is_published' => true
        ]);
    }
}
