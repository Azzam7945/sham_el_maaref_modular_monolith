<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Modules\Authentication\App\Http\Controllers\AuthenticationController;
use Modules\Authentication\App\Http\Controllers\ProfileController;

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
    Route::get('authentication', fn (Request $request) => $request->user())->name('authentication');
});


Route::controller(AuthenticationController::class)->group(function ($route) {
    $route->post('register', 'register');
    $route->post('login', 'login');
    $route->get('send-code','sendCode');
    $route->patch('verify', 'verifyAccount');
    $route->patch('verify-reset', 'verifyReset');
    $route->patch('reset-password', 'resetPassword');
});






Route::group(['middleware' => ['auth:sanctum,secret','active']], function () {
    Route::controller(AuthenticationController::class)->group(function ($route){
        $route->post('logout','logout');

    });

    Route::controller(ProfileController::class)->group(function ($route){
        $route->get('get-profile','show');
        $route->put('update-profile','update');
        $route->put('password-update','updatePassword');


    });






});

