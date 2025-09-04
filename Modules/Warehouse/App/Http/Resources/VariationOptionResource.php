<?php

namespace Modules\Warehouse\App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class VariationOptionResource extends JsonResource
{
    
    public function toArray($request): array
    {
        return [
            'id' => $this->id,
            'value' => $this->value,
        ];

    }
}
