<?php

namespace Modules\Library\App\Http\Controllers;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Modules\Library\App\Services\RatingService;
use Modules\Library\App\Http\Requests\RatingRequest;
use Modules\Library\App\HTTP\resources\RatingResource;
use Modules\Library\App\Http\resources\BookResource;

class RatingController extends Controller
{
    public function __construct(protected RatingService $ratingService) {}

    public function addRating(RatingRequest $request)
    {
        try {
            $rating = $this->ratingService->addRating($request->validated());
            return $this->successResponse(__('Rating added successfully'), new RatingResource($rating));
        } catch (\Exception $e) {
            return $this->errorResponse($e->getMessage(), 400);
        }
    }

    public function updateRating(RatingRequest $request, $bookId)
    {
        try {
            $rating = $this->ratingService->updateRating($bookId, $request->validated());
            return $this->successResponse(__('Rating updated successfully'), new RatingResource($rating));
        } catch (\Exception $e) {
            return $this->errorResponse($e->getMessage(), 400);
        }
    }

    public function deleteRate($bookId)
    {
        try {
            $this->ratingService->deleteRating($bookId);
            return $this->successResponse(__('Rating deleted successfully'));
        } catch (\Exception $e) {
            return $this->errorResponse($e->getMessage(), 400);
        }
    }

    public function listRatings($bookId)
    {
        $ratings = $this->ratingService->getBookRatings($bookId);
        return $this->successResponse(__('Ratings fetched successfully'), RatingResource::collection($ratings));
    }



    public function topRatedBooks()
    {
        $books = $this->ratingService->getTopRatedBooks();

        return $this->successResponse(__('Top rated books'), BookResource::collection($books));
    }
}