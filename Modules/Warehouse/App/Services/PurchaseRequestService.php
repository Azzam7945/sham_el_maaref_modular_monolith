<?php

namespace Modules\Warehouse\App\Services;

use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Modules\Core\App\Models\Status;
use Modules\Users\App\Models\User;
use Modules\Warehouse\App\Models\PurchaseRequest;
use Modules\Warehouse\App\Models\PurchaseRequestItem;

class PurchaseRequestService
{

    public function createPurchaseRequest(array $data, User $user): PurchaseRequest
    {
        return DB::transaction(function () use ($data, $user) {
            $request = PurchaseRequest::create([
                'requested_by' => $user->id,
                'status_id' => Status::where('title', 'pending')->first()->id,
                'reason' => $data['reason'] ?? null,
            ]);

            foreach ($data['items'] as $item) {
               $requestItem = PurchaseRequestItem::create([
                    'purchase_request_id' => $request->id,
                    'item_id' => $item['item_id'],
                    'item_variation_id' => $item['item_variation_id'] ?? null,
                    'quantity' => $item['quantity'],
                ]);

                if (!empty($item['variation_options']) && is_array($item['variation_options'])) {
                    $requestItem->variationOptions()->attach($item['variation_options']);
                }
            }

            return $request->fresh(['requester']);
        });
    }

    public function reviewPurchaseRequest(int $requestId, string $action, ?string $reason = null): PurchaseRequest
    {
        $request = PurchaseRequest::findOrFail($requestId);

        if (!in_array($action, ['approve', 'reject'])) {
            throw ValidationException::withMessages(['action' => 'Invalid action']);
        }

        $statusTitle = $action === 'approve' ? 'approved' : 'rejected';

        $request->update([
            'status_id' => Status::where('title', $statusTitle)->first()->id,
            'reason' => $reason ?? $request->reason,
        ]);

        return $request;
    }


    public function getAllRequests(?string $status = null , ?string $date = null)
    {
        $query = PurchaseRequest::with(['requester', 'status', 'items.item']);
        $statusId = Status::where('title',$status)->first()?->id;

        if ($statusId) {
            $query->where('status_id', $statusId);
        }
        if ($date) {
            $query->whereDate('created_at', $date);
        }

        $requests = $query->latest()->get();

        $totalRequests = PurchaseRequest::count();
    $pendingRequests = PurchaseRequest::whereHas('status', function ($q) {
        $q->where('title', 'pending');
    })->count();
    $approvedRequests = PurchaseRequest::whereHas('status', function ($q) {
        $q->where('title', 'approved');
    })->count();
    $rejectedRequests = PurchaseRequest::whereHas('status', function ($q) {
        $q->where('title', 'rejected');
    })->count();

    return [
        'requests' => $requests,
        'total_requests' => $totalRequests,
        'pending_requests' => $pendingRequests,
        'approved_requests' => $approvedRequests,
        'rejected_requests' => $rejectedRequests,
    ];

    }

    public function getRequestDetails(int $requestId): PurchaseRequest
{
    return PurchaseRequest::with(['requester', 'status', 'items.item'])
        ->findOrFail($requestId);
}


}