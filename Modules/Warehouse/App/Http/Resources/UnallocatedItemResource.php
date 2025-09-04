<?php

namespace Modules\Warehouse\App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;
use Modules\Warehouse\App\Models\VariationOption;

class UnallocatedItemResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     */
    public function toArray($request): array
    {


        $variationOption = $this['variation_option_id']
        ? VariationOption::with('itemVariation')->find($this['variation_option_id'])
        : null;


        return [
            'item_id' => $this['item_id'],
            'item_name' => $this['item_name'],
           'variation_option' => $variationOption ? new VariationOptionResource($variationOption) : null,
            'expected_quantity' => $this['expected_quantity'],
            'allocated_quantity' => $this['allocated_quantity'],
            'remaining_quantity' => $this['remaining_quantity'],
            'percentage_allocated' => $this['percentage_allocated'],
        ];

    }
}
