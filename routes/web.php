<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\Admin\ProjectController as AdminProjectController;
use App\Http\Controllers\Admin\DocumentationController as AdminDocumentationController;

// Public routes
Route::get('/', function () {
    $projects = \App\Models\Project::latest()->get();
    $documentation = \App\Models\Documentation::latest()->get();
    return view('welcome', compact('projects', 'documentation'));
})->name('home');

Route::get('/projects', [ProjectController::class, 'index'])->name('projects.index');
Route::get('/projects/{project}', [ProjectController::class, 'show'])->name('projects.show');

// Gallery route for simple project showcase
Route::get('/gallery', function () {
    $projects = \App\Models\Project::latest()->get();
    return view('gallery', compact('projects'));
})->name('gallery');

// Admin routes
Route::prefix('admin')->name('admin.')->group(function () {
Route::get('/', function () {
        return redirect()->route('admin.projects.index');
    })->name('dashboard');

    // Projects
    Route::resource('projects', AdminProjectController::class);

    // Documentation
    Route::resource('documentation', AdminDocumentationController::class);
});
