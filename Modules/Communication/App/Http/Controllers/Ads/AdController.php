<?php

namespace Modules\Communication\App\Http\Controllers\Ads;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Modules\Communication\App\Http\Requests\Ads\AdRequest;
use Modules\Communication\App\Http\Resources\AdResource;
use Modules\Communication\App\Services\Ads\AdService;

class AdController extends Controller
{
    protected AdService $adService;

    public function __construct(AdService $adService)
    {
        $this->adService = $adService;
    }

    public function store(AdRequest $request)
    {
        $validated = $request->validated();


        $ad = $this->adService->createAd($validated);

        return $this->successResponse('Ad created successfully',  new AdResource($ad));
    }

    public function update(Request $request, $id)
    {


        $validated = $request->validate([
            'title' => 'sometimes|string|max:255',
            'description' => 'nullable|string',
            'expire_date' => 'nullable|date',
            'attachment' => 'nullable|file|mimes:jpeg,png,jpg|max:2048',
        ]);

        $ad = $this->adService->updateAd($id, $validated);

        return $this->successResponse('Ad updated successfully',   new AdResource($ad));
    }

    public function destroy($id)
    {
        $this->adService->deleteAd($id);

        return $this->successResponse('Ad deleted successfully');
    }


    public function index(Request $request)
    {
        $ads = $this->adService->getAllAds($request->get('per_page', 10));

        return $this->successResponse(
            'Ads fetched successfully',
            [
                'ads' => AdResource::collection($ads['data']),
                'meta' => $ads['meta']
            ]

        );
    }

    public function show($id)
    {
        $ad = $this->adService->getAdById($id);

        return $this->successResponse(
            'Ad fetched successfully',
            new AdResource($ad)
        );
    }

    public function filterByMonthYear(Request $request)
    {
        $month = $request->get('month');
        $year = $request->get('year');
        $perPage = $request->query('per_page', 10);

        $ads = $this->adService->filterAdsByMonthYear($month, $year, $perPage);

        return $this->successResponse(
            'Filtered ads fetched successfully',
            [
                'ads' => AdResource::collection($ads['data']),
                'meta' => $ads['meta'],
            ]
        );
    }

    public function search(Request $request)
    {
        $searchTerm = $request->get('search');
        $perPage = $request->query('per_page', 10);

        if (empty($searchTerm)) {
            return $this->errorResponse('Search term is required.', 400);
        }

        $ads = $this->adService->searchAds($searchTerm, $perPage);

        return $this->successResponse(
            'Ads search results',
            [
                'ads' => AdResource::collection($ads['data']),
                'meta' => $ads['meta'],
            ]
        );
    }
}
