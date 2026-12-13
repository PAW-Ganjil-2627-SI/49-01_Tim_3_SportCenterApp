<?php

use App\Http\Controllers\AlatOlahragaController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\LapanganController;
use App\Http\Controllers\PelangganController;
use App\Http\Controllers\PelatihController;
use App\Http\Controllers\PemesananController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route(auth()->check() ? 'lapangan.index' : 'login');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:20,1')->name('login.store');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::resource('lapangan', LapanganController::class)->except(['show']);
    Route::resource('alat', AlatOlahragaController::class)->except(['show']);
    Route::resource('pelatih', PelatihController::class)->except(['show']);
    Route::resource('pelanggan', PelangganController::class);
    Route::patch('pelanggan/{pelanggan}/toggle-status', [PelangganController::class, 'toggleStatus'])->name('pelanggan.toggleStatus');
    Route::resource('pemesanan', PemesananController::class);
});
Route::get('/api/lapangan', function () {
    return \App\Models\Lapangan::all();
});
