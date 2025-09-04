<?php

namespace Modules\Warehouse\App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class ManualIssueItemResource extends JsonResource
{

    public function toArray($request): array
    {
        return [
            'id' => $this->id,
            'item' => new ItemResource($this->whenLoaded('item')),
            'variation_option' => new VariationOptionResource($this->whenLoaded('variationOption')),
            'requested_quantity' => $this->requested_quantity,
            'issued_quantity' => $this->issued_quantity,
            'remaining_quantity' => $this->requested_quantity - $this->issued_quantity,
        ];
    }
}
