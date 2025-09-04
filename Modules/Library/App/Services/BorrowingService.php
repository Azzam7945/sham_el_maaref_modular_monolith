<?php

namespace Modules\Library\App\Services;

use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Modules\Library\App\Models\Book;
use Modules\Library\App\Models\BookReserve;
use Modules\Core\App\Models\Status;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Modules\Users\App\Models\User;
use BilalMardini\FirebaseNotification\Facades\FirebaseNotification;


class BorrowingService
{


    public function requestReserveBook(int $bookId): BookReserve
    {
        return DB::transaction(function () use ($bookId) {
            $book = Book::lockForUpdate()->findOrFail($bookId);
            $user = Auth::user();
            $statusId = null;

            if ($book->num_of_available_books <= 0) {
                $statusId = Status::where('title', 'rejected')->firstOrFail()->id;

                FirebaseNotification::setTitle('تم رفض حجز الكتاب')
                    ->setBody("عذرًا، لا توجد نسخ كافية من الكتاب: {$book->title}")
                    ->setUsers(User::where('id', $user->id)->get())  // ✅ get() تعني Collection
                    ->setData([])
                    ->push();
            } else {
                $statusId = Status::where('title', 'approved')->firstOrFail()->id;
                $book->num_of_available_books -= 1;
                $book->save();

                // ✅ إشعار بالموافقة
                FirebaseNotification::setTitle('تمت الموافقة على طلب الحجز')
                    ->setBody("تمت الموافقة على حجز الكتاب: {$book->title}. يرجى التوجه لاستلامه.")
                    ->setUsers(User::where('id', $user->id)->get())  // ✅ get() تعني Collection
                    ->setData([])
                    ->push();
            }

            return BookReserve::create([
                'book_id'   => $bookId,
                'user_id'   => $user->id,
                'status_id' => $statusId,
            ]);
        });
    }



    public function getAllReserveRequests(Request $request)
    {
        $request->validate([
            'status' => 'required|string|exists:statuses,title',
        ]);

        $filterStatus = $request->input('status');

        return BookReserve::with(['book', 'user', 'status'])
            ->whereHas('status', function ($q) use ($filterStatus) {
                $q->where('title', $filterStatus);
            })
            ->latest()
            ->get();
    }



    public function confirmReceive(Request $request, int $reserveId): bool
    {
        $request->validate([
            'return_date' => 'required|date',
        ]);

        return DB::transaction(function () use ($request, $reserveId) {
            $reserve = BookReserve::findOrFail($reserveId);
            $approvedStatus = Status::where('title', 'approved')->firstOrFail();

            if ($reserve->status_id !== $approvedStatus->id) {
                throw new \Exception('The reservation must be approved before confirming receipt.');
            }

            $borrowedStatus = Status::where('title', 'borrowed')->firstOrFail();

            $reserve->status_id = $borrowedStatus->id;
            $reserve->return_date = Carbon::parse($request->input('return_date'))->toDateString();
            $reserve->confirm_date = now();
            $reserve->save();


            FirebaseNotification::setTitle('تم استلام الكتاب')
                ->setBody("تم تأكيد استلام الكتاب: {$reserve->book->title}. يرجى إعادته قبل: {$reserve->return_date}")
                ->setUsers(User::where('id', $reserve->user_id)->get())
                ->setData(['book_id' => $reserve->book_id])
                ->push();

            return true;
        });
    }



    public function returnBook(int $reserveId): bool
    {
        return DB::transaction(function () use ($reserveId) {
            $reserve = BookReserve::findOrFail($reserveId);
            $borrowedStatus = Status::where('title', 'borrowed')->firstOrFail();

            if ($reserve->status_id !== $borrowedStatus->id) {
                throw new \Exception('Book must be in "Borrowed" status to be returned.');
            }

            $returnedStatus = Status::where('title', '
        ')->firstOrFail();
            $reserve->status_id = $returnedStatus->id;
            $reserve->actual_return_date = now();
            $reserve->save();

            $book = Book::findOrFail($reserve->book_id);
            $book->num_of_available_books += 1;
            $book->save();

            FirebaseNotification::setTitle('تمت إعادة الكتاب')
                ->setBody("تم استلام الكتاب: {$book->title} من قبلك بنجاح. شكراً لك.")
                ->setUsers(User::where('id', $reserve->user_id)->get())

                ->setData(['book_id' => $book->id])
                ->push();

            return true;
        });
    }


    //لازم يتعدل لياخد الطلاب من الجدول مو ال users
    public function getTopUsersByReservations(int $limit = 10)
    {
        return User::select('id', 'first_name', 'last_name')
            ->withCount('bookReserves')
            ->orderByDesc('book_reserves_count')
            ->take($limit)
            ->get()
            ->map(function ($user) {
                return [
                    'first_name' => $user->first_name,
                    'last_name'  => $user->last_name,
                    'book_reserves_count' => $user->book_reserves_count,
                ];
            });
    }


    public function getCurrentlyBorrowedBooks()
    {
        return BookReserve::with(['book', 'user'])
            ->whereHas('status', function ($query) {
                $query->where('title', 'borrowed');
            })
            ->get();
    }



    public function getUsersWhoBorrowedBook(int $bookId)
    {
        $borrowedStatusId = Status::where('title', 'borrowed')->firstOrFail()->id;

        return BookReserve::with('user')
            ->where('book_id', $bookId)
            ->where('status_id', $borrowedStatusId)
            ->get()
            ->map(function ($reserve) {
                return [
                    'id'         => $reserve->user->id,
                    'first_name' => $reserve->user->first_name,
                    'last_name'  => $reserve->user->last_name,
                    'email'      => $reserve->user->email,
                    'reserved_at' => $reserve->created_at->format('Y-m-d H:i:s'),
                ];
            });
    }




    public function getMostBorrowedBooks(int $limit = 10)
    {
        return Book::select('id', 'title')
            ->withCount(['bookReserves as borrow_count' => function ($query) {
                // يمكننا تقييدها بحالات معينة مثل "borrowed" أو "returned" فقط
                $query->whereIn('status_id', function ($q) {
                    $q->select('id')
                        ->from('statuses')
                        ->whereIn('title', ['borrowed', 'returned']);
                });
            }])
            ->orderByDesc('borrow_count')
            ->take($limit)
            ->get()
            ->map(function ($book) {
                return [
                    'id'            => $book->id,
                    'title'         => $book->title,
                    'borrow_count'  => $book->borrow_count,
                ];
            });
    }




    public function getMyReservationsWithStatus()
    {
        $userId = auth()->id();

        $reservations = BookReserve::with([
            'book.category',
            'status',
        ])
            ->where('user_id', $userId)
            ->orderByDesc('created_at')
            ->get();

        return $reservations->map(function ($reserve) {
            $statusText = $this->getReadableStatus($reserve);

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
                'status' => $statusText,
                'return_date' => $reserve->return_date,
                'actual_return_date' => $reserve->actual_return_date,
                'confirm_date' => $reserve->confirm_date,
                'created_at' => $reserve->created_at,
            ];
        });
    }




    private function getReadableStatus(BookReserve $reserve)
    {
        if ($reserve->actual_return_date) {
            return 'تمت الإعادة';
        }

        if ($reserve->confirm_date) {
            return 'تمت الموافقة على الطلب';
        }

        return 'محجوز';
    }
}
