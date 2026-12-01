<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\BarangController;
use App\Http\Controllers\SatuanController;
use App\Http\Controllers\VendorController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\MarginPenjualanController;
use App\Http\Controllers\PengadaanController;
use App\Http\Controllers\PenerimaanController;
use App\Http\Controllers\ReturController;
use App\Http\Controllers\PenjualanController;
use App\Http\Controllers\KartuStokController;
use App\Http\Controllers\LaporanController;


// halaman utama
Route::get('/', function () {
    return redirect()->route('login');
});

// login
Route::get('/login', [LoginController::class, 'index'])
    ->name('login');

Route::post('/login', [LoginController::class, 'login'])
    ->middleware('throttle:5,1')
    ->name('login.process');


// halaman yang membutuhkan login
Route::middleware('login.session')->group(function () {

    // logout
    Route::post('/logout', [LoginController::class, 'logout'])
        ->name('logout');


    // admin
    Route::prefix('admin')
        ->name('admin.')
        ->middleware('role.session:admin')
        ->group(function () {

            // dashboard
            Route::get('/dashboard', [
                DashboardController::class, 'index'
            ])->name('dashboard');

            // master data
            Route::resource('barang', BarangController::class)
                ->except(['show']);

            Route::resource('satuan', SatuanController::class)
                ->except(['show']);

            Route::resource('vendor', VendorController::class)
                ->except(['show']);

            Route::resource('user', UserController::class)
                ->except(['show']);

           Route::get('role', [RoleController::class, 'index'])
                ->name('role.index');

            Route::resource('margin', MarginPenjualanController::class)
                ->except(['show']);

            // transaksi pengadaan
            Route::resource('pengadaan', PengadaanController::class)
                ->except(['show']);

            // transaksi penerimaan
            Route::resource('penerimaan', PenerimaanController::class)
                ->only(['index', 'create', 'store', 'edit', 'update']);

            // detail pengadaan untuk form penerimaan
            Route::get('/pengadaan/{id}/detail-barang', [
                PenerimaanController::class, 'getDetailPengadaan'
            ])->whereNumber('id')
              ->name('pengadaan.detail-barang');

            // transaksi retur
            Route::resource('retur', ReturController::class)
                ->only(['index', 'create', 'store', 'show']);

            // mengambil barang berdasarkan penerimaan untuk form retur
            Route::get('penerimaan/{id}/barang-retur', [
                ReturController::class, 'getBarang'
            ])->whereNumber('id')
            ->name('penerimaan.barang-retur');

            // kartu stok
            Route::get('/kartu-stok', [
                KartuStokController::class, 'index'
            ])->name('kartu-stok.index');

            // monitoring penjualan
            Route::get('/penjualan', [
                PenjualanController::class, 'index'
            ])->name('penjualan.index');

            Route::get('/penjualan/{id}', [
                PenjualanController::class, 'show'
            ])->whereNumber('id')
              ->name('penjualan.show');

            // laporan
            Route::get('/laporan', [
                LaporanController::class, 'index'
            ])->name('laporan.index');
        });


    // kasir
    Route::prefix('kasir')
        ->name('kasir.')
        ->middleware('role.session:kasir')
        ->group(function () {

            // dashboard
            Route::get('/dashboard', [
                DashboardController::class, 'index'
            ])->name('dashboard');

            // transaksi penjualan
            Route::resource('penjualan', PenjualanController::class)
                ->only(['index', 'create', 'store', 'show']);
        });


    // manajer
    Route::prefix('manajer')
        ->name('manajer.')
        ->middleware('role.session:manajer')
        ->group(function () {

            // dashboard
            Route::get('/dashboard', [
                DashboardController::class, 'index'
            ])->name('dashboard');

            // laporan bisnis
            Route::get('/laporan', [
                LaporanController::class, 'index'
            ])->name('laporan.index');
        });

});
