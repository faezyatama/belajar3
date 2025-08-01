<?php

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\alamatC;
use App\Http\Controllers\CekoutController;
use App\Http\Controllers\UserController;


foreach (config('tenancy.central_domains') as $domain) {
     Route::domain($domain)->group(function () {

        Auth::routes();
        Route::get('/', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

        // Route untuk Admin
        Route::middleware(['auth', 'admin'])->group(function () {
            Route::get('/admin', [AdminController::class, 'index'])->name('admin.dashboard');
        });

        // Route untuk User biasa
        Route::middleware(['auth'])->group(function () {
            Route::get('/user', [UserController::class, 'index'])->name('user.dashboard');
            Route::get('/user/logout', [UserController::class, 'logout']);
            Route::post('/user/profile', [UserController::class, 'profile']);
            Route::post('/user/layananAktif', [UserController::class, 'layananAktif']);
            Route::post('/user/produkSoftware', [UserController::class, 'produkSoftware']);
            Route::post('/user/pelatihan', [UserController::class, 'pelatihan']);
            Route::post('/user/pengaturan', [UserController::class, 'pengaturan']);
            Route::post('/user/loadKeranjang', [CekoutController::class, 'loadKeranjang']);
            Route::post('/user/tambahKeKeranjang', [CekoutController::class, 'tambahKeKeranjang']);
            Route::post('/user/hapusKeranjang', [CekoutController::class, 'hapusKeranjang']);
            Route::post('/user/kirimRequestBayar', [CekoutController::class, 'kirimRequestBayar']);
            Route::post('/user/tampilkanRekeningPembayaran', [CekoutController::class, 'tampilkanRekeningPembayaran']);
            Route::post('/user/cekPembayaran', [CekoutController::class, 'cekPembayaran']);
            Route::post('/user/daftarkanKoperasiDanBayar', [CekoutController::class, 'daftarkanKoperasiDanBayar']);
            Route::post('/user/batalkanTransfer', [CekoutController::class, 'batalkanTransfer']);

            Route::post('/user/submitskema', [UserController::class, 'submitskema']);
            Route::post('/user/submitkopdata', [UserController::class, 'submitkopdata']);
            Route::post('/user/submitberitaacara', [UserController::class, 'submitberitaacara']);
            Route::post('/user/submitJenisUsaha', [UserController::class, 'submitJenisUsaha']);
            Route::post('/user/submitNotaris', [UserController::class, 'submitNotaris']);

            Route::get('/user/dataProvinsi', [alamatC::class, 'dataProvinsi']);
            Route::get('/user/provinsiTerpilih', [alamatC::class, 'provinsiTerpilih']);
            Route::get('/user/kabupatenTerpilih', [alamatC::class, 'kabupatenTerpilih']);
        });
    });

    Route::get('dataProvinsi', [alamatC::class, 'dataProvinsi']);
    Route::get('provinsiTerpilih', [alamatC::class, 'provinsiTerpilih']);
    Route::get('kabupatenTerpilih', [alamatC::class, 'kabupatenTerpilih']);
}
