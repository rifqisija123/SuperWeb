<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\LogoutController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\KoordinatorController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RelawanController;
use App\Http\Controllers\KunjunganController;

Route::get('/register', [RegisterController::class, 'showRegister'])->name('register');
Route::post('/register', [RegisterController::class, 'register'])->name('register.store');


Route::get('/login', [LoginController::class, 'showLogin'])->name('login');
Route::post('/login', [LoginController::class, 'login'])->name('login.process');


Route::middleware('auth')->group(function () {

    Route::get('/dashboard', fn() => view('dashboard.index'))->name('dashboard');

    Route::prefix('koordinator')->name('koordinator.')->group(function () {
        Route::get('/', [KoordinatorController::class, 'index'])->name('index');
        Route::get('/create', [KoordinatorController::class, 'create'])->name('create');
        Route::post('/store', [KoordinatorController::class, 'store'])->name('store');
        Route::get('/edit', fn() => view('koordinator.edit'))->name('edit');
        Route::get('/detail/{id}', [KoordinatorController::class, 'detail'])->name('detail');
        Route::get('/export-xlsx', [KoordinatorController::class, 'exportXlsx'])->name('export.akun');
        Route::get('/export-detail/{id}', [KoordinatorController::class, 'exportDetailXlsx'])->name('export.detail');
        Route::post('/import', [KoordinatorController::class, 'import'])->name('import');
    });

    Route::prefix('relawan')->name('relawan.')->group(function () {
        Route::get('/', [RelawanController::class, 'index'])->name('index');
        Route::get('/create', [RelawanController::class, 'create'])->name('create');
        Route::post('/store', [RelawanController::class, 'store'])->name('store');
        Route::get('/edit', fn() => view('relawan.edit'))->name('edit');
        Route::get('/detail/{id}', [RelawanController::class, 'detail'])->name('detail');
        Route::get('/export-xlsx', [RelawanController::class, 'exportXlsx'])->name('export.akun');
        Route::get('/export-detail/{id}', [RelawanController::class, 'exportDetailXlsx'])->name('export.detail');
    });

    Route::prefix('kunjungan')->name('kunjungan.')->group(function () {
        Route::get('/', fn() => view('kunjungan.index'))->name('index');
        Route::get('/create', [KunjunganController::class, 'create'])->name('create');
        Route::get('/keluarga', fn() => view('kunjungan.keluarga'))->name('keluarga');
        Route::get('/anggota', fn() => view('kunjungan.anggota'))->name('anggota');
    });

    Route::prefix('suara')->name('suara.')->group(function () {
        Route::get('/', fn() => view('suara.index'))->name('index');
    });

    Route::prefix('kampanye')->name('kampanye.')->group(function () {
        Route::get('/', fn() => view('kampanye.index'))->name('index');
    });
});


Route::post('/logout', [LogoutController::class, 'logout'])->name('logout');
