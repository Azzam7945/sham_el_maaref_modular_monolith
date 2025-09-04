<?php

namespace Modules\Warehouse\App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class ReturnRequestItemResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     */
    public function toArray($request): array
    {
        $distributedQty = $this->distributed_quantity;
        $returnedQty = $this->returned_quantity;
        $remainingQty = max(0, $returnedQty - $distributedQty);

        if ($distributedQty == 0) {
            $distributionStatus = 'not_distributed';
        } elseif ($distributedQty < $returnedQty) {
            $distributionStatus = 'partially_distributed';
        } else {
            $distributionStatus = 'fully_distributed';
        }
        return [
            'id' => $this->id,
            'item' => [
                'id' => $this->item->id,
                'name' => $this->item->name,
            ],
            'variation_option' => $this->when($this->variationOption, function () {
                return [
                    'id' => $this->variationOption->id,
                    'value' => $this->variationOption->value,
                ];
            }),
            'returned_quantity' => $this->returned_quantity,
            'distributed_quantity' => $distributedQty,
            'remaining_quantity' => $remainingQty,
            'distribution_status' => $distributionStatus,
        ];
    }
}
