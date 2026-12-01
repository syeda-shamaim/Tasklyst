<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\TaskCategoryController;
use App\Http\Controllers\TaskController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| guest             -> only for visitors who are NOT logged in
| auth              -> only for logged-in users (protected routes)
| profile.complete  -> our custom middleware: the user must have
|                      completed their profile first
|
*/

Route::redirect('/', '/dashboard');

// Login & registration (guests only)
Route::middleware('guest')->group(function () {
    Route::get('register', [RegisterController::class, 'create'])->name('register');
    Route::post('register', [RegisterController::class, 'store']);

    Route::get('login', [LoginController::class, 'create'])->name('login');
    Route::post('login', [LoginController::class, 'store'])->middleware('throttle:5,1');
});

// Everything below requires the user to be logged in
Route::middleware('auth')->group(function () {
    Route::post('logout', [LoginController::class, 'destroy'])->name('logout');

    // The profile page must stay reachable, otherwise users could never complete it.
    Route::get('profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('profile', [ProfileController::class, 'update'])->name('profile.update');

    // These pages also require a completed profile
    Route::middleware('profile.complete')->group(function () {
        Route::get('dashboard', DashboardController::class)->name('dashboard');

        Route::resource('projects', ProjectController::class);
        Route::resource('tasks', TaskController::class);
        Route::resource('categories', CategoryController::class);

        // Assign / remove a single category on a task
        Route::post('tasks/{task}/categories', [TaskCategoryController::class, 'store'])
            ->name('tasks.categories.store');
        Route::delete('tasks/{task}/categories/{category}', [TaskCategoryController::class, 'destroy'])
            ->name('tasks.categories.destroy');
    });
});
