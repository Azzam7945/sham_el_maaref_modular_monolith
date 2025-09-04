<?php

namespace Modules\Library\App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Modules\Library\App\Services\AuthorService;
use Modules\Library\App\Http\resources\AuthorResource;
use App\Traits\baseApiResponse;

class AuthorController extends Controller
{
    use baseApiResponse;

    protected $authorService;

    public function __construct(AuthorService $authorService)
    {
        $this->authorService = $authorService;
    }




    public function allAuthors()
    {
        $authors = $this->authorService->getAllAuthor();
        return $this->successResponse(__('data retrieved successfully'), AuthorResource::collection($authors));
    }


    public function addAuthor(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
        ]);

        $author = $this->authorService->addAuthor($request->title);
        return $this->successResponse(__('Author created successfully'), new AuthorResource($author));
    }


    public function getAuthor($id)
    {
        $author = $this->authorService->getAuthorById($id);
        return $this->successResponse(__('success'), new AuthorResource($author));
    }


    public function updateAuthor(Request $request, $id)
    {
        $request->validate([
            'title' => 'required|string|max:255',
        ]);

        $updated = $this->authorService->updateAuthor($id, $request->title);

        if (!$updated) {
            return $this->errorResponse(__('Failed to update author'), 400);
        }

        return $this->successResponse(__('Author updated successfully'));
    }


    public function deleteAuthor($id)
    {
        $deleted = $this->authorService->deleteAuthor($id);

        if (!$deleted) {
            return $this->errorResponse(__('Failed to delete author'), 400);
        }

        return $this->successResponse(__('Author deleted successfully'));
    }



    public function searchAuthors(Request $request)
{
    $request->validate([
        'title' => 'required|string|max:255',
    ]);

    $authors = $this->authorService->findAuthorsByTitle($request->title);

    return $this->successResponse(__('Search results'), AuthorResource::collection($authors));
}

}
