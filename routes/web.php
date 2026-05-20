<?php

use App\Http\Controllers\AlertController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\CookieConsentController;
use App\Http\Controllers\CropRecommendationController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PumpStatusController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SensorDataController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');

// Cookie consent (public).
Route::post('/cookie-consent', [CookieConsentController::class, 'store'])->name('cookie-consent.store');

// Contact form (public).
Route::post('/contact', [ContactController::class, 'store'])->name('contact.store');

// Authenticated dashboard and system features.
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/crop-recommendations', [CropRecommendationController::class, 'index'])->name('crop-recommendations.index');
    Route::resource('/sensor-data', SensorDataController::class)
        ->except('show')
        // Important: keep route parameter name consistent with controller method argument ($sensorData)
        ->parameters(['sensor-data' => 'sensorData'])
        ->names('sensor-data');
    Route::get('/alerts', [AlertController::class, 'index'])->name('alerts.index');
    Route::post('/pump-status', [PumpStatusController::class, 'update'])->name('pump-status.update');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
