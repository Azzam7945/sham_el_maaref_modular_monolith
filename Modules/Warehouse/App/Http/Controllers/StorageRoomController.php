<?php

namespace Modules\Warehouse\App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Modules\Warehouse\App\Http\Resources\StorageRoomDetailsResource;
use Modules\Warehouse\App\Http\Resources\StorageRoomResource;
use Modules\Warehouse\App\Models\StorageRoom;
use Modules\Warehouse\App\Services\StorageRoomService;

class StorageRoomController extends Controller
{
    protected StorageRoomService $storageRoomService;

    public function __construct(StorageRoomService $storageRoomService)
    {
        $this->storageRoomService = $storageRoomService;
    }

    public function store(Request $request)
{


    $room = $this->storageRoomService->create($request->validate([
           'name' => 'required|string|max:255',
]));

    return $this->successResponse('Storage room created successfully.',new StorageRoomResource($room));
}

public function index()
{
    $rooms = $this->storageRoomService->getAll()->load('shelves');;

    return $this->successResponse('All storage room retrived successfully.',StorageRoomResource::collection($rooms));
}

public function update(Request $request, StorageRoom $room)
{
    $updatedRoom = $this->storageRoomService->update($room, $request->validate([
        'name' => 'required|string|max:255',
]));

    return $this->successResponse('Storage room updated successfully.',new StorageRoomResource($updatedRoom));
}

public function destroy(StorageRoom $room)
{
    $this->storageRoomService->delete($room);

    return $this->successResponse('Storage room deleted successfully.');
}

public function show(int $id)
{
    $room = $this->storageRoomService->findById($id);
    return $this->successResponse('Storage room details retrived successfully.',new StorageRoomDetailsResource ($room));
}



}
