<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\TagController;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    Route::get('/my-tasks', [TaskController::class, 'myTasks'])
        ->name('tasks.my');

    Route::resource('projects', ProjectController::class);

    Route::scopeBindings()->group(function () {
        Route::resource('projects.tasks', TaskController::class);
    });
    
    Route::patch(
        '/projects/{project}/tasks/{task}/status',
        [TaskController::class, 'updateStatus']
    )->name('projects.tasks.updateStatus');

    Route::resource('tags', TagController::class);

    

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
