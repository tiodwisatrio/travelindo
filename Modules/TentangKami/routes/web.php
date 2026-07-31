<?php

use Illuminate\Support\Facades\Route;
use Modules\TentangKami\Http\Controllers\Admin\TentangKamiController;
use Modules\TentangKami\Http\Controllers\Frontend\TentangKamiController as FrontendTentangKamiController;

Route::prefix('admin')
    ->middleware(['auth'])
    ->name('admin.')
    ->group(function () {
        Route::resource('tentang-kamis', TentangKamiController::class)->except(['show']);
    });

Route::get('tentang-kami', [FrontendTentangKamiController::class, 'index'])->name('tentang-kami');
