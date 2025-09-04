<?php

namespace Modules\Users\App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class ChildrenResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     */
    public function toArray($request): array
    {
        return [
            'id' => $this->id,
            'full_name' => $this->user?->full_name,
            //'first_name' => $this->user?->first_name,
            // 'last_name' => $this->user?->last_name,
            //'email' => $this->user?->email,
            //'phone' => $this->user?->phone,
            'is_active' => $this->user?->is_active,
            // 'user_id' => $this->user_id,
            // 'parent_id' => $this->parent_id,
        ];
    }
}
