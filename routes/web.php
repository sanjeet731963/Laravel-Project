<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\InterventionController;

// Landing page
Route::get('/', function () {
    return view('welcome');
});

// Main application routes (we can wrap these in auth middleware later if needed, for now just basic routes)
Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
Route::get('/schools', [DashboardController::class, 'schools'])->name('schools');
Route::get('/students', [StudentController::class, 'index'])->name('students');
Route::get('/dropout-analysis', [DashboardController::class, 'dropoutAnalysis'])->name('dropout.analysis');
Route::get('/interventions', [InterventionController::class, 'index'])->name('interventions');
Route::get('/reports', [DashboardController::class, 'reports'])->name('reports');
