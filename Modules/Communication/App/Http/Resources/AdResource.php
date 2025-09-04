<?php

namespace Modules\Communication\App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class AdResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     */
    public function toArray($request): array
    {
        return [
            'id'          => $this->id,
            'title'       => $this->title,
            'description' => $this->description,
            'attachment'       => $this->attachment ? asset($this->attachment) : null,
            'expire_date' => $this->expire_date,
            'created_at'  => $this->created_at->format('Y-m-d H:i'),
        ];
    }
}
