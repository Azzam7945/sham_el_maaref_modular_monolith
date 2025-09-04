<?php

namespace Modules\Warehouse\App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class IssueRequestItemResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     */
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
                'value' => $this->variationOption->value,
            ] : null,
            'requested_quantity' => $this->requested_quantity,
            'issued_quantity' => $this->issued_quantity,
            'remaining_quantity' => $this->requested_quantity - $this->issued_quantity,
        ];

    }
}
