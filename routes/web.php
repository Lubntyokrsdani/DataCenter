<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProfileController; // <-- TAMBAHKAN BARIS INI

Route::get('/', [AuthController::class, 'index']);

Route::get('/login', [AuthController::class, 'index'])->name('login');

Route::post('/login', [AuthController::class, 'login']);

Route::post('/register', [AuthController::class, 'register']);

Route::middleware('auth')->group(function () {
// Tampilkan Halaman Profil
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    
    // Update Informasi Profil (Nama, Email, No. HP)
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    
    // Update Password
    Route::put('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password.update');
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');
});