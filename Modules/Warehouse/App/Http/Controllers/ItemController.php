<?php

namespace Modules\Warehouse\App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Modules\Warehouse\App\Http\Requests\ItemRequest;
use Modules\Warehouse\App\Http\Resources\ItemResource;
use Modules\Warehouse\App\Http\Resources\ItemStorageAllocationResource;
use Modules\Warehouse\App\Http\Resources\ItemStorageResource;
use Modules\Warehouse\App\Http\Resources\StockTransactionResource;
use Modules\Warehouse\App\Services\ItemService;

class ItemController extends Controller
{
    protected ItemService $itemService;

    public function __construct(ItemService $itemService)
    {
        $this->itemService = $itemService;
    }

    public function index()
    {
        $items = $this->itemService->getAll();

        return $this->successResponse('Items are retrived',ItemResource::collection($items));
    }

    public function store(ItemRequest $request)
    {
        try {
            $validated = $request->validated();

            $categoryId = $validated['category_id'];
            $itemsData = array_map(function ($item) use ($categoryId) {
                return [
                    'category_id' => $categoryId,
                    'name' => $item['name'],
                ];
            }, $validated['items']);

            $items = $this->itemService->store($itemsData);


            return $this->successResponse('Item created successfully', ItemResource::collection($items));
        } catch (\Exception $e) {
            return $this->errorResponse($e->getMessage());
        }
    }


    public function update(Request $request, int $itemId)
    {

        try{
        $validated = $request->validate([

            'name' => 'sometimes|string|max:255',
        'category_id' => 'sometimes|exists:categories,id',
        ]);

        $item = $this->itemService->update($itemId, $validated);

        return $this->successResponse('Item updated successfully',new ItemResource($item));
    }catch (\Exception $e) {
        return $this->errorResponse(
            $e->getMessage()
        );
    }
}

    public function destroy(int $itemId)
{
    try{
    $this->itemService->delete($itemId);

    return $this->successResponse( 'تم حذف الصنف بنجاح.');
}catch (\Exception $e) {
    return $this->errorResponse(
        $e->getMessage()
    );
}
}

public function show(int $id)
{
    $item = $this->itemService->getItemById($id);

    return $this->successResponse('Item details retrived successfully',new ItemResource($item));
}

public function getItemsByCategory(int $categoryId)
{
    $items = $this->itemService->getItemsForCategory($categoryId);

    return $this->successResponse('Items are retrived by category',ItemResource::collection($items));
}


public function getStorageAllocations($itemId)
{
    $allocations = $this->itemService->getItemStorageAllocations($itemId);

    return $this->successResponse('Storage allocations for item returned',new ItemStorageResource($allocations));

}


public function itemTransactions($itemId)
{
    $transactions = $this->itemService->getItemTransactions($itemId);

    return $this->successResponse('Item transactions retrieved successfully', StockTransactionResource::collection($transactions));
}


}
