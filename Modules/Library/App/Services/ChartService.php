<?php

namespace Modules\Library\App\Services;
use Modules\Library\App\Models\Book;
use Modules\Library\App\Models\BookReserve;
use Modules\Library\App\Http\Resources\BookReserveResource;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;


class ChartService{

    public function getTotalBooksCount(): int
    {
        return Book::sum('number_of_books');
    }


    public function getTotalAvailableBooks(): int
    {
        return Book::sum('num_of_available_books');
    }


    public function getTotalReservedBooks(): int
    {
        return $this->getTotalBooksCount() - $this->getTotalAvailableBooks();
    }




    public function getCurrentLateReturnsCount(): int
{
    return BookReserve::whereNotNull('actual_return_date')
    ->whereColumn('actual_return_date', '>', 'return_date')
    ->count();
}


public function getAllLateReturns()
{
    $lateReturns = BookReserve::with([
        'book.category',
        'user.student.classroom',
        'status'
    ])
    ->whereNotNull('actual_return_date')
    ->whereColumn('actual_return_date', '>', 'return_date')
    ->get();

    return $lateReturns->map(function ($reserve) {
        $classroom = optional(optional($reserve->user)->student)->classroom;

        return [
            'id' => $reserve->id,
            'book' => [
                'id' => optional($reserve->book)->id,
                'title' => optional($reserve->book)->title,
            ],
            'category' => [
                'id' => optional(optional($reserve->book)->category)->id,
                'name' => optional(optional($reserve->book)->category)->title,
            ],
            'user' => [
                'id' => optional($reserve->user)->id,
                'fisrt name' => optional($reserve->user)->first_name,
                'last name' => optional($reserve->user)->last_name,
                'classroom' => $classroom ? [
                    'id' => $classroom->id,
                    'name' => $classroom->name,
                ] : null,
            ],
            'status' => optional($reserve->status)->title,
            'return_date' => $reserve->return_date,
            'actual_return_date' => $reserve->actual_return_date,
            'confirm_date' => $reserve->confirm_date,
            'created_at' => $reserve->created_at,
        ];
    });
}




public function getTotalReservationRequests(): int
{
    return BookReserve::count();
}

public function getAllReservations()
{
    return BookReserve::with(['book', 'user', 'status'])
        ->latest()
        ->get();
}





public function getBooksAddedThisMonthPerDay(): array
{
    $startOfMonth = Carbon::now()->startOfMonth()->toDateString();
    $endOfMonth = Carbon::now()->endOfMonth()->toDateString();

    return DB::table('books')
        ->selectRaw('DATE(created_at) as day, SUM(number_of_books) as total_added_books')
        ->whereBetween('created_at', [$startOfMonth, $endOfMonth])
        ->groupBy(DB::raw('DATE(created_at)'))
        ->orderBy('day')
        ->get()
        ->mapWithKeys(function ($item) {
            return [$item->day => $item->total_added_books];
        })
        ->toArray();
}




public function getBookReservationsThisMonthPerDay(): array
{
    $startOfMonth = Carbon::now()->startOfMonth()->toDateString();
    $endOfMonth = Carbon::now()->endOfMonth()->toDateString();

    return DB::table('book_reserves')
        ->selectRaw('DATE(created_at) as day, COUNT(*) as total_reservations')
        ->whereBetween('created_at', [$startOfMonth, $endOfMonth])
        ->groupBy(DB::raw('DATE(created_at)'))
        ->orderBy('day')
        ->get()
        ->mapWithKeys(function ($item) {
            return [$item->day => $item->total_reservations];
        })
        ->toArray();
}





public function getReturnedBooksThisMonthPerDay(): array
{
    $startOfMonth = Carbon::now()->startOfMonth()->toDateString();
    $endOfMonth = Carbon::now()->endOfMonth()->toDateString();

    return DB::table('book_reserves')
        ->selectRaw('DATE(actual_return_date) as day, COUNT(*) as total_returns')
        ->whereNotNull('actual_return_date')
        ->whereBetween('actual_return_date', [$startOfMonth, $endOfMonth])
        ->groupBy(DB::raw('DATE(actual_return_date)'))
        ->orderBy('day')
        ->get()
        ->mapWithKeys(function ($item) {
            return [$item->day => $item->total_returns];
        })
        ->toArray();
}

}