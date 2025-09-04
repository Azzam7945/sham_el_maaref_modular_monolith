<?php

namespace Modules\Warehouse\App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class ItemVariationResource extends JsonResource
{
   
    public function toArray($request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'options' => VariationOptionResource::collection($this->whenLoaded('options')),


        ];

    }
}
