<?php

use Illuminate\Support\Facades\Route;
use Modules\Doctor\Http\Controllers\Admin\DoctorController;

Route::prefix('admin')
    ->middleware(['auth'])
    ->name('admin.')
    ->group(function () {
        Route::resource('doctors', DoctorController::class)->except(['show']);
    });
