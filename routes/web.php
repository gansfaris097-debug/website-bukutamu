<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\TamuController as AdminTamu;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\TamuController;
use Illuminate\Support\Facades\Route;

// ---------- Sisi tamu ----------
Route::get('/', [TamuController::class, 'create'])->name('tamu.create');
Route::post('/', [TamuController::class, 'store'])->middleware('throttle:10,1')->name('tamu.store');
Route::get('/sukses/{tamu:kode}', [TamuController::class, 'sukses'])->name('tamu.sukses');

Route::get('/checkout', [TamuController::class, 'formCheckout'])->name('tamu.checkout.form');
Route::post('/checkout', [TamuController::class, 'cariCheckout'])->middleware('throttle:20,1')->name('tamu.checkout.cari');
Route::get('/checkout/{tamu:kode}', [TamuController::class, 'tampilCheckout'])->name('tamu.checkout.show');
Route::post('/checkout/{tamu:kode}', [TamuController::class, 'checkout'])->name('tamu.checkout');

// ---------- Autentikasi ----------
Route::get('/masuk', [AuthController::class, 'showLogin'])->middleware('guest')->name('login');
Route::post('/masuk', [AuthController::class, 'login'])->middleware(['guest', 'throttle:5,1'])->name('login.proses');
Route::post('/keluar', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

// ---------- Admin ----------
Route::prefix('admin')->name('admin.')->middleware('auth')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    // Semua role: lihat & catat kepulangan
    Route::get('/tamu', [AdminTamu::class, 'index'])->name('tamu.index');
    Route::post('/tamu/{tamu}/checkout', [AdminTamu::class, 'checkout'])->name('tamu.checkout');

    // Resepsionis & super admin: ekspor, edit, badge
    Route::middleware('role:super_admin,resepsionis')->group(function () {
        Route::get('/tamu/ekspor/{format}', [AdminTamu::class, 'export'])->name('tamu.export');
        Route::put('/tamu/{tamu}', [AdminTamu::class, 'update'])->name('tamu.update');
        Route::get('/tamu/{tamu}/badge', [AdminTamu::class, 'badge'])->name('tamu.badge');
    });

    // Super admin: hapus
    Route::delete('/tamu/{tamu}', [AdminTamu::class, 'destroy'])->middleware('role:super_admin')->name('tamu.destroy');

    Route::get('/tamu/{tamu}', [AdminTamu::class, 'show'])->name('tamu.show');
});
