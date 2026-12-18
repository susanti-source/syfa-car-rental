<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\LogoutController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome')->name('home');

Route::middleware('guest')->group(function (): void {
    Route::get('/login', [LoginController::class, 'create'])->name('login');
    Route::post('/login', [LoginController::class, 'store']);
    Route::get('/register', [RegisterController::class, 'create'])->name('register');
    Route::post('/register', [RegisterController::class, 'store']);
});

Route::middleware('auth')->group(function (): void {
    Route::post('/logout', [LogoutController::class, 'destroy'])->name('logout');

    Route::get('/dashboard', function () {
        return match (auth()->user()->role) {
            'admin' => redirect()->route('dashboard.admin'),
            'owner' => redirect()->route('dashboard.owner'),
            'pelanggan' => redirect()->route('dashboard.pelanggan'),
            default => abort(403),
        };
    })->name('dashboard');

    Route::middleware('role:admin')->get('/dashboard/admin', [DashboardController::class, 'admin'])
        ->name('dashboard.admin');

    Route::middleware('role:pelanggan')->get('/dashboard/pelanggan', [DashboardController::class, 'pelanggan'])
        ->name('dashboard.pelanggan');

    Route::middleware('role:owner')->get('/dashboard/owner', [DashboardController::class, 'owner'])
        ->name('dashboard.owner');
});
