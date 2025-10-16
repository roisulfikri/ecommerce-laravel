<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\HistoryController;
use App\Http\Controllers\User\UserController;
use App\Http\Controllers\Auth\AuthController;

// ======================================================
// GUEST AREA (Login & Register)
// ======================================================
Route::middleware('guest')->group(function () {
    // Halaman login default (welcome)
    Route::get('/', function () {
        return view('welcome');
    })->name('login');

    // Halaman register
    Route::get('/register', [AuthController::class, 'register'])->name('register');
    Route::post('/post-register', [AuthController::class, 'post_register'])->name('post.register');

    // Proses login
    Route::post('/post-login', [AuthController::class, 'login'])->name('post.login');
});

// ======================================================
// ADMIN AREA
// ======================================================
Route::prefix('admin')->name('admin.')->middleware('admin')->group(function () {
    // Dashboard
    Route::get('/', [AdminController::class, 'index'])->name('dashboard');

    // CRUD Produk
    Route::resource('product', ProductController::class);

    // CRUD History
    Route::resource('history', HistoryController::class);

    // Logout admin
    Route::get('/logout', [AuthController::class, 'admin_logout'])->name('logout');
});

// ======================================================
// USER AREA
// ======================================================
Route::prefix('user')->name('user.')->middleware('web')->group(function () {
    // Halaman utama user (tampilan produk)
    Route::get('/', [UserController::class, 'index'])->name('index');

    // Detail produk
    Route::get('/detail/{id}', [UserController::class, 'detail'])->name('detail');

    // Beli produk
    Route::get('/purchase/{productId}/{userId}', [UserController::class, 'purchase'])->name('purchase');

    // Riwayat transaksi user
    Route::get('/history/{id}', [UserController::class, 'history'])->name('history');

    // Detail riwayat transaksi user
    Route::get('/history/detail/{id}', [UserController::class, 'detail_history'])->name('detail.history');

    // Logout user
    Route::get('/logout', [AuthController::class, 'user_logout'])->name('logout');
});
