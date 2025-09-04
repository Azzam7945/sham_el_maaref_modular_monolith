<?php

namespace Modules\Warehouse\App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class StorageLocationResource extends JsonResource
{

    public function toArray($request): array
    {
        $groupedItems = $this->itemAllocations
        ->groupBy(function ($allocation) {
            return $allocation->item_id . '-' . $allocation->variation_option_id;
        })
        ->map(function ($group) {
            $first = $group->first();

            return [
                'item_id' => $first->item_id,
                'item_name' => $first->item?->name,
                'variation_option_id' => $first->variation_option_id,
                'variation_option' => $first->variationOption?->value,
                'quantity' => $group->sum('quantity'),
            ];
        })
        ->values();

    return [
        'id' => $this->id,
        'code' => $this->code,
        'shelf_id' => $this->storage_shelf_id,
        'has_items' => $groupedItems->isNotEmpty(),
        'items' => $groupedItems,
    ];

    }
}

// $allocations = $this->itemAllocations;
// return [
//     'id' => $this->id,
//     'code' => $this->code,
//     'shelf_id' => $this->storage_shelf_id,

//     'has_items' => $allocations->isNotEmpty(),

//     'items' => $allocations->map(function ($allocation) {
//         return [
//             'item_id' => $allocation->item_id,
//             'item_name' => $allocation->item?->name,
//             'variation_option_id' => $allocation->variation_option_id,
//             'variation_option' => $allocation->variationOption?->value,
//             'quantity' => $allocation->quantity,
//         ];
//     }),
// ];
