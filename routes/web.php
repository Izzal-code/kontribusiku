<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ActivityController;
use App\Http\Controllers\EvidenceController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\TaskController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return auth()->check()
        ? redirect()->route('dashboard')
        : view('welcome');
});

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/activities', [ActivityController::class, 'index'])->name('activities.index');

    Route::get('/members', [\App\Http\Controllers\UserController::class, 'index'])->name('members.index');
    Route::get('/members/create', [\App\Http\Controllers\UserController::class, 'create'])->name('members.create');
    Route::post('/members', [\App\Http\Controllers\UserController::class, 'store'])->name('members.store');

    Route::resource('projects', ProjectController::class);

    Route::resource('tasks', TaskController::class)->except(['destroy']);
    Route::match(['post', 'patch'], '/tasks/{task}/status', [TaskController::class, 'updateStatus'])->name('tasks.updateStatus');

    Route::get('/tasks/{task}/evidence/create', [EvidenceController::class, 'create'])->name('evidence.create');
    Route::post('/tasks/{task}/evidence', [EvidenceController::class, 'store'])->name('evidence.store');
    Route::post('/evidences/{evidence}/review', [EvidenceController::class, 'review'])->name('evidence.review');
    Route::get('/evidences/{evidence}/download', [EvidenceController::class, 'download'])->name('evidence.download');

    Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
    Route::get('/reports/export', [ReportController::class, 'export'])->name('reports.export');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
