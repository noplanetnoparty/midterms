<?php

use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\SyncController;
use App\Http\Controllers\CandidateController;
use App\Http\Controllers\CountyController;
use App\Http\Controllers\ProfileController;
use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', function () {
    return redirect()->route('candidates.index');
});

Route::get('/candidates', [CandidateController::class, 'index'])->name('candidates.index');
Route::get('/candidates/{candidate}', [CandidateController::class, 'show'])->name('candidates.show');

// County data API endpoints
Route::get('/api/counties/{stateCode}', [CountyController::class, 'getCountiesByState'])->name('api.counties');
Route::get('/api/counties/{stateCode}/geojson', [CountyController::class, 'getCountyGeoJSON'])->name('api.counties.geojson');

Route::get('/dashboard', function () {
    return redirect()->route('admin.dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Admin Routes
    Route::prefix('admin')->name('admin.')->group(function () {
        Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');

        // Data Sync Routes
        Route::post('/sync/fec', [SyncController::class, 'syncFec'])->name('sync.fec');
        Route::post('/sync/articles', [SyncController::class, 'fetchArticles'])->name('sync.articles');
        Route::post('/sync/states', [SyncController::class, 'seedStates'])->name('sync.states');
    });
});

require __DIR__.'/auth.php';
