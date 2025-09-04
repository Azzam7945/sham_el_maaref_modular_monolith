<?php

namespace Modules\Library\App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Modules\Library\App\Models\BookReserve;
use Modules\Library\App\Models\Book;
use Modules\Core\App\Models\Status;
use Illuminate\Support\Carbon;
use Modules\Library\App\Services\BorrowingService;
use Modules\Library\App\Http\resources\BookReserveResource;

class BorrowingController extends Controller
{
    protected $borrowingService;

    public function __construct(BorrowingService $borrowingService)
    {
        $this->borrowingService = $borrowingService;
    }


    public function getReserveRequests(Request $request)
    {
        $reserves = $this->borrowingService->getAllReserveRequests($request);

        return $this->successResponse(__('Reservations retrieved successfully'), BookReserveResource::collection($reserves));
    }




    public function addReservaition(Request $request)
{
    $request->validate([
        'book_id' => 'required|exists:books,id',
    ]);


    $book_id = $request->input('book_id');
    $reserve = $this->borrowingService->requestReserveBook($book_id);

    return $this->successResponse(__('Reservation processed'), new BookReserveResource($reserve));
}


public function confirmReceive(Request $request, int $reserveId)
{
    $this->borrowingService->confirmReceive($request, $reserveId);

    $reserve = BookReserve::with(['book.category', 'user.student.classroom'])->findOrFail($reserveId);

    $student = $reserve->user->student;
    $classroom = $student?->classroom;

    return $this->successResponse(__('Book receipt confirmed successfully.'), [
        'confirm_date' => $reserve->confirm_date,
        'book_title'   => $reserve->book->title,
        'first_name'   => $reserve->user->first_name,
        'last_name'    => $reserve->user->last_name,
        'classroom'    => $classroom ? [
            'id'   => $classroom->id,
            'name' => $classroom->name,
        ] : null,
    ]);
}




public function returnBook($id)
{
    $this->borrowingService->returnBook($id);

    $reserve = BookReserve::findOrFail($id);
    $returnedStatus = Status::where('title', 'Returned')->first();

    return $this->successResponse(__('Book returned successfully'), [
        'status' => $returnedStatus?->title ?? 'Returned',
        'actual_return_date' => $reserve->actual_return_date,
    ]);
}




public function topUsersByReservations()
{
    $topUsers = $this->borrowingService->getTopUsersByReservations();

    return $this->successResponse(__('Top users by reservations'), $topUsers);
}



public function getBorrowedBooks()
{
    $books = $this->borrowingService->getCurrentlyBorrowedBooks();

    return $this->successResponse(__('Borrowed books retrieved successfully'), BookReserveResource::collection($books));
}







public function whoBorrowed($bookId)
{
    try {
        $borrowed = $this->borrowingService->getUsersWhoBorrowedBook($bookId);

        return response()->json([
            'status'  => true,
            'message' => 'borrowed fetched successfully',
            'data'    => $borrowed,
        ]);
    } catch (\Exception $e) {
        return response()->json([
            'status'  => false,
            'message' => 'Failed to fetch borrowed',
            'error'   => $e->getMessage(),
        ], 500);
    }
}





public function mostBorrowedBooks(Request $request)
{
    $limit = $request->input('limit', 5);
    $books = $this->borrowingService->getMostBorrowedBooks($limit);

    return $this->successResponse(__('Most borrowed books retrieved successfully'), $books);
}





public function myReservations(Request $request)
{
   $myreq = $this->borrowingService->getMyReservationsWithStatus();
   return $this->successResponse(__('My all requests retrieved successfully'), $myreq);
}


}
