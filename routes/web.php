<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PerusahaanController;
use App\Http\Controllers\LaporanController;

// ============ Auth (TANPA login) ============
Route::get('/login',  [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.do');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Root → ke halaman login
Route::get('/', fn () => redirect('/login'));

// ============ AREA WAJIB LOGIN ============
Route::middleware(\App\Http\Middleware\EnsureLoggedIn::class)->group(function () {

    // Dashboard / Home
    Route::get('/dashboard', fn () => view('dashboard'))->name('dashboard');
    Route::view('/home', 'dashboard')->name('home');

    // Ganti password
    Route::get('/ganti-password',  [AuthController::class, 'showGantiPassword'])->name('ganti-password');
    Route::post('/ganti-password', [AuthController::class, 'gantiPassword'])->name('ganti-password.update');

    // ===== Laporan =====
    Route::view('/laporan', 'laporan')->name('laporan');
    Route::get('/laporan/{slug}/preview',  [LaporanController::class, 'preview'])->name('laporan.preview');
    Route::get('/laporan/{slug}/print',    [LaporanController::class, 'print'])->name('laporan.print');
    Route::get('/laporan/{slug}/download', [LaporanController::class, 'download'])->name('laporan.download');

    // ===== Perusahaan (CRUD) =====
    Route::get('/data',                  [PerusahaanController::class, 'index'])->name('perusahaan.index');
    Route::get('/data/{id}',             [PerusahaanController::class, 'show'])->where('id', '[0-9]+')->name('perusahaan.show');
    Route::get('/perusahaan/tambah',     [PerusahaanController::class, 'tambah'])->name('perusahaan.tambah');
    Route::post('/perusahaan',           [PerusahaanController::class, 'store'])->name('perusahaan.store');
    Route::get('/perusahaan/{id}/edit',  [PerusahaanController::class, 'edit'])->name('perusahaan.edit');
    Route::put('/perusahaan/{id}',       [PerusahaanController::class, 'update'])->name('perusahaan.update');
    Route::delete('/perusahaan/{id}',    [PerusahaanController::class, 'destroy'])->name('perusahaan.destroy');
    Route::get('/perusahaan/{id}/detail',[PerusahaanController::class, 'detail'])->where('id', '[0-9]+')->name('perusahaan.detail');
});
