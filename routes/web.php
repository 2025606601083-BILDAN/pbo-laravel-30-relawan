<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BantuanController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DistribusiController;
use App\Http\Controllers\KeahlianController;
use App\Http\Controllers\PoskoController;
use App\Http\Controllers\RelawanController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return auth()->check()
        ? redirect()->route('dashboard')
        : redirect()->route('login');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::resource('posko', PoskoController::class)->except(['show']);
    Route::resource('relawan', RelawanController::class)->except(['show']);
    Route::resource('keahlian', KeahlianController::class)->except(['show']);
    Route::resource('bantuan', BantuanController::class)->except(['show']);
    Route::resource('distribusi', DistribusiController::class);
});
