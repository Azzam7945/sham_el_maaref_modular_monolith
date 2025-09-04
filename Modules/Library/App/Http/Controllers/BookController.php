<?php

namespace Modules\Library\App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Modules\Library\App\Http\Requests\BookRequest;
use Modules\Library\App\Services\BookService;
use Modules\Library\App\Models\Book;
use Modules\Library\App\Http\resources\BookResource;
use Illuminate\Validation\ValidationException;
use App\Traits\baseApiResponse;

class BookController extends Controller
{
    use baseApiResponse;

    protected BookService $bookService;

    public function __construct(BookService $bookService)
    {
        $this->bookService = $bookService;
    }

    public function allBooks()
    {
        $books = $this->bookService->viewBooks();
        return $this->successResponse(__('Books retrieved successfully'), BookResource::collection($books));
    }




    public function addBook(BookRequest $request)
{
    try {
        $book = $this->bookService->addBook($request->validated());
        return $this->successResponse(__('Book created successfully'), new BookResource($book));
    } catch (\Exception $e) {
        return $this->errorResponse($e->getMessage(), 400);
    }
}




    public function updateBook(BookRequest $request, $id)
    {
        try {
            $updated = $this->bookService->updateBook($id, $request->all());

            if (!$updated) {
                return $this->errorResponse(__('Failed to update book'), 400);
            }

            return $this->successResponse(__('Book updated successfully'));
        } catch (\Exception $e) {
            return $this->errorResponse($e->getMessage(), 400);
        }
    }


    public function getBook($id)
    {
        $book = $this->bookService->viewBook($id);
        return $this->successResponse(__('Book details retrieved successfully'), new BookResource($book));
    }



    public function booksByShelf($shelfId)
{
    $books = $this->bookService->getBooksByShelf($shelfId);
    return $this->successResponse(__('Books retrieved successfully'), BookResource::collection($books));
}



    public function deleteBook($id)
    {
        $deleted = $this->bookService->deleteBook($id);
        if (!$deleted) {
            return $this->errorResponse(__('Failed to delete book'), 400);
        }

        return $this->successResponse(__('Book deleted successfully'));
    }



    public function booksByAuthor($authorId)
{
    $books = $this->bookService->getBooksByAuthor($authorId);
    return $this->successResponse(__('Books retrieved successfully'), BookResource::collection($books));
}


public function booksByCategory($categoryId)
{
    $books = $this->bookService->getBooksByCategory($categoryId);
    return $this->successResponse(__('Books retrieved successfully'), BookResource::collection($books));
}


public function showBorrowedRatio($bookId)
{
    $book = Book::findOrFail($bookId);
    $ratio = $this->bookService->getBorrowedRatio($book);

    return response()->json([
        'book_title' => $book->title,
        'borrowed_ratio' => $ratio,
    ]);
}




}
