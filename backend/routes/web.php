<?php

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\CategorieController;
use App\Http\Controllers\Admin\ClientController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\LocationController;
use App\Http\Controllers\Admin\VehiculeController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => auth()->check() && auth()->user()->isAdmin()
    ? redirect()->route('admin.dashboard')
    : redirect()->route('login'));

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:10,1')->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    Route::resource('categories', CategorieController::class)->except(['show']);
    Route::resource('vehicules', VehiculeController::class);

    Route::get('locations', [LocationController::class, 'index'])->name('locations.index');
    Route::get('locations/{location}', [LocationController::class, 'show'])->name('locations.show');
    Route::patch('locations/{location}/accepter', [LocationController::class, 'accepter'])->name('locations.accepter');
    Route::patch('locations/{location}/refuser', [LocationController::class, 'refuser'])->name('locations.refuser');
    Route::patch('locations/{location}/demarrer', [LocationController::class, 'demarrer'])->name('locations.demarrer');
    Route::patch('locations/{location}/terminer', [LocationController::class, 'terminer'])->name('locations.terminer');

    Route::get('clients', [ClientController::class, 'index'])->name('clients.index');
    Route::get('clients/{client}', [ClientController::class, 'show'])->name('clients.show');
});
