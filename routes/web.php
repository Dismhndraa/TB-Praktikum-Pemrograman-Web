<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PertandinganController;
use App\Http\Controllers\PemesananController;

// Halaman utama redirect ke login
Route::get('/', function () {
    return redirect('/login');
});

// Route Autentikasi (Guest - belum login)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'tampilkanLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'prosesLogin']);
    Route::get('/register', [AuthController::class, 'tampilkanRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'prosesRegister']);
});

// Route yang memerlukan autentikasi
Route::middleware('auth')->group(function () {
    
    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    
    // Logout
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    
    // CRUD Pertandingan (Admin only untuk create, edit, delete)
    Route::resource('pertandingan', PertandinganController::class);
    
    // CRUD Pemesanan (Login required)
    Route::resource('pemesanan', PemesananController::class);
    Route::patch('/pemesanan/{pemesanan}/status', [PemesananController::class, 'updateStatus'])->name('pemesanan.updateStatus');
    Route::get('/pemesanan/export/csv', [PemesananController::class, 'exportCsv'])->name('pemesanan.exportCsv');
    
});