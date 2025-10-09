<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;

Route::get('/', function () {
    return view('welcome');
});

// ROUTE UNTUK DASHBOARD
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified', 'RoleCheck:admin'])->name('dashboard');

// ROUTE UNTUK PROFILE (SUDAH ADA SEBELUMNYA)
Route::middleware(['auth', 'verified', 'RoleCheck:admin'])->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// TAMBAHAN: ROUTE UNTUK PRODUCT (BARU DITAMBAHKAN)
Route::middleware(['auth', 'verified', 'RoleCheck:admin'])->group(function () {
    // Halaman utama daftar produk
    Route::get('/product', [ProductController::class, 'index'])->name('product-index'); 

    // Form tambah produk
    Route::get('/product/create', [ProductController::class, 'create'])->name('product-create');

    // Simpan data produk baru
    Route::post('/product', [ProductController::class, 'store'])->name('product-store');

    // Tampilkan detail produk
    Route::get('/product/{id}', [ProductController::class, 'show'])->name('product-show');

    // Edit produk
    Route::get('/product/{id}/edit', [ProductController::class, 'edit'])->name('product-edit');

    // Update produk
    Route::put('/product/{id}', [ProductController::class, 'update'])->name('product-update');

    // Hapus produk
    Route::delete('/product/{id}', [ProductController::class, 'destroy'])->name('product-delete'); 
});
// 🟩 AKHIR TAMBAHAN PRODUCT

require __DIR__.'/auth.php';
