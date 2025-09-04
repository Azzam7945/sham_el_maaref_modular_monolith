<?php

namespace Modules\Warehouse\App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Modules\Warehouse\App\Http\Requests\PurchaseRequestRequest;
use Modules\Warehouse\App\Http\Resources\PurchaseRequestDetailsResource;
use Modules\Warehouse\App\Http\Resources\PurchaseRequestResource;
use Modules\Warehouse\App\Services\PurchaseRequestService;

class PurchaseRequestController extends Controller
{

    protected PurchaseRequestService $purchaseService;

    public function __construct(PurchaseRequestService $purchaseService)
    {
        $this->purchaseService = $purchaseService;
    }

    public function store(PurchaseRequestRequest $request)
    {
        $purchaseRequest = $this->purchaseService->createPurchaseRequest(
            $request->validated(),
            auth()->user()
        );

        return $this->successResponse('Request created successfully',new PurchaseRequestDetailsResource($purchaseRequest)) ;
    }


    public function review(int $id, Request $request)
{

    $request->validate([

            'action' => 'required|in:approve,reject',
            'reason' => 'nullable|string|max:500',
    ]);
    try{
    $updated = $this->purchaseService->reviewPurchaseRequest(
        $id,
        $request->action,
        $request->reason
    );

    return $this->successResponse('Purchase request has been processed',new PurchaseRequestDetailsResource($updated));
}catch (\Exception $e) {
    return $this->errorResponse(
        $e->getMessage()
    );
}
}

public function index(Request $request)
{
    $status = $request->query('status');
    $date = $request->query('date');


    $result = $this->purchaseService->getAllRequests($status,$date);

    return $this->successResponse('Purchase Requests are retrieved', [
        'requests' => PurchaseRequestResource::collection($result['requests']),
        'total_requests' => $result['total_requests'],
        'pending_requests' => $result['pending_requests'],
        'approved_requests' => $result['approved_requests'],
        'rejected_requests' => $result['rejected_requests'],
    ]);
}

public function show($id)
{
    $request = $this->purchaseService->getRequestDetails($id);
    return $this->successResponse('Purchase Request details returned',new PurchaseRequestDetailsResource($request)) ;

}

}
