<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\Admin\CarouselController;
use App\Http\Controllers\Admin\LinktreeController;
use App\Http\Controllers\Admin\PopupController;

Route::get('/', [HomeController::class, 'index'])->name('home');

require __DIR__.'/auth.php';

Route::middleware(['auth'])->prefix('dashboard')->name('dashboard.')->group(function () {
    Route::get('/', function() {
        return view('dashboard.index');
    })->name('index');
    Route::resource('carousels', CarouselController::class);
    Route::resource('linktrees', LinktreeController::class);
    Route::resource('popups', PopupController::class);
});

