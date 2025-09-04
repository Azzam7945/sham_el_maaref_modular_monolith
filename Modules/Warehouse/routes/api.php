<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Modules\Warehouse\App\Http\Controllers\DestructionController;
use Modules\Warehouse\App\Http\Controllers\IssueRequestController;
use Modules\Warehouse\App\Http\Controllers\ItemController;
use Modules\Warehouse\App\Http\Controllers\ItemDistributionController;
use Modules\Warehouse\App\Http\Controllers\PurchaseRequestController;
use Modules\Warehouse\App\Http\Controllers\ReturnsController;
use Modules\Warehouse\App\Http\Controllers\StorageLocationController;
use Modules\Warehouse\App\Http\Controllers\StorageRoomController;
use Modules\Warehouse\App\Http\Controllers\StorageShelfController;
use Modules\Warehouse\App\Http\Controllers\VariantOptionController;
use Modules\Warehouse\App\Http\Controllers\WarehouseController;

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
    Route::get('warehouse', fn(Request $request) => $request->user())->name('warehouse');

    Route::controller(PurchaseRequestController::class)->group(function ($route) {
        // $route->middleware('check.permission:request to purchase')->group(function ($route) {
            $route->post('purchase-request', 'store');
        // });
        // $route->middleware('check.permission:view purchase request')->group(function ($route) {
            $route->get('purchase-requests', 'index');
            $route->get('request-details/{id}','show');
        // });

        // $route->middleware('check.permission:review purchase request')->group(function ($route) {

            $route->post('purchase-request/{id}', 'review');
        // });
    });

    Route::controller(ItemController::class)->group(function ($route) {

        // $route->middleware('check.permission:crud items')->group(function ($route) {

            $route->get('all-items', 'index');
            $route->post('add-items', 'store');
            $route->post('update-item/{id}', 'update');
            $route->delete('delete-item/{id}', 'destroy');
            $route->get('show-item/{id}', 'show');
            $route->get('by-category/{categoryId}', 'getItemsByCategory');
            $route->get('storage-allocations/{item}', 'getStorageAllocations');
            $route->get('item-transactions/{item}', 'itemTransactions');


        // });
    });

    Route::controller(VariantOptionController::class)->group(function ($route) {

        // $route->middleware('check.permission:crud items')->group(function ($route) {

            $route->post('add-variantion', 'store');
            $route->post('update-variations/{id}', 'update');
            $route->delete('delete-variations/{id}', 'destroy');
            $route->post('add-options/{id}', 'storeOption');
            $route->post('update-option/{id}', 'updateOption');
            $route->delete('delete-option/{id}', 'deleteOption');
            $route->get('item-variations/{id}', 'showVariations');
            $route->get('variation-options/{id}', 'getVariationOptions');


        // });
    });


        Route::controller(StorageRoomController::class)->group(function ($route) {
            // $route->middleware('check.permission:crud storage locations')->group(function ($route) {
            $route->post('add-rooms', 'store');
            $route->post('update-room/{room}', 'update');
            $route->delete('delete-room/{room}', 'destroy');
            $route->get('show-room/{id}', 'show');
            $route->get('all-room', 'index');
        // });
    });

        Route::controller(StorageShelfController::class)->group(function ($route) {
            // $route->middleware('check.permission:crud storage locations')->group(function ($route) {
            $route->post('add-shelf/{id}', 'store');
            $route->post('update-shelf/{shelf}', 'update');
            $route->delete('delete-shelf/{shelf}', 'destroy');
            $route->get('show-shelf/{id}', 'show');
            $route->get('by-room/{room}', 'getAllByRoom');
        // });
    });

        Route::controller(StorageLocationController::class)->group(function ($route) {
            // $route->middleware('check.permission:crud storage locations')->group(function ($route) {
            $route->post('add-location/{shelf}', 'store');
            $route->post('update-location/{id}', 'update');
            $route->delete('delete-location/{id}', 'destroy');
            $route->get('show-location/{id}', 'show');
            $route->get('locations-byshelf/{id}', 'index');
        // });
    });

    Route::controller(ItemDistributionController::class)->group(function ($route) {
        // $route->middleware('check.permission:crud storage locations')->group(function ($route) {
        $route->post('distribute-item/{item}', 'distributeItem');
       $route->get('get-unallocated-items','getUnallocatedItems');
    // });
});

Route::controller(ReturnsController::class)->group(function ($route) {
    // $route->middleware('check.permission:return items')->group(function ($route) {

    $route->post('returns', 'store');
    $route->post('returns-distribute/{id}', 'distribute');

    $route->get('all-returns', 'allReturns');
    $route->get('return-details/{id}', 'show');



// });
});

Route::controller(IssueRequestController::class)->group(function ($route) {


    $route->post('issue-request','store');

    // $route->middleware('check.permission:isuue items')->group(function ($route) {

    $route->post('issue-request-review/{issueRequest}','review');
    $route->post('issue-items/{issueRequest}','issue');
    $route->post('manual-issue','ManualIssue');
    $route->get('received-by','getIssuesReceivedBy');
    $route->get('all-requests','getIssueRequests');
    $route->get('issue-request-details/{id}','showIssueRequest');
    $route->get('all-issued','allIssued');
    $route->get('get-issued/{id}','showIssued');
    $route->post('issue-item/{issueItem}','issueSingleItemManually');


// });

});


Route::controller(DestructionController::class)->group(function ($route) {

    // $route->middleware('check.permission:create destruction request')->group(function ($route) {

    $route->post('destruction-request','store');

// });

    // $route->middleware('check.permission:approve destruction request')->group(function ($route) {

    $route->post('destruction-request-approve/{destructionRequest}','approve');
    $route->get('show-destruction-request/{destructionRequest}','show');
    $route->get('all-destruction-request','getDestructionRequests');


// });

});


Route::controller(WarehouseController::class)->group(function ($route) {


    $route->get('warehouse-home','homeStats');
    $route->get('category-stats/{id}','getItemStatsByCategory');


});
});
