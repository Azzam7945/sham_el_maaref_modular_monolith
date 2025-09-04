<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Modules\Examinations\App\Http\Controllers\CertificateController;
use Modules\Examinations\App\Http\Controllers\StudentMarkController;
use Modules\Examinations\App\Http\Controllers\StudentStatusController;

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

Route::middleware(['auth:sanctum'])->prefix('v1')->name('api.')->group(function () {
    Route::get('examinations', fn (Request $request) => $request->user())->name('examinations');
});


Route::group(['middleware' => ['auth:sanctum,secret', 'active']], function () {

    Route::controller(StudentMarkController::class)->group(function ($route) {

        // $route->middleware('check.permission:create schedules')->group(function ($route) {
            $route->post('add-mark', 'store');
            $route->delete('delete-mark/{id}', 'destroy');
            $route->put('update-mark/{id}', 'update');
            $route->get('mark-types', 'index');


        // });

    });

    Route::get('generate-certificate', [CertificateController::class, 'generateCertificate']);


    Route::controller(StudentStatusController::class)->group(function ($route) {

        // $route->middleware('check.permission:create schedules')->group(function ($route) {
            $route->get('student-evaluate', 'evaluate');

        // });

    });

});
