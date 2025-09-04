<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Modules\Transport\App\Http\Controllers\TransportController;
use Modules\Transport\App\Http\Controllers\TransportRouteController;
use Modules\Transport\App\Http\Controllers\TransportStudentController;
use Modules\Transport\App\Http\Controllers\VehiclesController;
use Modules\Transport\App\Http\Controllers\VehicleSupervisorController;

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
    Route::get('transport', fn (Request $request) => $request->user())->name('transport');




    Route::controller(TransportRouteController::class)->group(function ($route) {
        $route->get('all-routes','allRoutes');
        $route->post('add-route','createRoute');
        $route->put('update-route/{id}','updateRoute');
        $route->get('show-route-details/{id}','showRoute');
        $route->get('activation-route/{id}','deactivate');
        $route->get('get-by-activation-status/{status}','getRoutesByStatus');
    });



    Route::controller(TransportController::class)->group(function ($route) {
        $route->get('transport-home','getDashboardData');

    });


    Route::controller(VehiclesController::class)->group(function ($route) {
        $route->get('all-vehicles','allVehcils');
        $route->post('add-vehicle','CreateVehicle');
        $route->post('update-vehicle/{id}','updateVehicle');
        $route->get('get-vehicle-details/{id}','showTheVehicle');
        $route->get('toggle-active/{id}','toggleActive');
        $route->get('get-vehicles-by-status/{status}','getVehiclesByStatus');
        $route->post('vehicles/by-route-status','getVehiclesForRouteByStatus');

    });



        Route::controller(VehicleSupervisorController::class)->group(function ($route) {
        $route->get('all-vehicle-supervisor','allVehicleSupervisor');
        $route->post('add-vehicle-supervisor','createVehicleSupervisor');
        $route->post('update-vehicle-supervisor/{id}','updateVehicleSupervisor');
        $route->get('show-the-employee-by-vehicle/{vehicleId}','showTheEmployeeByVehicle');
        $route->get('show-the-vehicle-by-employee','showTheVehicleByEmployee');
        $route->post('transfer-supervisor','transferSupervisor');
    });


        Route::controller(TransportStudentController::class)->group(function ($route) {
        $route->get('All-trans-student','AllTransStudent');
        $route->get('get-students-by-vehicle/{vehicleId}','getStudentsByVehicle');
        $route->get('get-vehicle-details-with-students/{vehicleId}','getVehicleDetailsWithStudents');
        $route->get('get-vehicle-by-student/{studentId}','getVehicleByStudent');
        $route->post('transfer-student', 'transferStudent');
        $route->get('students-under-current-supervisor', 'getStudentsUnderMySupervision');

    });



});