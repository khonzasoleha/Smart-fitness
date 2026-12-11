<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware(['auth', 'verified'])->group(function () {
    
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::post('/dashboard/update', [DashboardController::class, 'update'])->name('dashboard.update');
    Route::get('/profile-fitness', [DashboardController::class, 'profile'])->name('profile.fitness');
    Route::get('/progress-tracking', [DashboardController::class, 'progress'])->name('progress.tracking');

    Route::get('/bmi-result', function () {
        return view('bmi');
    })->name('bmi.result');

    Route::get('/rekomendasi-latihan', function () {
        return view('rekomendasi');
    })->name('rekomendasi.latihan');
    
    Route::get('/analisis-insight', [DashboardController::class, 'analisis'])->name('analisis.insight');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    
});

require __DIR__.'/auth.php';