<?php

namespace Modules\Users\App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class ChildResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     */
    public function toArray($request): array
    {
        return [
            'id' => $this->id,
            'full_name' => $this->user?->first_name . ' ' . $this->user?->last_name,
            'email' => $this->user?->email,
            'is_active' => $this->user?->is_active,
             'image' => $this->user?->image,
        ];

    }
}
