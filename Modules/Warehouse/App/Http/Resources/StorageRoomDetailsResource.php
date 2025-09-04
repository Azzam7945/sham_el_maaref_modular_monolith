<?php

namespace Modules\Warehouse\App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class StorageRoomDetailsResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     */
    public function toArray($request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,

            'items_allocated' => $this->itemAllocations
                ->groupBy(function ($allocation) {
                    return implode('-', [
                        $allocation->item_id,
                        $allocation->variation_option_id,
                        $allocation->storage_shelf_id,
                        $allocation->storage_location_id,
                    ]);
                })
                ->map(function ($group) {
                    $first = $group->first();
                    $variationOption = $first->variationOption;
                    $variation = $variationOption?->itemVariation;

                    return [
                        'item_id' => $first->item?->id,
                        'item_name' => $first->item?->name,
                        'variation_name' => $variation?->name,
                        'variation_option_id' => $variationOption?->id,
                        'variation_option_value' => $variationOption?->value,

                        'quantity' => $group->sum('quantity'),

                        'shelf_id' => $first->shelf?->id,
                        'shelf_code' => $first->shelf?->code,

                        'location_id' => $first->location?->id,
                        'location_code' => $first->location?->code,

                        // 'purchase_invoice_ids' => $group->pluck('purchase_invoice_id')->unique()->values(),

                        'purchase_invoice_id' => $first->purchase_invoice_id,
                    ];
                })
                ->values(),
        ];
    }
}

// return [
//     'id' => $this->id,
//     'name' => $this->name,

//     'items_allocated' => $this->itemAllocations->map(function ($allocation) {

//         $variationOption = $allocation->variationOption;
//         $variation = $variationOption?->itemVariation;
//         return [
//             'item_id' => $allocation->item?->id,
//             'item_name' => $allocation->item?->name,
//             'variation_name' => $variation?->name,
//             'variation_option_id' => $variationOption?->id,
//             'variation_option_value' => $variationOption?->value,

//             'quantity' => $allocation->quantity,

//             'shelf_id' => $allocation->shelf?->id,
//             'shelf_code' => $allocation->shelf?->code,

//             'location_id' => $allocation->location?->id,
//             'location_code' => $allocation->location?->code,

//             'purchase_invoice_id' => $allocation->purchase_invoice_id,
//         ];
//     }),
// ];