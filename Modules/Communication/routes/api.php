<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Modules\Communication\App\Http\Controllers\Ads\AdController;
use Modules\Communication\App\Http\Controllers\Appointments\AppointmentController;
use Modules\Communication\App\Http\Controllers\Appointments\AppointmentReservationController;
use Modules\Communication\App\Http\Controllers\Notification\NotificationController;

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
    Route::get('communication', fn(Request $request) => $request->user())->name('communication');


    Route::controller(AppointmentController::class)->group(function ($route) {

        $route->get('appointments-index', 'index');
        $route->get('appointments-available', 'getAvailableAppointments');
        $route->post('request-appointment', 'requestAppointment');
        $route->post('appointment-requests/{id}', 'review');
        $route->get('all-request', 'allRequest');
        $route->get('appointment-request-details/{id}', 'requestDetails');
        $route->get('appointment-details/{appointmentId}', 'show');


        // $route->middleware('check.permission:manage appointments')->group(function ($route) {
            $route->post('appointments-store', 'store');
            $route->put('appointments-update/{appointmentId}', 'update');
            $route->delete('appointments-destroy/{id}', 'destroy');
        // });
    });

    Route::controller(AppointmentReservationController::class)->group(function ($route) {
        $route->post('reserve-appointment', 'reserve');
        $route->post('respond-appointment', 'respond');
        $route->post('cancel-appointment/{appointment}', 'cancel');
        $route->get('my-reservations', 'myReservations');
        $route->get('pending-reservations', 'pendingReservations');
        $route->get('reservations-details/{reservationId}', 'show');
        $route->get('employee-reservations', 'employeeReservations');
    });


    Route::controller(AdController::class)->group(function ($route) {
        $route->post('ad-store', 'store');
        $route->post('ad-update/{id}', 'update');
        $route->delete('ad-destroy/{id}', 'destroy');
        $route->get('all-ads', 'index');
        $route->get('ad-details/{id}', 'show');
        $route->get('ads-filter', 'filterByMonthYear');
        $route->get('ads-search', 'search');
    });

    Route::controller(NotificationController::class)->group(function ($route) {

        $route->get('get-notifications', 'getNotifications');
    });
});
