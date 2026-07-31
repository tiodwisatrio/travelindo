<?php

use Illuminate\Support\Facades\Route;
use Modules\Destination\Http\Controllers\Admin\DestinationController;
use Modules\Destination\Http\Controllers\Frontend\DestinationController as FrontendDestinationController;

Route::prefix('admin')
    ->middleware(['auth'])
    ->name('admin.')
    ->group(function () {
        Route::resource('destinations', DestinationController::class)->except(['show']);
    });

Route::get('destinations', [FrontendDestinationController::class, 'index'])->name('destinations.index');
Route::get('destinations/{destination}', [FrontendDestinationController::class, 'show'])->name('destinations.show');
