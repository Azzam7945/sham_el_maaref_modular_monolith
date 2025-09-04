<?php

namespace Modules\Library\App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use app\Traits\baseApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Modules\Library\App\Http\resources\CabinetResource;
use Modules\Library\App\Http\resources\ShelfResource;
use Modules\Library\App\Services\PositionService;

class PositionController extends Controller
{
    protected $positionService;

    public function __construct(PositionService $positionService)
    {
        $this->positionService = $positionService;
    }


    public function getCabinets()
    {
        $cabinets = $this->positionService->getAllCabinets();
        return $this->successResponse(__('data retrieved successfully'), CabinetResource::collection($cabinets));
    }


    public function addCabinet(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
        ]);

        $cabinet = $this->positionService->addCabinet($request->name);


        return $this->successResponse(__('Cabinet created successfully'), new CabinetResource($cabinet));
    }



    public function show($id)
    {
        $cabinet = $this->positionService->getAllCabinets()->find($id);

        if (!$cabinet) {
            return $this->errorResponse(__('Cabinet not found'), 404);
        }

        return $this->successResponse(__('success'), new CabinetResource($cabinet));
    }



    public function updateCabinet(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
        ]);

        $updated = $this->positionService->updateCabinet($id, $request->name);

        if (!$updated) {
            return $this->errorResponse(__('Failed to update cabinet'), 400);
        }

        return $this->successResponse(__('Cabinet updated successfully'));
    }



    public function deleteCabinet($id)
    {
        $deleted = $this->positionService->deleteCabinet($id);

        if (!$deleted) {
            return $this->errorResponse(__('Failed to delete cabinet'), 400);
        }

        return $this->successResponse(__('Cabinet deleted successfully'));
    }



    public function addShelf(Request $request, $cabinetId)
    {
        $request->validate([
            'label' => 'required|string|max:255',
        ]);

        $shelf = $this->positionService->addShelfToCabinet($cabinetId, $request->label);
        return $this->successResponse(__('Shelf added successfully'), new ShelfResource($shelf));
    }




    public function updateShelf(Request $request, $id)
    {
        $request->validate([
            'label' => 'required|string|max:255',
        ]);

        $updated = $this->positionService->updateShelf($id, $request->label);

        if (!$updated) {
            return $this->errorResponse(__('Failed to update shelf'), 400);
        }

        return $this->successResponse(__('Shelf updated successfully'));
    }

    public function getShelves($cabinetId)
    {
        $shelves = $this->positionService->getShelvesInCabinet($cabinetId);
        return $this->successResponse(__('Shelves retrieved successfully'), ShelfResource::collection($shelves));
    }




    public function deleteShelf($id)
    {
        $deleted = $this->positionService->deleteShelf($id);

        if (!$deleted) {
            return $this->errorResponse(__('Failed to delete shelf'), 400);
        }

        return $this->successResponse(__('Shelf deleted successfully'));
    }


}
