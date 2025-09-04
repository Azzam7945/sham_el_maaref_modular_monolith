<?php

namespace Modules\Warehouse\App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Modules\Warehouse\App\Http\Resources\ReturnRequestDetailsResource;
use Modules\Warehouse\App\Http\Resources\ReturnRequestResource;
use Modules\Warehouse\App\Services\ReturnsService;

class ReturnsController extends Controller
{

    protected ReturnsService $returnService ;

    public function __construct(ReturnsService $returnService )
    {
        $this->returnService  = $returnService ;
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'items' => 'required|array|min:1',
            'items.*.item_id' => 'required|exists:items,id',
            'items.*.variation_option_id' => 'nullable|exists:variation_options,id',
            'items.*.returned_quantity' => 'required|integer|min:1',
            // 'items.*.storage_room_id' => 'required|exists:storage_rooms,id',
            // 'items.*.storage_shelf_id' => 'nullable|exists:storage_shelves,id',
            // 'items.*.storage_location_id' => 'nullable|exists:storage_locations,id',
            'reason' => 'nullable|string|max:255',
        ]);

        $user = auth()->user(); // أو تمريره من المعاملات حسب الاستخدام

        $returnRequest = $this->returnService->createReturnRequest($user, $data['items'], $data['reason'] ?? null);

        return $this->successResponse('The items have been returned successfully',new ReturnRequestResource($returnRequest));
    }


    public function distribute(Request $request, int $id)
{
    $validated = $request->validate([
        'storage_targets' => 'required|array|min:1',
        'storage_targets.*.storage_room_id' => 'required|integer|exists:storage_rooms,id',
        'storage_targets.*.storage_shelf_id' => 'nullable|integer|exists:storage_shelves,id',
        'storage_targets.*.storage_location_id' => 'nullable|integer|exists:storage_locations,id',
        'storage_targets.*.quantity' => 'required|integer|min:1',
    ]);

    $totalQuantity = array_sum(array_column($validated['storage_targets'], 'quantity'));


    $this->returnService->distributeReturnedItem(
        $id,
        $validated['storage_targets'],
        $totalQuantity
    );

    return $this->successResponse('The quantity has been distributed successfully.');
}

    public function allReturns()
    {
        $returns = $this->returnService->getAllReturns();
        return $this->successResponse('All return requests retrieved successfully', ReturnRequestResource::collection($returns));
    }


public function show($id)
{
    $return = $this->returnService->getReturnDetails($id);
    return $this->successResponse('Return request details retrieved successfully', new ReturnRequestDetailsResource($return));
}


}
