<?php

namespace Modules\Warehouse\App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Modules\Warehouse\App\Http\Resources\StorageLocationResource;
use Modules\Warehouse\App\Models\StorageShelf;
use Modules\Warehouse\App\Services\StorageLocationService;

class StorageLocationController extends Controller
{
    protected StorageLocationService $storageLocationService;

    public function __construct(StorageLocationService $storageLocationService)
    {
        $this->storageLocationService = $storageLocationService;
    }

    public function store(int $shelfId)
    {
        $shelf = StorageShelf::findOrFail($shelfId);
        $location = $this->storageLocationService->create($shelf);

        return $this->successResponse('Location created successfully',new StorageLocationResource($location));
    }

    public function index(int $shelfId)
    {
        $shelf = StorageShelf::findOrFail($shelfId);
        $locations = $this->storageLocationService->getAllByShelf($shelf);

        return $this->successResponse('All locations for shelf retrived successfully',StorageLocationResource::collection($locations));
    }

    public function show(int $id)
    {
        $location = $this->storageLocationService->findById($id);
        return $this->successResponse('Location details retrived successfully',new StorageLocationResource($location));
    }

    public function update(Request $request, int $id)
    {

        $validated = $request->validate([

            'code' => 'required|string|max:255',

        ]);


        $location = $this->storageLocationService->findById($id);
        $updated = $this->storageLocationService->update($location, $validated);

        return $this->successResponse('Location updated successfully',new StorageLocationResource($updated));
    }

    public function destroy(int $id)
    {
        $location = $this->storageLocationService->findById($id);
        $this->storageLocationService->delete($location);

        return $this->successResponse('Deleted successfully');
    }


}
