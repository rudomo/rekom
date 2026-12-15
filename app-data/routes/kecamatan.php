<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\KecamatanHomeController;
use App\Http\Controllers\KecamatanUserManagementController;
use App\Http\Controllers\KecamatanUserDesaManagementController;
use App\Http\Controllers\KecamatanTemplateController;
use App\Http\Controllers\KecamatanMasterController;
use App\Http\Controllers\KecamatanProfileController;
use App\Http\Controllers\KecamatanDaftarDesaController;
use App\Http\Controllers\KecamatanJabatanController;
use App\Http\Controllers\KecamatanSumberDanaController;
use App\Http\Controllers\KecamatanOperatorController;
use App\Http\Controllers\KecamatanRekomController;
use App\Http\Controllers\KecamatanCetakController;
use App\Http\Controllers\KecamatanChecklistController;
//
use App\Http\Controllers\KecamatanArsipController;

Route::middleware(['auth','role.kecamatan'])->group(function () {
    Route::get('/kecamatan', [KecamatanHomeController::class, 'index'])->name('kecamatan.dashboard');

    // checklist
    Route::get('/kecamatan/checklist/{uuid}', [KecamatanChecklistController::class, 'read'])->name('kecamatan.chk.read');
    Route::post('/kecamatan/checklist/save', [KecamatanChecklistController::class, 'save'])->name('kecamatan.chk.save');
    Route::get('/kecamatan/checklist/{uuid}/reset', [KecamatanChecklistController::class, 'reset'])->name('kecamatan.chk.reset');

    // checklist
    // ---------------------------------
    Route::get('/kecamatan/pengajuan', [KecamatanRekomController::class, 'index'])->name('kecamatan.rekom');
    Route::get('/kecamatan/pengajuan/api', [KecamatanRekomController::class, 'show'])->name('kecamatan.show');
    Route::get('/kecamatan/pengajuan/{id}/edit', [KecamatanRekomController::class, 'check'])->name('kecamatan.check');

    Route::post('/kecamatan/pengajuan/done', [KecamatanRekomController::class, 'setuju'])->name('kecamatan.rekom.setuju');
    Route::post('/kecamatan/pengajuan/reject', [KecamatanRekomController::class, 'denied'])->name('kecamatan.rekom.tolak');
    Route::post('/kecamatan/pengajuan/action', [KecamatanRekomController::class, 'action'])->name('kecamatan.rekom.aksi');
    Route::post('/kecamatan/pengajuan/reset', [KecamatanRekomController::class, 'reset'])->name('kecamatan.rekom.reset');
    Route::post('/kecamatan/pengajuan/selesai', [KecamatanRekomController::class, 'selesai'])->name('kecamatan.rekom.selesai');

    Route::get('/kecamatan/pengajuan/desa/{uuid}', [KecamatanRekomController::class, 'desa'])->name('kecamatan.rekom.desa');
    Route::get('/kecamatan/pengajuan/desa/{uuid}/api', [KecamatanRekomController::class, 'show2'])->name('kecamatan.show.desa');

    Route::post('/kecamatan/terima/', [KecamatanRekomController::class, 'terima'])->name('kecamatan.lampiran.terima');
    Route::post('/kecamatan/tolak/', [KecamatanRekomController::class, 'tolak'])->name('kecamatan.lampiran.tolak');
    Route::post('/kecamatan/reset/', [KecamatanRekomController::class, 'l_reset'])->name('kecamatan.lampiran.reset');

    Route::post('/kecamatan/upload/', [KecamatanRekomController::class, 'upload'])->name('kecamatan.rekom.upload');
    Route::get('/kecamatan/download/{uuid}', [KecamatanRekomController::class, 'download'])->name('kecamatan.rekom.download');

    Route::post('/kecamatan/cetak/ttd', [KecamatanCetakController::class, 'ttd'])->name('kecamatan.rekom.print.ttd');
    Route::get('/kecamatan/cetak/tte/{uuid}', [KecamatanCetakController::class, 'tte'])->name('kecamatan.rekom.print.tte');

    Route::post('/kecamatan/cetak/checklist', [KecamatanCetakController::class, 'checklist'])->name('kecamatan.rekom.checklist');

    Route::get('/kecamatan/verifikator/{id}', [KecamatanCetakController::class, 'ver'])->name('kecamatan.ver');
    //
    Route::get('/kecamatan/test/{uuid}', [KecamatanRekomController::class, 'test'])->name('kecamatan.test');
    Route::post('/kecamatan/chk', [KecamatanRekomController::class, 'checklist'])->name('kecamatan.checklist');
    //
    Route::get('/kecamatan/arsip/{tahun}', [KecamatanArsipController::class, 'all'])->name('kecamatan.arsip');
    Route::get('/kecamatan/arsip/{tahun}/api', [KecamatanArsipController::class, 'api'])->name('kecamatan.arsip.api');

    Route::get('/kecamatan/arsip/{tahun}/{uuid}', [KecamatanArsipController::class, 'desa'])->name('kecamatan.arsip.desa');
    Route::get('/kecamatan/arsip/{tahun}/{uuid}/api', [KecamatanArsipController::class, 'api2'])->name('kecamatan.arsip.api2');
});

