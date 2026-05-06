<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\AdminController;

// Auth routes
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Public event routes
Route::get('/', [EventController::class, 'index'])->name('event.index');
Route::get('/event/{id}', [EventController::class, 'detail'])->name('event.detail');
Route::post('/daftar', [EventController::class, 'daftar'])->name('daftar')->middleware('auth');

// Admin routes
// Admin routes (tanpa middleware admin)
Route::middleware(['auth'])->prefix('admin')->group(function () {
    Route::get('/dashboard_admin', [AdminController::class, 'index'])->name('admin.dashboard');
    Route::post('/event', [AdminController::class, 'storeEvent'])->name('admin.event.store');
    Route::put('/event/{id}', [AdminController::class, 'updateEvent'])->name('admin.event.update');
    Route::delete('/event/{id}', [AdminController::class, 'deleteEvent'])->name('admin.event.delete');
    Route::delete('/user/{id}', [AdminController::class, 'deleteUser'])->name('admin.user.delete');
});