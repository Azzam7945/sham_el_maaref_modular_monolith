<?php

namespace Modules\Warehouse\App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class ReturnRequestResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     */
    public function toArray($request): array
    {
        return [
            'id' => $this->id,
            'reason' => $this->reason,
            'returned_by' => $this->storekeeper ? $this->storekeeper->first_name . ' ' . $this->storekeeper->last_name : null,
            'items' => ReturnRequestItemResource::collection($this->whenLoaded('items')),
            'distribution_status' => $this->calculateDistributionStatus(),
            'created_at' => $this->created_at->format('Y-m-d'),

        ];
    }

    protected function calculateDistributionStatus(): string
{
    // تأكد من تحميل العلاقة
    $items = $this->relationLoaded('items') ? $this->items : $this->items()->get();

    $allFullyDistributed = true;
    $atLeastOneDistributed = false;

    foreach ($items as $item) {
        $returnedQty = $item->returned_quantity;
        $distributedQty = $item->distributed_quantity;

        if ($distributedQty > 0) {
            $atLeastOneDistributed = true;
        }

        if ($distributedQty < $returnedQty) {
            $allFullyDistributed = false;
        }
    }

    if (!$atLeastOneDistributed) {
        return 'not_distributed';
    }

    return $allFullyDistributed ? 'fully_distributed' : 'partially_distributed';
}

}
