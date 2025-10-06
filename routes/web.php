<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\RekomendasiController;
use App\Http\Controllers\AdminController;
use Illuminate\Support\Facades\Route;

// Public Routes
Route::get('/', function () {
    return view('welcome');
});

// Auth Routes (Custom)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegistrationForm'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

// Logout Route
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Protected Routes
Route::middleware(['auth'])->group(function () {
    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    
    // Recommendation Routes
    Route::prefix('rekomendasi')->group(function () {
        Route::get('/form', [RekomendasiController::class, 'showForm'])->name('rekomendasi.form');
        Route::post('/proses', [RekomendasiController::class, 'processRecommendation'])->name('rekomendasi.proses');
        Route::get('/hasil', [RekomendasiController::class, 'showResult'])->name('rekomendasi.hasil');
        Route::get('/export-pdf', [RekomendasiController::class, 'exportPDF'])->name('rekomendasi.export-pdf');
        Route::get('/history', [RekomendasiController::class, 'history'])->name('rekomendasi.history');
    });

    Route::get('/history', [RekomendasiController::class, 'history'])->name('rekomendasi.history');
        Route::delete('/history/{id}', [RekomendasiController::class, 'deleteHistory'])->name('rekomendasi.history.delete');
        Route::delete('/history', [RekomendasiController::class, 'clearAllHistory'])->name('rekomendasi.history.clear');
});



// Admin Routes
Route::middleware(['auth', 'admin'])->prefix('admin')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');
    
    // Jurusan Management
    Route::get('/jurusan', [AdminController::class, 'jurusanIndex'])->name('admin.jurusan.index');
    Route::get('/jurusan/create', [AdminController::class, 'jurusanCreate'])->name('admin.jurusan.create');
    Route::post('/jurusan', [AdminController::class, 'jurusanStore'])->name('admin.jurusan.store');
    Route::get('/jurusan/{jurusan}/edit', [AdminController::class, 'jurusanEdit'])->name('admin.jurusan.edit');
    Route::put('/jurusan/{jurusan}', [AdminController::class, 'jurusanUpdate'])->name('admin.jurusan.update');
    Route::delete('/jurusan/{jurusan}', [AdminController::class, 'jurusanDestroy'])->name('admin.jurusan.destroy');
    
    // Siswa Management
    Route::get('/siswa', [AdminController::class, 'siswaIndex'])->name('admin.siswa.index');
    
    // Rekomendasi Management
    Route::get('/rekomendasi', [AdminController::class, 'rekomendasiIndex'])->name('admin.rekomendasi.index');
    
    // Reports
    Route::get('/reports', [AdminController::class, 'reports'])->name('admin.reports');
});