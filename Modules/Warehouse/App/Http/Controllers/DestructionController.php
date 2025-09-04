<?php

namespace Modules\Warehouse\App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Modules\Warehouse\App\Http\Requests\StoreDestructionRequest;
use Modules\Warehouse\App\Http\Resources\DestructionRequestResource;
use Modules\Warehouse\App\Models\DestructionRequest;
use Modules\Warehouse\App\Services\DestructionService;

class DestructionController extends Controller
{
    protected DestructionService $destructionService ;

        public function __construct(DestructionService $destructionService )
        {
            $this->destructionService  = $destructionService ;
        }


    public function store(StoreDestructionRequest $request)
    {

        $destructionRequest = $this->destructionService->createDestructionRequest(
            $request->user(),
            $request->input('items'),
            $request->input('reson')
        );

        return $this->successResponse('تم تقديم طلب الإتلاف بنجاح.', new DestructionRequestResource($destructionRequest));
    }


    public function approve(DestructionRequest $destructionRequest)
{
    $approved = $this->destructionService->approveDestructionRequest($destructionRequest, auth()->user());

    return $this->successResponse('تم اعتماد طلب الإتلاف بنجاح.', new DestructionRequestResource($approved));
}

public function getDestructionRequests(Request $request)
{
    $status = $request->query('status');

    $requests = $this->destructionService->getRequests($status);

    return $this->successResponse(
        'Destruction requests retrieved successfully',
        DestructionRequestResource::collection($requests)
    );
}

public function show(DestructionRequest $destructionRequest)
{
    $requestDetails = $this->destructionService->getDestructionRequestDetails($destructionRequest);

    return $this->successResponse(
        'Destruction request details retrieved successfully',
        new DestructionRequestResource($requestDetails)
    );
}

}
