<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CamatRekomController;
use App\Http\Controllers\CamatHomeController;

// use App\Http\Controllers\KecamatanHomeController;

Route::middleware(['auth','role.camat'])->group(function () {
    Route::get('/camat', [CamatHomeController::class, 'index'])->name('camat.dashboard');
    Route::get('/camat/rekom/{for}/{uuid}', [CamatRekomController::class, 'index'])->name('camat.rekom');

    Route::get('/camat/rekom/{for}/{uuid}/api', [CamatRekomController::class, 'show'])->name('camat.show');


});
