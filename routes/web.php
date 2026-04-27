<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\ProdukController;
use App\Http\Controllers\StokController;
use App\Http\Controllers\KasirController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\SettingController; 

Route::redirect('/', '/login');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
});

Route::middleware('auth')->group(function () {
    Route::get('/admin/dashboard', function () {
        return view('admin.index');
    })->name('admin.dashboard');

    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');
    Route::get('/admin/dashboard', [DashboardController::class, 'index'])->name('admin.dashboard');
    Route::resource('/admin/kategori', KategoriController::class)->except(['create', 'show', 'edit']);
    Route::resource('/admin/produk', App\Http\Controllers\ProdukController::class)->except(['create', 'show', 'edit']);
    Route::get('/admin/stok', [StokController::class, 'index'])->name('stok.index');
    Route::post('/admin/stok', [StokController::class, 'store'])->name('stok.store');
    Route::get('/admin/kasir', [KasirController::class, 'index'])->name('kasir.index');
    Route::post('/admin/kasir/checkout', [KasirController::class, 'checkout'])->name('kasir.checkout');
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::post('/profile/update', [ProfileController::class, 'update'])->name('profile.update');
    Route::get('/admin/laporan', [LaporanController::class, 'index'])->name('laporan.index');
    Route::resource('/admin/user', UserController::class)->except(['create', 'show', 'edit']);
    Route::get('/admin/setting', [SettingController::class, 'index'])->name('setting.index');
    Route::post('/admin/setting', [SettingController::class, 'update'])->name('setting.update');
    Route::get('/admin/laporan/export', [LaporanController::class, 'exportExcel'])->name('laporan.export');

    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});
