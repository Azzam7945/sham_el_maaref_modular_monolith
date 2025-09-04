<?php

namespace Modules\Finance\App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class invoiceItemsResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     */
    public function toArray($request): array
    {
        return [
            'id' => $this->id,
            'items' => $this->items->map(function ($item) {
                $quantity = $item->pivot->quantity;
                $itemVariation = $item->variations->firstWhere('id', $item->pivot->item_variation_id);
                $variationOption = $itemVariation ? $itemVariation->options->firstWhere('id', $item->pivot->variation_option_id) : null;

                return [
                    'id' => $item->id,
                    'name' => $item->name,
                    'quantity' => $quantity,
                    'item_variation_id' => $item->pivot->item_variation_id,
                    'item_variation' => $itemVariation ? $itemVariation->name : null,
                    'variation_option_id' => $item->pivot->variation_option_id,
                    'variation_option' => $variationOption ? $variationOption->value : null,

                ];
            }),

        ];
    }
}
