<?php

use Illuminate\Support\Facades\Route;
use Modules\Header\Http\Controllers\Admin\HeaderController;

Route::prefix('admin')
    ->middleware(['auth'])
    ->name('admin.')
    ->group(function () {
        Route::resource('headers', HeaderController::class)->except(['show']);
    });
