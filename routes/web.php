<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\BerkasController;
use App\Http\Controllers\SuperAdminController;

// Redirect root to login page
Route::get('/', function () {
    return redirect()->route('login');
});

// Routes for Admin and Superadmin
Route::middleware(['auth', 'role:admin,superadmin'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    
    // Berkas routes
    Route::get('/berkas/create', [BerkasController::class, 'create'])->name('berkas.create');
    Route::post('/berkas', [BerkasController::class, 'store'])->name('berkas.store');
    Route::put('/berkas/{id}/update-status', [BerkasController::class, 'updateStatus'])->name('berkas.update_status');
    Route::delete('/berkas/{id}', [BerkasController::class, 'destroy'])->name('berkas.destroy');
});

// Routes for Superadmin only
Route::middleware(['auth', 'role:superadmin'])->group(function () {
    Route::get('/superadmin', [SuperAdminController::class, 'index'])->name('superadmin.index');
});


// Auth routes provided by Laravel Breeze
require __DIR__.'/auth.php';