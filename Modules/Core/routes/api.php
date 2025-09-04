<?php

use Modules\Core\App\Http\Controllers\DailyQrCodeController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Modules\Core\App\Http\Controllers\CategoryController;
use Modules\Core\App\Http\Controllers\CoreController;

/*
    |--------------------------------------------------------------------------
    | API Routes
    |--------------------------------------------------------------------------
    |
    | Here is where you can register API routes for your application. These
    | routes are loaded by the RouteServiceProvider within a group which
    | is assigned the "api" middleware group. Enjoy building your API!
    |
*/
Route::middleware(['auth:sanctum'])->name('api.')->group(function () {
    Route::get('core', fn (Request $request) => $request->user())->name('core');


    Route::controller(CategoryController::class)->group(function ($route) {
        // $route->middleware('check.permission:crud categories')->group(function ($route) {

        $route->get('all-category','allCategory');
        $route->post('add-category','addCategory');
        $route->patch('update-cat/{category}', 'updateCat');
        $route->get('get-catById/{id}','getCatById');
        $route->delete('delete-cat/{category}','deleteCat');

    // });
    // $route->middleware('check.permission:view categories')->group(function ($route) {

    $route->get('all-category','allCategory');
// });



    Route::controller(DailyQrCodeController::class)->group(function ($route) {

        $route->get('download-pdf','downloadPdf');
    });


    Route::controller(CoreController::class)->group(function ($route) {

        $route->get('admin-home','getAdminDashboard');
    });






    });
});
