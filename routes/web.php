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

// Auth Routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegistrationForm'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Student Routes
Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    
    Route::prefix('rekomendasi')->group(function () {
        Route::get('/form', [RekomendasiController::class, 'showForm'])->name('rekomendasi.form');
        Route::post('/proses', [RekomendasiController::class, 'processRecommendation'])->name('rekomendasi.proses');
        Route::get('/hasil', [RekomendasiController::class, 'showResult'])->name('rekomendasi.hasil');
        Route::get('/export-pdf', [RekomendasiController::class, 'exportPDF'])->name('rekomendasi.export-pdf');
        Route::get('/history', [RekomendasiController::class, 'history'])->name('rekomendasi.history');
        Route::delete('/history/{id}', [RekomendasiController::class, 'deleteHistory'])->name('rekomendasi.history.delete');
        Route::delete('/history', [RekomendasiController::class, 'clearAllHistory'])->name('rekomendasi.history.clear');
    });
});

// Admin Routes - SEDERHANA TANPA MIDDLEWARE GROUP
Route::middleware(['auth'])->group(function () {
    // Admin Dashboard
    Route::get('/admin/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');
    
    // Jurusan Routes
    Route::get('/admin/jurusan', [AdminController::class, 'jurusanIndex'])->name('admin.jurusan.index');
    Route::get('/admin/jurusan/create', [AdminController::class, 'jurusanCreate'])->name('admin.jurusan.create');
    Route::post('/admin/jurusan', [AdminController::class, 'jurusanStore'])->name('admin.jurusan.store');
    Route::get('/admin/jurusan/{jurusan}/edit', [AdminController::class, 'jurusanEdit'])->name('admin.jurusan.edit');
    Route::put('/admin/jurusan/{jurusan}', [AdminController::class, 'jurusanUpdate'])->name('admin.jurusan.update');
    Route::delete('/admin/jurusan/{jurusan}', [AdminController::class, 'jurusanDestroy'])->name('admin.jurusan.destroy');
    Route::patch('/admin/jurusan/{jurusan}/toggle-status', [AdminController::class, 'jurusanToggleStatus'])->name('admin.jurusan.toggle-status');
    
    // Siswa Routes
    Route::get('/admin/siswa', [AdminController::class, 'siswaIndex'])->name('admin.siswa.index');
    
    // Rekomendasi Routes
    Route::get('/admin/rekomendasi', [AdminController::class, 'rekomendasiIndex'])->name('admin.rekomendasi.index');
    
    // Reports
    Route::get('/admin/reports', [AdminController::class, 'reports'])->name('admin.reports');
});