Route::middleware(['auth','role.adminkecamatan'])->group(function () {
    Route::get('/kecamatan/desa', [KecamatanDaftarDesaController::class, 'index'])->name('kecamatan.desa');
    Route::get('/kecamatan/desa/api', [KecamatanDaftarDesaController::class, 'show'])->name('kecamatan.desa.api');
    Route::post('/kecamatan/desa/create/api', [KecamatanDaftarDesaController::class, 'create'])->name('kecamatan.desa.create.action');
    Route::post('/kecamatan/desa/update/api', [KecamatanDaftarDesaController::class, 'update'])->name('kecamatan.desa.update.action');
    Route::post('/kecamatan/desa/delete/api', [KecamatanDaftarDesaController::class, 'delete'])->name('kecamatan.desa.delete.action');

    Route::get('/kecamatan/jabatan/{tipe}', [KecamatanJabatanController::class, 'jabatan'])->name('kecamatan.desa.jabatan');
    Route::get('/kecamatan/jabatan/{tipe}/api', [KecamatanJabatanController::class, 'show'])->name('kecamatan.desa.jabatan.get');
    Route::post('/kecamatan/jabatan/create/api', [KecamatanJabatanController::class, 'create'])->name('kecamatan.jabatan.create.action');
    Route::post('/kecamatan/jabatan/update/api', [KecamatanJabatanController::class, 'update'])->name('kecamatan.jabatan.update.action');
    Route::post('/kecamatan/jabatan/delete/api', [KecamatanJabatanController::class, 'delete'])->name('kecamatan.jabatan.delete.action');

    Route::get('/kecamatan/user', [KecamatanUserManagementController::class, 'index'])->name('kecamatan.user');
    Route::get('/kecamatan/user/api', [KecamatanUserManagementController::class, 'showApi'])->name('kecamatan.user.api');
    Route::post('/kecamatan/user/create/api', [KecamatanUserManagementController::class, 'createApi'])->name('kecamatan.user.create.api');
    Route::post('/kecamatan/user/update/api', [KecamatanUserManagementController::class, 'updateApi'])->name('kecamatan.user.update.api');
    Route::post('/kecamatan/user/password/api', [KecamatanUserManagementController::class, 'passwordApi'])->name('kecamatan.user.password.api');
    Route::post('/kecamatan/user/delete/api', [KecamatanUserManagementController::class, 'deleteApi'])->name('kecamatan.user.delete.api');

    Route::get('/kecamatan/user/desa', [KecamatanUserDesaManagementController::class, 'index'])->name('kecamatan.user.desa');
    Route::get('/kecamatan/user/desa/api', [KecamatanUserDesaManagementController::class, 'showApi'])->name('kecamatan.user.desa.api');
    Route::post('/kecamatan/user/desa/create/api', [KecamatanUserDesaManagementController::class, 'createApi'])->name('kecamatan.user.desa.create.api');
    Route::post('/kecamatan/user/desa/update/api', [KecamatanUserDesaManagementController::class, 'updateApi'])->name('kecamatan.user.desa.update.api');
    Route::post('/kecamatan/user/desa/password/api', [KecamatanUserDesaManagementController::class, 'passwordApi'])->name('kecamatan.user.desa.password.api');
    Route::post('/kecamatan/user/desa/delete/api', [KecamatanUserDesaManagementController::class, 'deleteApi'])->name('kecamatan.user.desa.delete.api');

    Route::get('/kecamatan/profile', [KecamatanProfileController::class, 'index'])->name('kecamatan.profile');
    Route::get('/kecamatan/profile/api', [KecamatanProfileController::class, 'show'])->name('kecamatan.profile.show');
    Route::post('/kecamatan/profile/update', [KecamatanProfileController::class, 'update'])->name('kecamatan.profile.update');

    Route::get('/kecamatan/dana', [KecamatanSumberDanaController::class, 'index'])->name('kecamatan.dana');
    Route::get('/kecamatan/dana/api', [KecamatanSumberDanaController::class, 'show'])->name('kecamatan.dana.show');
    Route::post('/kecamatan/dana/create/api', [KecamatanSumberDanaController::class, 'create'])->name('kecamatan.dana.create');
    Route::post('/kecamatan/dana/update/api', [KecamatanSumberDanaController::class, 'update'])->name('kecamatan.dana.update');
    Route::post('/kecamatan/dana/delete/api', [KecamatanSumberDanaController::class, 'delete'])->name('kecamatan.dana.delete');

    Route::get('/kecamatan/master', [KecamatanMasterController::class, 'index'])->name('kecamatan.master');
    Route::get('/kecamatan/master/api', [KecamatanMasterController::class, 'show'])->name('kecamatan.master.show');
    Route::post('/kecamatan/master/create/api', [KecamatanMasterController::class, 'create'])->name('kecamatan.master.create');
    Route::post('/kecamatan/master/update/api', [KecamatanMasterController::class, 'update'])->name('kecamatan.master.update');
    Route::post('/kecamatan/master/delete/api', [KecamatanMasterController::class, 'delete'])->name('kecamatan.master.delete');

    Route::get('/kecamatan/template', [KecamatanTemplateController::class, 'index'])->name('kecamatan.template');
    Route::get('/kecamatan/template/api', [KecamatanTemplateController::class, 'show'])->name('kecamatan.template.show');
    Route::post('/kecamatan/template/create/api', [KecamatanTemplateController::class, 'create'])->name('kecamatan.template.create');
    Route::post('/kecamatan/template/update/api', [KecamatanTemplateController::class, 'update'])->name('kecamatan.template.update');
    Route::post('/kecamatan/template/delete/api', [KecamatanTemplateController::class, 'delete'])->name('kecamatan.template.delete');

    Route::resource('kecamatanOperator', KecamatanOperatorController::class)->only([
        'index', 'show', 'store', 'destroy'
    ]);

    Route::get('/kecamatan/masterchecklist', [KecamatanMasterController::class, 'masterchecklist'])->name('kecamatan.masterchecklist');
    Route::get('/kecamatan/masterchecklist/show', [KecamatanMasterController::class, 'mscshow'])->name('kecamatan.mscshow');
    Route::post('/kecamatan/masterchecklist/create', [KecamatanMasterController::class, 'msccreate'])->name('kecamatan.msccreate');
    Route::post('/kecamatan/masterchecklist/update', [KecamatanMasterController::class, 'mscupdate'])->name('kecamatan.mscupdate');
    Route::post('/kecamatan/masterchecklist/delete', [KecamatanMasterController::class, 'mscdelete'])->name('kecamatan.mscdelete');
});
