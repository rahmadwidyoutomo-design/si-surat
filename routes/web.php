<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\SuratCategoryController;
use App\Http\Controllers\SuratController;
use App\Http\Controllers\SuratMasukController;
use App\Http\Controllers\SuratSettingController;
use App\Http\Controllers\SuratTemplateController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

// Guest routes
Route::middleware('guest')->group(function () {
    Route::get('/', [AuthController::class, 'showLogin']);
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

// Authenticated routes
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Surat (semua user bisa buat & lihat)
    Route::resource('surat', SuratController::class);
    Route::get('/surat/{surat}/cetak', [SuratController::class, 'cetak'])->name('surat.cetak');

    // Surat Masuk (semua user bisa lihat, admin bisa input)
    Route::get('/surat-masuk', [SuratMasukController::class, 'index'])->name('surat-masuk.index');

    // Admin only routes
    Route::middleware('role:admin')->group(function () {
        Route::get('/surat-masuk/create', [SuratMasukController::class, 'create'])->name('surat-masuk.create');
        Route::post('/surat-masuk', [SuratMasukController::class, 'store'])->name('surat-masuk.store');
        Route::delete('/surat-masuk/{suratMasuk}', [SuratMasukController::class, 'destroy'])->name('surat-masuk.destroy');

        Route::resource('users', UserController::class);
        Route::resource('categories', SuratCategoryController::class);

        // Kelola Surat (Settings & Template)
        Route::get('/settings', [SuratSettingController::class, 'edit'])->name('settings.edit');
        Route::put('/settings', [SuratSettingController::class, 'update'])->name('settings.update');
        Route::get('/templates', [SuratTemplateController::class, 'index'])->name('templates.index');
        Route::get('/templates/{category}/edit', [SuratTemplateController::class, 'edit'])->name('templates.edit');
        Route::put('/templates/{category}', [SuratTemplateController::class, 'update'])->name('templates.update');
    });

    Route::get('/surat-masuk/{suratMasuk}', [SuratMasukController::class, 'show'])->name('surat-masuk.show');
});
