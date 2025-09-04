<?php

namespace Modules\Warehouse\App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;
use Modules\Core\App\Http\Resources\CategoryResource;

class ItemResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     */
    public function toArray($request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'total_stored' => $this->total_stored,
            'total_issued' => $this->total_issued,
            'category' => new CategoryResource($this->whenLoaded('category')),
            'variations' => ItemVariationResource::collection($this->whenLoaded('variations')),

        ];

    }
}
