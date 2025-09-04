<?php

namespace Modules\Warehouse\App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;
use Modules\Warehouse\App\Models\Issue;

class IssueRequestResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     */
    public function toArray($request): array
    {
        return [
            'id' => $this->id,
            'requested_by' => [
                'id' => $this->recipient?->id,
                'name' => $this->recipient?->full_name,
                'type' => class_basename($this->recipient_type),

            ],
            'purpose' => $this->purpose,
            'status' => $this->status,
            'issue_status' => $this->determineIssuingStatus(),

            'created_at' => $this->created_at->format('Y-m-d'),
            'items' => IssueRequestItemResource::collection($this->whenLoaded('items')),
        ];

    }

    private function determineIssuingStatus(): string
{
    $allItems = $this->items;

    $allZero = $allItems->every(fn($item) => $item->issued_quantity == 0);
    if ($allZero) {
        return 'not_issued';
    }

    $allFullyIssued = $allItems->every(fn($item) => $item->issued_quantity >= $item->requested_quantity);
    if ($allFullyIssued) {
        return 'fully_issued';
    }

    return 'partially_issued';
}

}
