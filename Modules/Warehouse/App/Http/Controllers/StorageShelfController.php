<?php

namespace Modules\Warehouse\App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Modules\Warehouse\App\Http\Resources\StorageShelfResource;
use Modules\Warehouse\App\Models\StorageRoom;
use Modules\Warehouse\App\Models\StorageShelf;
use Modules\Warehouse\App\Services\StorageShelfService;

class StorageShelfController extends Controller
{
    protected StorageShelfService $storageShelfService;

    public function __construct(StorageShelfService $storageShelfService)
    {
        $this->storageShelfService = $storageShelfService;
    }




public function store($id)
{
    $room = StorageRoom::findOrFail($id);

    $shelf = $this->storageShelfService->create($room);

    return $this->successResponse('Shelf created successfully',new StorageShelfResource($shelf));
}

public function getAllByRoom(StorageRoom $room)
{
    $shelves = $this->storageShelfService->getAllByRoom($room);

    return $this->successResponse('All shelfs for room retrived successfully',StorageShelfResource::collection($shelves));
}

public function update(Request $request, StorageShelf $shelf)
{
    $validated = $request->validate([
        'code' => 'required|string|max:255',
    ]);

    $updatedShelf = $this->storageShelfService->update($shelf, $validated);

    return $this->successResponse('Shelf updated successfully',new StorageShelfResource($updatedShelf));
}


public function destroy(StorageShelf $shelf)
{
    $this->storageShelfService->delete($shelf);

    return $this->successResponse('Shelf deleted successfully.');
}

public function show(int $id)
{
    $shelf = $this->storageShelfService->findById($id);

    return $this->successResponse('Shelf details retrived successfully',new StorageShelfResource($shelf)) ;
}


}
