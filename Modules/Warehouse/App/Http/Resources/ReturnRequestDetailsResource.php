<?php

namespace Modules\Warehouse\App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;
use Modules\Warehouse\App\Http\Resources\ReturnRequestItemResource;

class ReturnRequestDetailsResource extends JsonResource
{
    public function toArray($request): array
    {
        $items = $this->relationLoaded('items') ? $this->items : $this->items()->get();

        // تقسيم الأصناف حسب حالة التوزيع
        // $notDistributed = [];
        // $partiallyDistributed = [];
        // $fullyDistributed = [];

        // foreach ($items as $item) {
        //     if ($item->distributed_quantity == 0) {
        //         $notDistributed[] = $item;
        //     } elseif ($item->distributed_quantity < $item->returned_quantity) {
        //         $partiallyDistributed[] = $item;
        //     } else {
        //         $fullyDistributed[] = $item;
        //     }
        // }

        return [
            'id' => $this->id,
            'reason' => $this->reason,
            'returned_by' => $this->storekeeper ? $this->storekeeper->first_name . ' ' . $this->storekeeper->last_name : null,
            'items' => ReturnRequestItemResource::collection($items),
            // 'not_distributed_items' => ReturnRequestItemResource::collection($notDistributed),
            // 'partially_distributed_items' => ReturnRequestItemResource::collection($partiallyDistributed),
            // 'fully_distributed_items' => ReturnRequestItemResource::collection($fullyDistributed),
            'distribution_status' => $this->calculateDistributionStatus(),
            'created_at' => $this->created_at->format('Y-m-d'),
        ];
    }

    protected function calculateDistributionStatus(): string
    {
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

