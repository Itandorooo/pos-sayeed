<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\GoogleController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\PenerimaanBarangController;
use App\Http\Controllers\PengeluaranBarangController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\UserController;
use Egulias\EmailValidator\Result\Reason\DetailedReason;
use Termwind\Components\Raw;
use Illuminate\Http\Request;

Route::get('/', function () {
    $products = \App\Models\Product::where('is_active', true)->get();
    return view('shop.index', compact('products'));
})->name('shop');

Route::post('/login', [LoginController::class, 'handleLogin'])->name('login')->middleware('guest');
Route::get('/auth/google', [GoogleController::class, 'redirectToGoogle'])->name('auth.google');
Route::get('/auth/google/callback', [GoogleController::class, 'handleGoogleCallback']);
Route::get('/login', [LoginController::class, 'index'])->name('login.show')->middleware('guest');

Route::middleware('logged')->group(function () {
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::prefix('get-data')->as('get-data.')->group(function () {
        Route::get('/produk', [ProductController::class, 'getData'])->name('produk');
        Route::get('cek-stok-produk', [ProductController::class, 'cekStok'])->name('cek-stok');
        Route::get('cek-harga-produk', [ProductController::class, 'cekHarga'])->name('cek-harga');
    });

    Route::prefix('users')->as('users.')->controller(UserController::class)->group(function () {
        Route::post('/ganti-password', 'gantiPassword')->name('ganti-password');
        Route::post('/update-profile', 'updateProfile')->name('update-profile');

        Route::middleware('admin')->group(function () {
            Route::get('/', 'index')->name('index');
            Route::post('/', 'store')->name('store');
            Route::delete('/{id}', 'destroy')->name('destroy');
            Route::post('/reset-password', 'resetPassword')->name('reset-password');
        });
    });

    // master-data.kategori.index
    // master-data.kategori/index

    Route::prefix('master-data')->as('master-data.')->group(function () {
        Route::prefix('kategori')->as('kategori.')->controller(KategoriController::class)->group(function () {
            Route::get('/', 'index')->name('index');
            Route::get('/create', 'create')->name('create');
            Route::post('/', 'store')->name('store');
            Route::delete('/{id}', 'destroy')->name('destroy');
        });
        Route::prefix('product')->as('product.')->controller(ProductController::class)->group(function () {
            Route::get('/', 'index')->name('index');
            Route::post('/', 'store')->name('store');
            Route::delete('/{id}', 'destroy')->name('destroy');
        });
    });

    Route::prefix('penerimaan-barang')->as('penerimaan-barang.')->controller(PenerimaanBarangController::class)->group(function () {
        Route::get('/', 'index')->name('index');
        Route::post('/', 'store')->name('store');
    });

    Route::prefix('pengeluaran-barang')->as('pengeluaran-barang.')->controller(PengeluaranBarangController::class)->group(function () {
        Route::get('/', 'index')->name('index');
        Route::post('/', 'store')->name('store');
    });

    Route::prefix('laporan')->as('laporan.')->group(function () {
        Route::prefix('penerimaan-barang')->as('penerimaan-barang.')->controller(PenerimaanBarangController::class)->group(function () {
            Route::get('/', 'laporan')->name('laporan');
            Route::get('/laporan/{nomor_penerimaan}/detail', 'detailLaporan')->name('detail-laporan');
        });
        Route::prefix('pengeluaran-barang')->as('pengeluaran-barang.')->controller(PengeluaranBarangController::class)->group(function () {
            Route::get('/', 'laporan')->name('laporan');
            Route::get('/laporan/{nomor_pengeluaran}/detail', 'detailLaporan')->name('detail-laporan');
        });
    });
});
