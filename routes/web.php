<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Public\HomeController;
use App\Http\Controllers\Public\NewsController;
use App\Http\Controllers\Public\StatistikController;
use App\Http\Controllers\Public\RegistrationController;
use App\Http\Controllers\Staff\DashboardController;
use App\Http\Controllers\Staff\FileController;
use App\Http\Controllers\Staff\SpmController;
use App\Http\Controllers\Staff\StaffNewsController;
use App\Http\Controllers\Staff\PatientCountController;

// ============================================================
// PUBLIC ROUTES
// ============================================================
Route::get('/',                [HomeController::class,         'index'])->name('home');
Route::get('/layanan',         [HomeController::class,         'layanan'])->name('layanan');
Route::get('/berita',          [NewsController::class,         'index'])->name('news.index');
Route::get('/berita/{slug}',   [NewsController::class,         'show'])->name('news.show');
Route::get('/statistik',       [StatistikController::class,    'index'])->name('statistik');
Route::get('/daftar-online',   [RegistrationController::class, 'create'])->name('registration.create');
Route::post('/daftar-online',  [RegistrationController::class, 'store'])->name('registration.store');
Route::get('/daftar-online/sukses', [RegistrationController::class, 'success'])->name('registration.success');

// AUTH (Laravel Breeze)
require __DIR__.'/auth.php';

// ============================================================
// STAFF PORTAL — requires login
// ============================================================
Route::prefix('staff')->name('staff.')->middleware(['auth'])->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // SPM
    Route::get('/spm',         [SpmController::class, 'index'])->name('spm.index');
    Route::get('/spm/input',   [SpmController::class, 'create'])->name('spm.create');
    Route::post('/spm/input',  [SpmController::class, 'store'])->name('spm.store');

    // Files
    Route::get('/files',                    [FileController::class, 'index'])->name('files.index');
    Route::get('/files/folder/{folder?}',   [FileController::class, 'folder'])->name('files.folder');
    Route::post('/files/folder',            [FileController::class, 'createFolder'])->name('files.folder.create');
    Route::post('/files/upload',            [FileController::class, 'upload'])->name('files.upload');
    Route::get('/files/download/{file}',    [FileController::class, 'download'])->name('files.download');
    Route::delete('/files/{file}',          [FileController::class, 'destroy'])->name('files.destroy');

    // Patient count
    Route::get('/kunjungan',   [PatientCountController::class, 'index'])->name('kunjungan.index');
    Route::post('/kunjungan',  [PatientCountController::class, 'store'])->name('kunjungan.store');

    // News — admin & promkes only
    Route::middleware(['role:admin|promkes'])->group(function () {
        Route::get('/berita',              [StaffNewsController::class, 'index'])->name('news.index');
        Route::get('/berita/tambah',       [StaffNewsController::class, 'create'])->name('news.create');
        Route::post('/berita/tambah',      [StaffNewsController::class, 'store'])->name('news.store');
        Route::get('/berita/{news}/edit',  [StaffNewsController::class, 'edit'])->name('news.edit');
        Route::put('/berita/{news}',       [StaffNewsController::class, 'update'])->name('news.update');
        Route::delete('/berita/{news}',    [StaffNewsController::class, 'destroy'])->name('news.destroy');
    });
});
