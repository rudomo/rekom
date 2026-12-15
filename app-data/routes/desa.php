<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DesaHomeController;
use App\Http\Controllers\DesaUserManagementController;
use App\Http\Controllers\DesaPengajuanController;
use App\Http\Controllers\DesaLampiranController;
use App\Http\Controllers\DesaProfileController;
use App\Http\Controllers\DesaCetakController;
use App\Http\Controllers\DesaArsipController;

Route::middleware(['auth','role.desa'])->group(function () {
    Route::get('/desa', [DesaHomeController::class, 'index'])->name('desa.dashboard');

    Route::post('/desa/pengajuan/delete', [DesaPengajuanController::class, 'delete'])->name('pengajuan.delete');
    Route::post('/desa/pengajuan/send', [DesaPengajuanController::class, 'send'])->name('pengajuan.send');
    Route::resource('desa/pengajuan', DesaPengajuanController::class)->only([
        'index', 'show', 'store', 'destroy', 'create', 'edit', 'update'
    ]);

    Route::post('/desa/lampiran/delete', [DesaLampiranController::class, 'delete'])->name('lampiran.delete');
    Route::resource('desa/lampiran', DesaLampiranController::class)->only([
        'index','show', 'store', 'edit', 'update'
    ]);

    Route::get('/dashboard/desa/api/chart1', [DesaHomeController::class, 'chart1'])->name('desa.dashboard.chart1');
    Route::get('/dashboard/desa/api/chart2', [DesaHomeController::class, 'chart2'])->name('desa.dashboard.chart2');
    Route::get('/dashboard/desa/api/chart3', [DesaHomeController::class, 'chart3'])->name('desa.dashboard.chart3');
    Route::get('/dashboard/desa/api/chart4', [DesaHomeController::class, 'chart4'])->name('desa.dashboard.chart4');

    Route::get('/desa/cetak/{uuid}', [DesaCetakController::class, 'index'])->name('desa.cetak');
    Route::get('/desa/cetak/download/{uuid}/{file}', [DesaCetakController::class, 'download'])->name('desa.cetak.download');

    Route::get('/desa/arsip/{tahun}', [DesaArsipController::class, 'index'])->name('desa.arsip');
    Route::get('/desa/arsip/{tahun}/api', [DesaArsipController::class, 'api'])->name('desa.api');
});

Route::middleware(['auth','role.admindesa'])->group(function () {
    Route::get('/desa/user', [DesaUserManagementController::class, 'index'])->name('desa.user');
    Route::post('/desa/user', [DesaUserManagementController::class, 'store'])->name('desa.user.create');
    Route::get('/desa/user/api', [DesaUserManagementController::class, 'show'])->name('desa.user.api');
    Route::post('/desa/user/update/api', [DesaUserManagementController::class, 'update'])->name('desa.user.update.action');
    Route::post('/desa/user/password/api', [DesaUserManagementController::class, 'password'])->name('desa.user.password.action');

    Route::get('/desa/profile', [DesaProfileController::class, 'index'])->name('desa.profile');
    Route::get('/desa/profile/show', [DesaProfileController::class, 'show'])->name('desa.profile.show');
    Route::post('/desa/profile/update', [DesaProfileController::class, 'update'])->name('desa.profile.update');


});
