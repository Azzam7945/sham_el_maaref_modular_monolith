<?php

namespace Modules\Library\App\Services;

use Modules\Library\App\Models\Author;
use Illuminate\Support\Facades\Auth;

class AuthorService{

    public function addAuthor(string $author): Author
    {
        return Author::create([
            'title' => $author
        ]);
    }

  
    public function updateAuthor(int $id, string $newTitle): bool
    {
        $author = Author::findOrFail($id);
        $author->title = $newTitle;
        return $author->save();
    }

   
    public function deleteAuthor(int $id): bool
    {
        $author = Author::findOrFail($id);
        return $author->delete();
    }

    
    public function getAllAuthor()
    {
        $author = Author::all();
        return $author;
    }

    
    public function getAuthorById(int $id): Author
    {
        $author = Author::findOrFail($id);
        return $author;
    }




    public function findAuthorsByTitle(string $keyword)
{
    return Author::where('title', 'LIKE', '%' . $keyword . '%')->get();
}

}
