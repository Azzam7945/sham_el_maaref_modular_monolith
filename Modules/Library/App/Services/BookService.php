<?php

namespace Modules\Library\App\Services;

use Modules\Library\App\Models\Book;
use App\Helpers\FileHelper;
use Modules\Library\App\Models\BookReserve;
use Illuminate\Support\Facades\DB;

class BookService
{


    public function addBook(array $data): Book
    {
        return DB::transaction(function () use ($data) {
            $bookWallpaper = null;
    
            if (isset($data['book_wallpaper'])) {
                $bookWallpaper = FileHelper::uploade('books', $data['book_wallpaper']);
            }
    
            $numberOfBooks = $data['number_of_books'];
    
            $book = Book::create([
                'title'                  => $data['title'],
                'number_of_books'        => $numberOfBooks,
                'num_of_available_books' => $numberOfBooks, 
                'book_wallpaper'         => $bookWallpaper,
                'shelf_id'               => $data['shelf_id'],
                'category_id'            => $data['category_id'],
                'publication_date'       => $data['publication_date']
            ]);
    
            if (!empty($data['author_ids']) && is_array($data['author_ids'])) {
                $book->authors()->sync($data['author_ids']);
            }
    
            return $book;
        });
    }

    public function viewBooks()
    {
        return Book::with(['authors', 'category', 'shelf.cabinet'])->get();
    }

    public function viewBook(int $id): Book
    {
        return Book::with(['authors', 'category', 'shelf.cabinet'])->findOrFail($id);
    }

  
public function updateBook(int $id, array $data): bool
{
    return DB::transaction(function () use ($id, $data) {
        $book = Book::findOrFail($id);

        if (isset($data['book_wallpaper'])) {
            $book->book_wallpaper = FileHelper::update('books', $data['book_wallpaper'], $book->book_wallpaper);
        }

        if (isset($data['number_of_books'])) {
            $book->number_of_books = $data['number_of_books'];
            $book->num_of_available_books = $data['number_of_books']; // تحديث العدد المتاح تلقائياً
        }

        $book->title            = $data['title'] ?? $book->title;
        $book->shelf_id         = $data['shelf_id'] ?? $book->shelf_id;
        $book->category_id      = $data['category_id'] ?? $book->category_id;
        $book->publication_date = $data['publication_date'] ?? $book->publication_date;

        $book->save();

        if (isset($data['author_ids']) && is_array($data['author_ids'])) {
            $book->authors()->sync($data['author_ids']);
        }

        return true;
    });
}
    public function deleteBook(int $id): bool
    {
        return DB::transaction(function () use ($id) {
            $book = Book::findOrFail($id);

            if ($book->book_wallpaper) {
                FileHelper::delete($book->book_wallpaper);
            }

            $book->authors()->detach();

            return $book->delete();
        });
    }

    public function getBooksByShelf(int $shelfId)
    {
        return Book::with(['authors', 'category', 'shelf.cabinet'])
                   ->where('shelf_id', $shelfId)
                   ->get();
    }



    public function getBooksByAuthor(int $authorId)
{
    return Book::whereHas('authors', function ($query) use ($authorId) {
        $query->where('authors.id', $authorId);
    })->with(['authors', 'category', 'shelf.cabinet'])->get();
}




public function getBooksByCategory(int $categoryId)
{
    return Book::where('category_id', $categoryId)
               ->with(['authors', 'category', 'shelf.cabinet'])
               ->get();
}


public function getBorrowedRatio(Book $book): string
{
    $borrowed = $book->number_of_books - $book->num_of_available_books;
    return "{$borrowed}/{$book->number_of_books}";
}






}
