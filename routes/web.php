<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PelatihController;

// Rute untuk pengguna yang BELUM login
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

// Rute yang WAJIB login terlebih dahulu
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/', [PelatihController::class, 'index']);
    Route::post('/store', [PelatihController::class, 'store']);
    Route::post('/update/{id}', [PelatihController::class, 'update']);
    Route::get('/delete/{id}', [PelatihController::class, 'destroy']);
});