<?php

use Illuminate\Support\Facades\Route;
use Modules\Core\App\Http\Controllers\CoreController;
use Modules\Core\App\Http\Controllers\DailyQrCodeController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::group([], function () {
    Route::resource('core', CoreController::class)->names('core');

    Route::controller(DailyQrCodeController::class)->group(function () {
        Route::get('download-pdf', 'downloadPdf')->name('download.pdf');
    });

});
