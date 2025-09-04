<?php

namespace Modules\Finance\App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;
use Modules\Warehouse\App\Http\Resources\PurchaseRequestResource;
use Modules\Warehouse\App\Models\ItemStorageAllocation;

class PurInvDetailsResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     */
    public function toArray($request): array
    {
        return [
            'id' => $this->id,
            'invoice_number' => $this->invoice_number,
            'status' => $this->status,
            'supplier_name' => $this->supplier_name,
            'purchase_date' => $this->purchase_date,
            'total_amount' => $this->total_amount,
            'attachment' => $this->attachment ? asset('storage/' . $this->attachment) : null,
            'items' => $this->items->map(function ($item) {
                $quantity = $item->pivot->quantity;
                $unitPrice = $item->pivot->unit_price;

                $itemVariation = $item->variations->firstWhere('id', $item->pivot->item_variation_id);
                $variationOption = $itemVariation ? $itemVariation->options->firstWhere('id', $item->pivot->variation_option_id) : null;

                return [
                    'id' => $item->id,
                    'name' => $item->name,
                    'quantity' => $quantity,
                    'unit_price' => $unitPrice,
                    'total_price' => $quantity * $unitPrice,

                    'item_variation_id' => $item->pivot->item_variation_id,
                    'item_variation' => $itemVariation ? $itemVariation->name : null,

                    'variation_option_id' => $item->pivot->variation_option_id,
                    'variation_option' => $variationOption ? $variationOption->value : null,

                ];
            }),
            'rejection_reason' => $this->rejection_reason,
            'purchase_request' => new PurchaseRequestResource($this->whenLoaded('purchaseRequest')),

        ];


    }

}




