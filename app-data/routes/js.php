<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\JSController;
use Illuminate\Support\Str;

Route::middleware(['auth'])->group(function () {
    Route::get('/script/v-'.env('APP_VER').'-{file}', [JSController::class, 'index'])->name('js');
    Route::get('/images/avatars/{file}', [JSController::class, 'avatar'])->name('avatar');

});
