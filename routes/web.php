<?php

use App\Http\Controllers\AlatOlahragaController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\LapanganController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])
        ->middleware('throttle:10,1')->name('register.store');

    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])
        ->middleware('throttle:5,1')->name('login.store');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/', function () {
        return redirect()->route('lapangan.index');
    });

    Route::resource('lapangan', LapanganController::class)->parameters([
        'lapangan' => 'id',
    ]);

    Route::get('/alat/create', [AlatOlahragaController::class, 'create'])
        ->name('alat.create');

    Route::resource('alat', AlatOlahragaController::class)
        ->except(['create'])
        ->parameters([
            'alat' => 'id',
        ]);
});
