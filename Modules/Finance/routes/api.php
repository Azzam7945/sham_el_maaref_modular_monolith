<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Modules\Finance\App\Http\Controllers\InstallmentController;
use Modules\Finance\App\Http\Controllers\InstallmentPlanController;
use Modules\Finance\App\Http\Controllers\ExcelController;
use Modules\Finance\App\Http\Controllers\FinanceController;
use Modules\Finance\App\Http\Controllers\PurchaseInvoiceController;
use Modules\Finance\App\Http\Controllers\StudentInvoiceController;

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
    Route::get('finance', fn(Request $request) => $request->user())->name('finance');


    Route::controller(InstallmentPlanController::class)->group(function ($route) {

        $route->get('installment-plans', 'index');

        // $route->middleware('check.permission:create installment plan')->group(function ($route) {
            $route->post('create-plan', 'store');
            $route->put('update-plan/{id}', 'update');
            $route->delete('delete-plan/{id}', 'destroy');
            $route->get('installment-plan/{id}', 'show');
        // });
    });


    Route::controller(FinanceController::class)->group(function ($route) {

        $route->get('accountant-home', 'getAccountantHome');

    });

    Route::controller(InstallmentController::class)->group(function ($route) {
        // $route->middleware('check.permission:create installments')->group(function ($route) {

            $route->post('create-installment/{planId}', 'store');
            $route->put('update-installment/{id}', 'update');
            $route->delete('delete-installment/{id}', 'destroy');
            $route->get('get-installments/{planId}', 'indexByPlan');
            $route->get('installment-plans/{installmentId}', 'show');
        // });
    });

    Route::controller(StudentInvoiceController::class)->group(function ($route) {

        // $route->middleware('check.permission:view student invoices')->group(function ($route) {

            $route->get('installments-by-year/{id?}', 'getStudentInvoices');
        // });
        // $route->middleware('check.permission:view initial invoice')->group(function ($route) {
            $route->get('initial-invoice/{registrationId}', 'getInitialInvoice');
            $route->post('pay-invoice/{registrationId}', 'payInitialInvoice');
            $route->post('pay-student-invoices/{invoiceId}', 'payInvoice');
        // });
    });



    Route::controller(PurchaseInvoiceController::class)->group(function ($route) {
        // $route->middleware('check.permission:create purchase invoices')->group(function ($route) {
            $route->post('purchase-invoices', 'store');
        // });

        // $route->middleware('check.permission:review purchase invoices')->group(function ($route) {
            $route->post('purchase-invoices/{id}', 'review');
        // });

        // $route->middleware('check.permission:view purchase invoices')->group(function ($route) {
            $route->get('all-purchaseinvoices', 'index');
            $route->get('purchaseinvoice-details/{id}', 'show');
            $route->get('all-Suppliers', 'getAllSuppliers');
            $route->get('find-by-number', 'findByInvoiceNumber');
            $route->get('items-by-invoice/{id}', 'showItemsInvoice');
        // });
    });


    Route::controller(ExcelController::class)->group(function ($route) {
        $route->get('/export-table', 'exportTableToExcel');
        $route->get('export-student-invoices', 'exportStudentInvoices');
        $route->get('export-purchase-invoices', 'exportPurchaseInvoices');

    });
});
