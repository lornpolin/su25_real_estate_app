<?php

use App\Http\Controllers\frontend\FHomeController;
use Illuminate\Support\Facades\Route;

#home
Route::controller(FHomeController::class)->group(function () {
    Route::get('/', 'index')->name('home.index');
});
