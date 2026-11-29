<?php

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\RequestController;
use App\Http\Controllers\Admin\AdminRequestController;

// Root Redirection
Route::get('/', function () {
    if (Auth::check()) {
        if (Auth::user()->role === 'admin') {
            return redirect()->route('admin.dashboard');
        }
        return redirect()->route('dashboard');
    }
    return redirect()->route('login');
})->name('home');

// Guest Routes (Login & Register)
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login']);

    Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
    Route::post('/register', [RegisterController::class, 'register']);
});

// Authenticated Routes
Route::middleware('auth')->group(function () {
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

    // Student / Standard User Area
    Route::middleware('role:user')->group(function () {
        Route::get('/dashboard', [RequestController::class, 'userDashboard'])->name('dashboard');
        Route::get('/requests/create', [RequestController::class, 'create'])->name('requests.create');
        Route::post('/requests', [RequestController::class, 'store'])->name('requests.store');
        Route::get('/requests/{id}', [RequestController::class, 'show'])->name('requests.show');
    });

    // Admin Protected Area (Module 3)
    Route::middleware('role:admin')->prefix('admin')->name('admin.')->group(function () {
        Route::get('/dashboard', [AdminRequestController::class, 'index'])->name('dashboard');
        Route::get('/requests/{id}', [AdminRequestController::class, 'show'])->name('requests.show');
        Route::put('/requests/{id}', [AdminRequestController::class, 'update'])->name('requests.update');
    });
});