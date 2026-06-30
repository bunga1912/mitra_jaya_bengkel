<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboard;
use App\Http\Controllers\Mekanik\DashboardController as MekanikDashboard;
use App\Http\Controllers\Mekanik\ScanQRController;
use App\Http\Controllers\Mekanik\StatusPengerjaanController;
use App\Http\Controllers\Kasir\DashboardController as KasirDashboard;
use App\Http\Controllers\Kasir\NFCController;
use App\Http\Controllers\Kasir\PembayaranController;
use App\Http\Controllers\Kasir\InvoiceController;
use App\Http\Controllers\Pelanggan\DashboardController as PelangganDashboard;
use App\Http\Controllers\Pelanggan\AntrianController;
use App\Http\Controllers\Pelanggan\GeolocationController;
use App\Http\Controllers\Pelanggan\RiwayatController;

// Landing page
Route::get('/', [PageController::class, 'landing'])->name('landing');

// Auth
Route::get('/login', [AuthController::class, 'login'])->name('login');
Route::post('/login', [AuthController::class, 'doLogin'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Admin
Route::prefix('admin')->middleware('check.role:admin')->group(function () {
    Route::get('/dashboard', [AdminDashboard::class, 'index'])->name('admin.dashboard');
});

// Mekanik
Route::prefix('mekanik')->middleware('check.role:mekanik')->group(function () {
    Route::get('/dashboard', [MekanikDashboard::class, 'index'])->name('mekanik.dashboard');
    Route::get('/scan-qr', [ScanQRController::class, 'index'])->name('mekanik.scan-qr');
    Route::get('/update-status', [StatusPengerjaanController::class, 'index'])->name('mekanik.update-status');
});

// Kasir
Route::prefix('kasir')->middleware('check.role:kasir')->group(function () {
    Route::get('/dashboard', [KasirDashboard::class, 'index'])->name('kasir.dashboard');
    Route::get('/nfc', [NFCController::class, 'index'])->name('kasir.nfc');
    Route::get('/pembayaran', [PembayaranController::class, 'index'])->name('kasir.pembayaran');
    Route::get('/invoice', [InvoiceController::class, 'index'])->name('kasir.invoice');
});

// Pelanggan
Route::prefix('pelanggan')->middleware('check.role:pelanggan')->group(function () {
    Route::get('/dashboard', [PelangganDashboard::class, 'index'])->name('pelanggan.dashboard');
    Route::get('/antrian', [AntrianController::class, 'index'])->name('pelanggan.antrian');
    Route::get('/geolocation', [GeolocationController::class, 'index'])->name('pelanggan.geolocation');
    Route::get('/riwayat', [RiwayatController::class, 'index'])->name('pelanggan.riwayat');
});