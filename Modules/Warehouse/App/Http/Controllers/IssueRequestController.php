<?php

namespace Modules\Warehouse\App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Modules\Warehouse\App\Http\Requests\IssuedRequest;
use Modules\Warehouse\App\Http\Requests\IssueStockRequestRequest;
use Modules\Warehouse\App\Http\Requests\ManualIssueRequest;
use Modules\Warehouse\App\Http\Resources\IssueRequestResource;
use Modules\Warehouse\App\Http\Resources\IssueRequestsResource;
use Modules\Warehouse\App\Http\Resources\IssueResource;
use Modules\Warehouse\App\Http\Resources\ManualIssueResource;
use Modules\Warehouse\App\Models\Issue;
use Modules\Warehouse\App\Models\IssueItem;
use Modules\Warehouse\App\Models\IssueRequest;
use Modules\Warehouse\App\Services\IssueRequestService;

class IssueRequestController extends Controller
{
    protected IssueRequestService $issueService ;

    public function __construct(IssueRequestService $issueService )
    {
        $this->issueService  = $issueService ;
    }

    public function store(IssuedRequest $request)
    {

        try{
        $user = Auth::user(); // أو حسب الطريقة التي تعتمدها للمصادقة

        $issueRequest = $this->issueService->createIssueRequest(
            $user,
            $request->items,
            $request->purpose
        );

        return $this->successResponse(
            'The issue request has been sent successfully',

           new IssueRequestResource($issueRequest),
         );
    }catch (\Exception $e) {
        return $this->errorResponse($e->getMessage());
    }
}


    public function review(Request $request, Issue $issueRequest)
{
    $request->validate([
        'action' => 'required|in:approved,rejected',

    ]);
    $reviewed = $this->issueService->reviewIssueRequest(
        $issueRequest,
        $request->input('action'),
        $request->user()
    );

    return $this->successResponse('Request has been reviewed',new IssueRequestResource($reviewed->load('items.item', 'items.variationOption', 'requester')));
}


public function issue(Issue $issueRequest, IssueStockRequestRequest $request)
{
    $storageLocations = $request->input('storage_locations', []);

    $issued = $this->issueService->issueApprovedRequest($issueRequest, $request->user(),$storageLocations);

    return $this->successResponse('The request has been disbursed',new IssueRequestResource($issued));
}


    public function ManualIssue(ManualIssueRequest $request)
    {
        $data = $request->validated();

        $manualIssue = $this->issueService->issueItemsManually(
            auth()->user(),
            $data['recipient'],
            $data['items']
        );

        return $this->successResponse(
            'Items were successfully issued',
             new ManualIssueResource($manualIssue)
        );
    }


    public function issueSingleItemManually(Request $request, IssueItem $issueItem)
{
    try{
    $validated = $request->validate([
        'quantity' => ['required', 'integer', 'min:1'],
        'locations' => ['required', 'array', 'min:1'],
        'locations.*.room_id' => ['required', 'integer', 'exists:storage_rooms,id'],
        'locations.*.shelf_id' => ['nullable', 'integer', 'exists:storage_shelves,id'],
        'locations.*.location_id' => ['nullable', 'integer', 'exists:storage_locations,id'],
        'locations.*.quantity' => ['required', 'integer', 'min:1'],
    ]);

    $itemIssue =$this->issueService->issueItem(
        $issueItem,
        $validated['quantity'],
        $validated['locations']

    );

    return $this->successResponse('Quantity of item has been successfully issued.',new  ManualIssueResource($itemIssue));
}catch (\Exception $e) {
        return $this->errorResponse($e->getMessage());
    }

}

    public function getIssuesReceivedBy(Request $request)
{
    $request->validate([
        'type' => 'required|in:student,admin',
        'id' => 'required|integer|exists:users,id',

    ]);

    $issues = $this->issueService->getIssuesReceivedBy($request->type, $request->id);

    return $this->successResponse(
        'Issues by received were returned',
        ManualIssueResource::collection($issues));
}

public function getIssueRequests(Request $request)
{

    $request->validate([
        'status' => 'nullable|in:pending,issued',
    ]);
    $status = $request->query('status');

$requests = $this->issueService->getIssueRequests($status);

return $this->successResponse('Issue requests retrieved successfully',IssueRequestsResource::collection($requests));
}

public function showIssueRequest($id)
{
    $request = $this->issueService->getIssueRequestById($id);

    if (!$request) {
        return $this->errorResponse('Issue request not found', 404);
    }

    return $this->successResponse('Issue request details retrieved successfully', new IssueRequestResource($request));
}

public function allIssued(Request $request)
{
    $status = $request->query('status');
    $issues = $this->issueService->getAllIssuedOperations($status);

    return $this->successResponse('All issued operations retrieved successfully',IssueResource::collection($issues));
}

public function showIssued($id)
{
    $issue = $this->issueService->getIssuedById($id);
    return $this->successResponse('Issued operation details retrieved successfully',new IssueResource($issue));
}
}


