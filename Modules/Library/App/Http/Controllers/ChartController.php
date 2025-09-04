<?php

namespace Modules\Library\App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use App\Traits\baseApiResponse;
use Modules\Library\App\Services\ChartService;

class ChartController extends Controller
{
    use baseApiResponse;

    protected $chartService;

    public function __construct(ChartService $chartService)
    {
        $this->chartService = $chartService;
    }



    public function totalBooks(ChartService $chartService)
{
    $total = $chartService->getTotalBooksCount();
    return $this->successResponse('Total books in system', ['total_books' => $total]);
}


public function totalAvailableBooks(ChartService $chartService)
{
    $total = $chartService->getTotalAvailableBooks();
    return $this->successResponse('Total available books in system', ['available_books' => $total]);
}


public function totalReservedBooks(ChartService $chartService)
{
    $total = $chartService->getTotalReservedBooks();
    return $this->successResponse('Total reserved books in system', ['reserved_books' => $total]);
}

public function lateReturnedBooks()
{
    $lateCount = $this->chartService->getCurrentLateReturnsCount();
    return $this->successResponse('Number of late returns', ['late_returns' => $lateCount]);
}


public function lateReturnRequests(ChartService $chartService)
{
    $lateReturns = $chartService->getAllLateReturns();
    return $this->successResponse('All late return records', $lateReturns);
}




public function totalReservationRequests(ChartService $chartService )
{
    $total = $chartService->getTotalReservationRequests();
    return $this->successResponse('Total reservation requests', ['total_requests' => $total]);
}


public function allReservations(ChartService $chartService)
{
    $reservations = $chartService->getAllReservations();
    return $this->successResponse('All reservation requests retrieved successfully', $reservations);
}



// ChartController.php

public function booksAddedThisMonthPerDay()
{
    $data = $this->chartService->getBooksAddedThisMonthPerDay();

    return $this->successResponse('Books added per day this month', [
        'books_per_day' => $data
    ]);
}




public function reservationsPerDayThisMonth()
{
    $data = $this->chartService->getBookReservationsThisMonthPerDay();

    return $this->successResponse('Reservations per day this month', [
        'reservations_per_day' => $data
    ]);
}





public function returnedBooksPerDayThisMonth()
{
    $data = $this->chartService->getReturnedBooksThisMonthPerDay();

    return $this->successResponse('Returned books per day this month', [
        'returned_books_per_day' => $data
    ]);
}


    
}
