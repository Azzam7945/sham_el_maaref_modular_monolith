<?php

namespace Modules\Warehouse\App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class PurchaseRequestResource extends JsonResource
{

    public function toArray($request): array
    {
        return [
            'id' => $this->id,
            'status' => $this->status->title,
            'reason' => $this->reason,
            'requested_by' => $this->requester ? $this->requester->first_name . ' ' . $this->requester->last_name : null,
            'request_date' => $this->created_at->toDateString(),        ];
    }
}
