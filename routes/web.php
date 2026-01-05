<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\AdminOrderController;
use App\Http\Controllers\AdminProductController;

/*
|--------------------------------------------------------------------------
| Web Routes (Jalur Website)
|--------------------------------------------------------------------------
*/

// ====================================================
// 1. HALAMAN PUBLIK (Bisa diakses siapa saja)
// ====================================================

// Halaman Depan
Route::get('/', [HomeController::class, 'index'])->name('home');

// Katalog Produk
Route::get('/katalog', [ProductController::class, 'index'])->name('products.index');
Route::get('/katalog/{id}', [ProductController::class, 'show'])->name('products.show');


// ====================================================
// 2. GRUP ROUTE MEMBER (Harus Login)
// ====================================================
Route::middleware(['auth'])->group(function () {

    // --- FITUR PROFILE ---
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // --- DASHBOARD USER ---
    Route::get('/dashboard', [OrderController::class, 'index'])->name('dashboard');

    // --- FITUR PEMESANAN (Custom Cake) ---
    // Form Halaman Custom
    Route::get('/order/custom', [OrderController::class, 'customForm'])->name('order.custom');

    // [PERBAIKAN DISINI]
    // Saya ubah name-nya jadi 'orders.storeCustom' (pakai 's') biar cocok sama Form
    Route::post('/order/custom', [OrderController::class, 'storeCustom'])->name('orders.storeCustom');

    // Route Proses Pesan Kue Biasa
    Route::post('/order/regular', [OrderController::class, 'storeRegular'])->name('order.storeRegular');

    // --- DETAIL & PEMBAYARAN ---
    Route::get('/orders/{id}', [OrderController::class, 'show'])->name('orders.show');

    // Upload Bukti Bayar (Saya rapikan jadi satu saja biar tidak bingung)
    Route::post('/orders/{id}/payment', [OrderController::class, 'uploadPaymentProof'])->name('payment.upload');
});


// ====================================================
// 3. GRUP ROUTE ADMIN (Harus Login & Role Admin)
// ====================================================
Route::middleware(['auth', 'admin'])->group(function () {

    // --- DASHBOARD ADMIN ---
    Route::get('/admin/dashboard', [AdminOrderController::class, 'dashboard'])->name('admin.dashboard');

    // --- MANAJEMEN PESANAN (Orders) ---
    Route::get('/admin/orders', [AdminOrderController::class, 'index'])->name('admin.orders.index');

    // Route Export (PDF/CSV)
    Route::get('/admin/orders/export', [AdminOrderController::class, 'exportCsv'])->name('admin.orders.export');
    Route::get('/admin/orders/export/csv', [AdminOrderController::class, 'exportCsv'])->name('admin.orders.export.csv');
    Route::get('/admin/orders/export/pdf', [AdminOrderController::class, 'exportPdf'])->name('admin.orders.export.pdf');

    // Detail & Update Status
    Route::get('/admin/orders/{id}', [AdminOrderController::class, 'show'])->name('admin.orders.show');
    Route::patch('/admin/orders/{id}', [AdminOrderController::class, 'updateStatus'])->name('admin.orders.update');
    Route::delete('/admin/orders/{id}', [AdminOrderController::class, 'destroy'])->name('admin.orders.destroy');

    // Cetak Invoice
    Route::get('/admin/orders/{id}/invoice', [AdminOrderController::class, 'generateInvoice'])->name('admin.orders.invoice');

    // --- MANAJEMEN PRODUK (Products) ---
    // Lihat & Tambah
    Route::get('/admin/products', [AdminProductController::class, 'index'])->name('admin.products.index');
    Route::get('/admin/products/create', [AdminProductController::class, 'create'])->name('admin.products.create');
    Route::post('/admin/products', [AdminProductController::class, 'store'])->name('admin.products.store');

    // Edit & Update
    Route::get('/admin/products/{id}/edit', [AdminProductController::class, 'edit'])->name('admin.products.edit');
    Route::put('/admin/products/{id}', [AdminProductController::class, 'update'])->name('admin.products.update');

    // Hapus
    Route::delete('/admin/products/{id}', [AdminProductController::class, 'destroy'])->name('admin.products.destroy');

});

require __DIR__.'/auth.php';
