<?php

use Illuminate\Http\Request;
use Modules\Library\App\Http\Controllers\AuthorController;
use Modules\Library\App\Http\Controllers\BookController;
use Modules\Library\App\Http\Controllers\BorrowingController;
use Modules\Library\App\Http\Controllers\CategoryController;
use Modules\Library\App\Http\Controllers\PositionController;
use Illuminate\Support\Facades\Route;
use Modules\Library\App\Http\Controllers\ChartController;
use Modules\Library\App\Http\Controllers\RatingController;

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





// Route::middleware(['auth:sanctum'])->prefix('v1')->name('api.')->group(function () {
//     Route::get('library', fn (Request $request) => $request->user())->name('library');
// });



Route::group(['middleware' => ['auth:sanctum,secret','active']], function () {

    Route::controller(AuthorController::class)->group(function ($route) {
        $route->get('all-authors','allAuthors');
        $route->post('add-author','addAuthor');
        $route->post('update-author/{id}','updateAuthor');
        $route->get('get-author/{id}','getAuthor');
        $route->delete('delete-author/{id}','deleteAuthor');
        $route->get('search','searchAuthors');

    });


    Route::controller(BookController::class)->group(function ($route) {

        $route->get('all-books','allBooks');
        $route->post('add-book','addBook');
        $route->post('update-book/{id}','updateBook');
        $route->get('get-book/{id}','getBook');
        $route->get('books-by-shelf/{id}','booksByShelf');
        $route->delete('delete-book/{id}','deleteBook');
        $route->get('book-author/{authorId}','booksByAuthor');
        $route->get('books-category/{categoryId}','booksByCategory');
        $route->get('show-borrowed-ratio/{bookId}','showBorrowedRatio');


    });



    Route::controller(BorrowingController::class)->group(function ($route) {

        $route->get('get-all-requests','getReserveRequests');
        $route->post('add-request','addReservaition');
        $route->post('confirmReceive/{id}','confirmReceive');
        $route->post('returnBook/{id}','returnBook');
        $route->get('topUsersByReservations','topUsersByReservations');
        $route->get('BorrowedBooks','getBorrowedBooks');
        $route->get('whoBorrowed/{bookId}','whoBorrowed');
        $route->get('most-borrowed','mostBorrowedBooks');
        $route->get('my-borrowings','myReservations');

    });




    Route::controller(ChartController::class)->group(function ($route) {

        $route->get('totalBooks','totalBooks');
        $route->get('totalAvailableBooks','totalAvailableBooks');
        $route->get('totalReservedBooks','totalReservedBooks');
        $route->get('returnBook/{id}','returnBook');
        $route->get('late-returns','lateReturnedBooks');
        $route->get('lateReturnRequests','lateReturnRequests');
        $route->get('total-num-Requests','totalReservationRequests');
        $route->get('all-Requests','allReservations');
        $route->get('booksAddedThisMonthPerDay','booksAddedThisMonthPerDay');
        $route->get('reservationsPerDayThisMonth','reservationsPerDayThisMonth');
        $route->get('returnedBooksPerDayThisMonth','returnedBooksPerDayThisMonth');

    });

    Route::controller(RatingController::class)->group(function ($route) {

        $route->post('add-rating','addRating');
        $route->post('update-rating/{bookId}','updateRating');
        $route->delete('deleteRate/{bookId}','deleteRate');
        $route->get('listRatings/{bookId}','listRatings');
        $route->get('myRating/{bookId}','myRating');
        $route->get('topRatedBooks','topRatedBooks');
    });


    Route::controller(PositionController::class)->group(function ($route) {

        $route->get('get-cabinets','getCabinets');
        $route->post('add-cabinet','addCabinet');
        $route->post('update-cabinet/{id}','updateCabinet');
        $route->get('show-cabinet/{id}','show');
        $route->delete('delete-cabinet/{id}','deleteCabinet');



    });


    Route::controller(PositionController::class)->group(function ($route) {

        $route->post('add-shelves/{id}','addShelf');
        $route->post('updateShelf/{id}','updateShelf');
        $route->get('get-shelves/{id}','getShelves');
        $route->delete('deleteShelf/{id}','deleteShelf');


    });




});
