<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
// ------------------------------------------------------------------------
use App\Http\Controllers\HomeController;
use App\Http\Controllers\FileStorageController;
use App\Http\Controllers\KecamatanHomeController;

// ------------------------------------------------------------------------



/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/


Route::get('/d/{file}', [FileStorageController::class, 'download'])->name('gview');
Route::get('/checkin', [HomeController::class, 'checkin'])->name('checkin');


Route::middleware(['auth'])->group(function () {
    Route::get('/', [HomeController::class, 'index'])->name('url');
    Route::get('/home', [HomeController::class, 'index'])->name('home');

    Route::get('/viewer', [HomeController::class, 'viewer'])->name('viewer');

    Route::get('/view/{file}', [FileStorageController::class, 'view'])->name('view');
    Route::get('/download/{file}', [FileStorageController::class, 'rekom'])->name('rekom');
    Route::get('/lampiran/{uuid}', [FileStorageController::class, 'file'])->name('file.lampiran');

    Route::get('/download/rekomendasi/{uuid}', [FileStorageController::class, 'pdf_rekomendasi'])->name('file.rekom.download');
    Route::get('/download/get/{uuid}', [FileStorageController::class, 'get_download'])->name('file.rekom.get.download');
});

Route::get('/rekomendasi/{file}', [FileStorageController::class, 'surat_rekomendasi'])->name('file.rekom');
Route::get('/checklist/{file}', [FileStorageController::class, 'checklist'])->name('file.checklist');


Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard/api/chart1', [KecamatanHomeController::class, 'uang'])->name('kecamatan.dashboard.uang');
    Route::get('/dashboard/api/chart2', [KecamatanHomeController::class, 'sd'])->name('kecamatan.dashboard.sd');
    Route::get('/dashboard/api/chart3', [KecamatanHomeController::class, 'index_3'])->name('kecamatan.dashboard.chart3');
    Route::get('/dashboard/api/chart4', [KecamatanHomeController::class, 'index_4'])->name('kecamatan.dashboard.chart4');
});
require __DIR__.'/auth.php';
require __DIR__.'/desa.php';
require __DIR__.'/kecamatan.php';
require __DIR__.'/camat.php';
require __DIR__.'/js.php';
