<?php

namespace Modules\Warehouse\App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class StorageShelfResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     */
    public function toArray($request): array
    {

        return [
            'id' => $this->id,
            'code' => $this->code,
            'storage_room_id' => $this->storage_room_id,
            'locations_count' => $this->locations->count(),
            'locations' => $this->locations->map(function ($location) {

                $groupedItems = $location->itemAllocations
                    ->groupBy(fn($a) => $a->item_id . '-' . $a->variation_option_id)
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
                    'id' => $location->id,
                    'code' => $location->code,
                    'has_items' => $groupedItems->isNotEmpty(),
                    'items' => $groupedItems,
                ];
            }),
        ];
    }
}

// return [
//     'id' => $this->id,
//     'code' => $this->code,
//     'storage_room_id' => $this->storage_room_id,
//     'locations_count' => $this->locations->count(),
//     'locations' => $this->locations->map(function ($location) {
//         $allocations = $location->itemAllocations;

//         return [
//             'id' => $location->id,
//             'code' => $location->code,
//             'has_items' => $allocations->isNotEmpty(),
//             'items' => $allocations->map(function ($allocation) {
//                 return [
//                     'item_id' => $allocation->item_id,
//                     'item_name' => $allocation->item?->name,
//                     'variation_option_id' => $allocation->variation_option_id,
//                     'variation_option' => $allocation->variationOption?->value,
//                     'quantity' => $allocation->quantity,
//                 ];
//             }),
//         ];
//     }),
// ];
