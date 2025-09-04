<?php

namespace Modules\Warehouse\App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class ItemStorageAllocationResource extends JsonResource
{

    public function toArray($request): array
    {
        return [
            'id' => $this->id,
            'item' => [
                'id' => $this->item->id,
                'name' => $this->item->name,
            ],
            'variation_option' => $this->variationOption ? [
                'id' => $this->variationOption->id,
                'name' => $this->variationOption->value,
                'variation_name' => $this->variationOption->itemVariation->name ?? null,
            ] : null,
            'quantity' => $this->quantity,
            'room' => $this->room ? $this->room->name : null,
            'shelf' => $this->shelf ? $this->shelf->code : null,
            'location' => $this->location ? $this->location->code : null,
            'created_at' => $this->created_at,
        ];

    }
}
