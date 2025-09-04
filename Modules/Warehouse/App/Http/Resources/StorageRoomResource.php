<?php

namespace Modules\Warehouse\App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class StorageRoomResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     */
    public function toArray($request): array
    {
        $shelves = $this->shelves;

        return[
        'id' => $this->id,
        'name' => $this->name,
        'shelves_count' => $shelves->count(),
        'has_shelves' => $shelves->isNotEmpty(),
        'shelves' => $this->shelves->map(function ($shelf) {
                return [
                    'id' => $shelf->id,
                    'code' => $shelf->code,
                ];
            }),
        ];
    }
}
