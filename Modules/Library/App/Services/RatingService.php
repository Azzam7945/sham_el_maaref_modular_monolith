<?php
namespace Modules\Library\App\Services;
use Modules\Library\App\Models\BookRating;
use Illuminate\Support\Facades\Auth;
use Modules\Library\App\Models\Book;
use Modules\Library\App\Models\BookReserve;
use Modules\Core\App\Models\Status;

class RatingService{
    

public function addRating(array $data)
{
    $userId = Auth::id();

    $existing = BookRating::where('user_id', $userId)
        ->where('book_id', $data['book_id'])
        ->first();

    if ($existing) {
        throw new \Exception('You have already rated this book.');
    }

   
    $allowedStatuses = Status::whereIn('title', ['borrowed', 'returned'])->pluck('id')->toArray();

    
    $hasBorrowedOrReturned = BookReserve::where('user_id', $userId)
        ->where('book_id', $data['book_id'])
        ->whereIn('status_id', $allowedStatuses)
        ->exists();

    if (! $hasBorrowedOrReturned) {
        throw new \Exception('You can only rate a book after you have previously received it from library.');
    }

    $data['user_id'] = $userId;

    $rating = BookRating::create($data);

    $this->updateBookRate($data['book_id']);

    return $rating;
}

    public function updateRating(int $bookId, array $data)
    {
        $userId = Auth::id();

        $rating = BookRating::where('user_id', $userId)
            ->where('book_id', $bookId)
            ->firstOrFail();

        $rating->update($data);

        $this->updateBookRate($bookId);

        return $rating;
    }

    public function deleteRating(int $bookId)
    {
        $userId = Auth::id();

        $rating = BookRating::where('user_id', $userId)
            ->where('book_id', $bookId)
            ->firstOrFail();

        $rating->delete();

        $this->updateBookRate($bookId);
    }

    public function getBookRatings(int $bookId)
    {
        return BookRating::with('user')
            ->where('book_id', $bookId)
            ->get();
    }

    protected function updateBookRate(int $bookId)
    {
        $book = Book::findOrFail($bookId);

        $avg = BookRating::where('book_id', $bookId)->avg('rate');

        $book->rate = round($avg, 2);
        $book->save();
    }


    public function getTopRatedBooks()
    {
        return Book::with(['authors', 'category', 'shelf'])
            ->whereNotNull('rate')
            ->orderByDesc('rate')
            ->get();
    }



}